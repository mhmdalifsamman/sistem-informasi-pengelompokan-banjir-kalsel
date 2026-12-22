<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

/**
 * K-Means terpisah untuk DIBI (3 fitur) dan ROB (2 fitur).
 * Data mentah hanya dibaca; unit analisis dan hasil proses disimpan sebagai turunan.
 */
class KMeansSumberService
{
    private const K           = 3;
    private const MAX_ITERASI = 100;
    private const EPSILON     = 1.0E-8;

    public function proses(string $sumber, string $namaProses): array
    {
        $sumber     = strtoupper(trim($sumber));
        $namaProses = trim($namaProses);
        if (! in_array($sumber, ['DIBI', 'ROB'], true)) {
            throw new RuntimeException('Sumber data harus DIBI atau ROB.');
        }
        if ($namaProses === '') {
            throw new RuntimeException('Nama proses wajib diisi.');
        }

        $fitur = $sumber === 'DIBI'
            ? ['terdampak_mengungsi', 'rumah_terendam', 'rumah_rusak_berat']
            : ['tinggi_air_cm', 'durasi_genangan_jam'];
        $idSumber = $sumber === 'DIBI' ? 1 : 2;

        $rawQuery = DB::table('wilayahs_import_raw')
            ->where('id_sumber', $idSumber);

        // Dataset ROB yang disepakati hanya mencakup Kota Banjarmasin,
        // periode Januari-Februari 2026. File sumber ROB memang khusus periode
        // tersebut; kolom bulan/tanggal tidak dijadikan filter karena tidak terisi konsisten.
        // Wilayah kota harus terisi dan cocok, tidak boleh diasumsikan dari nilai kosong.
        if ($sumber === 'ROB') {
            $rawQuery
                ->where('tahun', 2026)
                ->whereRaw("LOWER(TRIM(kabupaten_kota)) IN (?, ?)", ['banjarmasin', 'kota banjarmasin']);
        }

        $raw = $rawQuery->orderBy('id_data')->get();
        if ($raw->isEmpty()) {
            throw new RuntimeException("Data {$sumber} tidak ditemukan pada wilayahs_import_raw (id_sumber {$idSumber}).");
        }

        // Bentuk unit analisis: DIBI = kabupaten/kota/tahun (penjumlahan),
        // ROB = kelurahan/tahun (maksimum tinggi dan durasi secara terpisah).
        [$unitPerTahun, $excluded] = $sumber === 'DIBI'
            ? $this->siapkanDibi($raw)
            : $this->siapkanRob($raw);

        $validYears = [];
        foreach ($unitPerTahun as $year => $units) {
            if (count($units) >= self::K) {
                $validYears[$year] = $units;
            } else {
                $excluded += count($units);
            }
        }
        if (empty($validYears)) {
            throw new RuntimeException("Tidak ada tahun {$sumber} yang memiliki minimal 3 unit analisis lengkap untuk K=3.");
        }

        // Versi global mengikuti UNIQUE versi yang sudah ada di database.
        $version   = ((int) DB::table('kmeans_proses')->max('versi')) + 1;
        $processId = DB::table('kmeans_proses')->insertGetId([
            'versi'                    => $version,
            'nama_proses'              => $namaProses,
            'jenis_dataset'            => $sumber,
            'fitur_digunakan'          => json_encode($fitur, JSON_UNESCAPED_UNICODE),
            'status'                   => 'berjalan',
            'jumlah_data'              => 0,
            'jumlah_data_dikecualikan' => $excluded,
            'total_iterasi'            => 0,
            'total_sse'                => null,
            'tanggal_mulai'            => now(),
            'created_at'               => now(),
            'updated_at'               => now(),
        ]);

        try {
            $totalData    = 0;
            $totalSse     = 0.0;
            $totalIterasi = 0;

            DB::transaction(function () use ($validYears, $fitur, $sumber, $processId, &$totalData, &$totalSse, &$totalIterasi) {
                foreach ($validYears as $year => $units) {
                    $vectors    = array_map(fn($unit) => $unit['values'], $units);
                    $normalized = $this->normalize($vectors);
                    $unique     = [];
                    foreach ($normalized as $vector) {
                        $unique[json_encode(array_map(fn($v) => round($v, 12), $vector))] = true;
                    }
                    if (count($unique) < self::K) {
                        throw new RuntimeException("Tahun {$year} pada {$sumber} memiliki kurang dari 3 kombinasi fitur berbeda setelah normalisasi.");
                    }

                    $initialCentroids                                 = $this->initialCentroids($normalized);
                    [$centroids, $assignments, $iterations, $history] = $this->runKMeans($normalized, $initialCentroids);
                    $mapping                                          = $this->clusterMapping($centroids);
                    $final                                            = $this->finalAssignments($normalized, $centroids, $mapping);
                    $sse                                              = 0.0;
                    foreach ($final as $item) {
                        $sse += $item['distance'] ** 2;
                    }

                    $unitIds  = [];
                    foreach ($units as $i => $unit) {
                        $kode        = $unit['kode_unit'];
                        $unitPayload = [
                            'jenis_dataset'       => $sumber,
                            'kode_unit'           => $kode,
                            'tahun'               => (int) $year,
                            'kabupaten_kota'      => $unit['kabupaten_kota'],
                            'kecamatan'           => $unit['kecamatan'],
                            'kelurahan'           => $unit['kelurahan'],
                            'fitur_1'             => $unit['values'][0],
                            'fitur_2'             => $unit['values'][1] ?? null,
                            'fitur_3'             => $unit['values'][2] ?? null,
                            'fitur_values'        => json_encode($unit['values']),
                            'fitur_names'         => json_encode($fitur, JSON_UNESCAPED_UNICODE),
                            'jumlah_data_sumber'  => count($unit['id_data']),
                            'status_validasi'     => 'tervalidasi',
                            'keterangan_validasi' => $sumber === 'ROB'
                                ? 'Agregasi ROB per kelurahan di Kota Banjarmasin, periode Januari-Februari 2026, menggunakan nilai maksimum tinggi genangan dan durasi genangan.'
                                : 'Agregasi DIBI per kabupaten/kota dan tahun menggunakan penjumlahan tiga fitur yang dipilih.',
                            'updated_at'          => now(),
                        ];
                        $unitId = DB::table('kmeans_unit_analisis')->where('kode_unit', $kode)->value('id');
                        if ($unitId) {
                            DB::table('kmeans_unit_analisis')->where('id', $unitId)->update($unitPayload);
                        } else {
                            $unitId = DB::table('kmeans_unit_analisis')->insertGetId($unitPayload + ['created_at' => now()]);
                        }
                        $unitIds[$i] = (int) $unitId;

                        foreach ($unit['id_data'] as $idData) {
                            DB::table('kmeans_unit_analisis_sumber')->updateOrInsert(
                                ['kmeans_unit_analisis_id' => $unitId, 'id_data' => $idData],
                                ['created_at' => now(), 'updated_at' => now()]
                            );
                        }

                        $n = $normalized[$i];
                        DB::table('kmeans_normalisasis')->insert([
                            'kmeans_proses_id'        => $processId,
                            'kmeans_unit_analisis_id' => $unitId,
                            'wilayah_id'              => null,
                            'tahun'                   => (int) $year,
                            'tinggi_air_normal'       => $n[0],
                            'kk_normal'               => $n[1] ?? 0,
                            'jiwa_normal'             => $n[2] ?? 0,
                            'fitur_1_normal'          => $n[0],
                            'fitur_2_normal'          => $n[1] ?? 0,
                            'fitur_3_normal'          => $n[2] ?? 0,
                            'fitur_values_normal'     => json_encode($n),
                            'created_at'              => now(), 'updated_at' => now(),
                        ]);

                        $distances = [];
                        foreach ($centroids as $centroid) {
                            $distances[] = $this->distance($n, $centroid);
                        }
                        DB::table('kmeans_perhitungan_jaraks')->insert([
                            'kmeans_proses_id'        => $processId,
                            'kmeans_unit_analisis_id' => $unitId,
                            'wilayah_id'              => null,
                            'tahun'                   => (int) $year,
                            'iterasi'                 => $iterations,
                            'jarak_c1'                => $distances[0] ?? 0,
                            'jarak_c2'                => $distances[1] ?? 0,
                            'jarak_c3'                => $distances[2] ?? 0,
                            'jarak_values'            => json_encode($distances),
                            'cluster'                 => $final[$i]['cluster'],
                            'created_at'              => now(), 'updated_at' => now(),
                        ]);
                        DB::table('kmeans_hasil_clusters')->insert([
                            'kmeans_proses_id'        => $processId,
                            'kmeans_unit_analisis_id' => $unitId,
                            'wilayah_id'              => null,
                            'tahun'                   => (int) $year,
                            'cluster'                 => $final[$i]['cluster'],
                            'created_at'              => now(), 'updated_at' => now(),
                        ]);
                    }

                    // Centroid awal disimpan terpisah dari riwayat centroid tiap iterasi.
                    foreach ($initialCentroids as $index => $centroid) {
                        $this->insertCentroid('kmeans_centroid_awals', $processId, (int) $year, $mapping[$index], $centroid);
                    }
                    foreach ($history as $iteration => $iterationCentroids) {
                        foreach ($iterationCentroids as $index => $centroid) {
                            $this->insertCentroid('kmeans_riwayat_iterasis', $processId, (int) $year, $mapping[$index], $centroid, (int) $iteration);
                        }
                    }

                    DB::table('kmeans_hasil_tahuns')->insert([
                        'kmeans_proses_id' => $processId,
                        'tahun'            => (int) $year,
                        'jumlah_data'      => count($units),
                        'iterasi'          => $iterations,
                        'konvergen'        => 1,
                        'sse'              => $sse,
                        'created_at'       => now(), 'updated_at' => now(),
                    ]);
                    $totalData    += count($units);
                    $totalSse     += $sse;
                    $totalIterasi += $iterations;
                }

                DB::table('kmeans_proses')->where('id', $processId)->update([
                    'status'          => 'berhasil',
                    'jumlah_data'     => $totalData,
                    'total_iterasi'   => $totalIterasi,
                    'total_sse'       => $totalSse,
                    'tanggal_selesai' => now(),
                    'updated_at'      => now(),
                ]);
            });

            return [
                'proses_id'                => $processId,
                'versi'                    => $version,
                'sumber'                   => $sumber,
                'jumlah_data'              => $totalData,
                'jumlah_data_dikecualikan' => $excluded,
                'iterasi'                  => $totalIterasi,
                'sse'                      => $totalSse,
            ];
        } catch (Throwable $e) {
            DB::table('kmeans_proses')->where('id', $processId)->update([
                'status' => 'gagal', 'tanggal_selesai' => now(), 'updated_at' => now(),
            ]);
            throw $e;
        }
    }

    private function siapkanDibi($raw): array
    {
        $groups   = [];
        $excluded = 0;
        foreach ($raw as $row) {
            $year   = $this->number($row->tahun ?? null);
            $id     = $this->number($row->id_data ?? null);
            $kab    = trim((string) ($row->kabupaten_kota ?? ''));
            $values = [
                $this->number($row->terdampak_mengungsi ?? null),
                $this->number($row->rumah_terendam ?? null),
                $this->number($row->rumah_rusak_berat ?? null),
            ];
            if ($year === null || $id === null || $kab === '' || (int) $year < 1900 || in_array(null, $values, true) || min($values) < 0) {
                $excluded++;
                continue;
            }
            $key = (int) $year . '|' . mb_strtolower($kab);
            if (! isset($groups[$key])) {
                $groups[$key] = ['year' => (int) $year, 'kabupaten_kota' => $kab, 'kecamatan' => null, 'kelurahan' => null, 'values' => [0.0, 0.0, 0.0], 'id_data' => []];
            }
            foreach ($values as $j => $value) {
                $groups[$key]['values'][$j] += $value;
            }

            $groups[$key]['id_data'][] = (int) $id;
        }
        return $this->groupByYearAndCode($groups, 'DIBI', $excluded);
    }

    private function siapkanRob($raw): array
    {
        $groups   = [];
        $excluded = 0;

        foreach ($raw as $row) {
            $year     = $this->number($row->tahun ?? null);
            $id       = $this->number($row->id_data ?? null);
            $kabRaw   = trim((string) ($row->kabupaten_kota ?? ''));
            $kec      = trim((string) ($row->kecamatan ?? ''));
            $kel      = trim((string) ($row->kelurahan ?? ''));
            $height   = $this->number($row->tinggi_air_cm ?? null);
            $duration = $this->number($row->durasi_genangan_jam ?? null);

            // Syarat wilayah ROB harus eksplisit Kota Banjarmasin.
            // Baris dengan kabupaten/kota kosong atau wilayah lain dikecualikan.
            if (! in_array(mb_strtolower($kabRaw), ['banjarmasin', 'kota banjarmasin'], true)) {
                $excluded++;
                continue;
            }

            // Setiap catatan sumber wajib memiliki kedua fitur numerik.
            // Ini menjaga konsistensi dengan pemeriksaan 39 catatan valid di database;
            // nilai maksimum kemudian dihitung dari catatan yang sama-sama lengkap.
            if (
                $year === null || (int) $year !== 2026 ||
                $id === null || $kec === '' || $kel === '' ||
                $height === null || $duration === null ||
                $height < 0 || $duration < 0
            ) {
                $excluded++;
                continue;
            }

            $kab = 'Kota Banjarmasin';
            $key = (int) $year . '|' . mb_strtolower($kab) . '|' . mb_strtolower($kec) . '|' . mb_strtolower($kel);

            if (! isset($groups[$key])) {
                $groups[$key] = [
                    'year'           => (int) $year,
                    'kabupaten_kota' => $kab,
                    'kecamatan'      => $kec,
                    'kelurahan'      => $kel,
                    'max_height'     => $height,
                    'max_duration'   => $duration,
                    'id_data'        => [],
                ];
            } else {
                $groups[$key]['max_height']   = max($groups[$key]['max_height'], $height);
                $groups[$key]['max_duration'] = max($groups[$key]['max_duration'], $duration);
            }

            $groups[$key]['id_data'][] = (int) $id;
        }

        // Satu unit analisis = satu kelurahan. Kedua fitur sudah dijamin tersedia
        // pada setiap catatan yang masuk agregasi.
        foreach ($groups as &$group) {
            $group['values'] = [$group['max_height'], $group['max_duration']];
        }
        unset($group);

        return $this->groupByYearAndCode($groups, 'ROB', $excluded);
    }

    private function groupByYearAndCode(array $groups, string $source, int $excluded = 0): array
    {
        $byYear = [];
        foreach ($groups as $group) {
            $parts                    = [$source, $group['year'], mb_strtolower($group['kabupaten_kota']), mb_strtolower((string) $group['kecamatan']), mb_strtolower((string) $group['kelurahan'])];
            $group['kode_unit']       = $source . '-' . $group['year'] . '-' . substr(hash('sha256', implode('|', $parts)), 0, 20);
            $byYear[$group['year']][] = $group;
        }
        ksort($byYear);
        return [$byYear, $excluded];
    }

    private function normalize(array $vectors): array
    {
        $dimension = count($vectors[0]);
        $mins      = [];
        $maxs      = [];
        for ($j = 0; $j < $dimension; $j++) {
            $column   = array_column($vectors, $j);
            $mins[$j] = min($column);
            $maxs[$j] = max($column);
        }
        return array_map(function ($vector) use ($mins, $maxs) {
            $normalized = [];
            foreach ($vector as $j => $value) {
                $normalized[] = $maxs[$j] == $mins[$j] ? 0.0 : ($value - $mins[$j]) / ($maxs[$j] - $mins[$j]);
            }

            return $normalized;
        }, $vectors);
    }

    private function initialCentroids(array $vectors): array
    {
        $sorted = $vectors;
        usort($sorted, fn($a, $b) => array_sum($a) <=> array_sum($b));
        $unique = [];
        foreach ($sorted as $vector) {
            $unique[json_encode(array_map(fn($v) => round($v, 12), $vector))] = $vector;
        }

        $unique = array_values($unique);
        if (count($unique) < self::K) {
            throw new RuntimeException('Tidak tersedia tiga titik data berbeda untuk centroid awal.');
        }

        $last = count($unique) - 1;
        return [$unique[0], $unique[(int) floor($last / 2)], $unique[$last]];
    }

    private function runKMeans(array $vectors, array $centroids): array
    {
        $previousAssignments = null;
        $history             = [];
        $assignments         = [];
        $iteration           = 0;
        do {
            $iteration++;
            $assignments = [];
            $distances   = [];
            foreach ($vectors as $i => $vector) {
                foreach ($centroids as $c => $centroid) {
                    $distances[$i][$c] = $this->distance($vector, $centroid);
                }

                $assignments[$i] = array_search(min($distances[$i]), $distances[$i], true);
            }
            $newCentroids = [];
            for ($c = 0; $c < self::K; $c++) {
                $members = [];
                foreach ($vectors as $i => $vector) {
                    if ($assignments[$i] === $c) {
                        $members[] = $vector;
                    }
                }

                if (count($members) === 0) {
                    $candidates = array_keys($vectors);
                    usort($candidates, fn($a, $b) => min($distances[$b]) <=> min($distances[$a]));
                    $newCentroids[$c] = $vectors[$candidates[0]];
                } else {
                    $mean = [];
                    for ($j = 0; $j < count($vectors[0]); $j++) {
                        $mean[$j] = array_sum(array_column($members, $j)) / count($members);
                    }

                    $newCentroids[$c] = $mean;
                }
            }
            $history[$iteration] = $newCentroids;
            $shift               = 0.0;
            foreach ($centroids as $c => $centroid) {
                $shift = max($shift, $this->distance($centroid, $newCentroids[$c]));
            }

            $stable              = $previousAssignments !== null && $assignments === $previousAssignments;
            $previousAssignments = $assignments;
            $centroids           = $newCentroids;
        } while ((! $stable || $shift > self::EPSILON) && $iteration < self::MAX_ITERASI);

        if ($iteration >= self::MAX_ITERASI && (! $stable || $shift > self::EPSILON)) {
            throw new RuntimeException('K-Means belum konvergen setelah ' . self::MAX_ITERASI . ' iterasi.');
        }
        return [$centroids, $assignments, $iteration, $history];
    }

    private function clusterMapping(array $centroids): array
    {
        $indices = array_keys($centroids);
        usort($indices, fn($a, $b) => array_sum($centroids[$b]) <=> array_sum($centroids[$a]));
        $mapping = [];foreach ($indices as $position => $index) {
            $mapping[$index] = $position + 1;
        }

        return $mapping;
    }

    private function finalAssignments(array $vectors, array $centroids, array $mapping): array
    {
        $result = [];
        foreach ($vectors as $i => $vector) {
            $distances = [];foreach ($centroids as $c => $centroid) {
                $distances[$c] = $this->distance($vector, $centroid);
            }

            $nearest    = array_search(min($distances), $distances, true);
            $result[$i] = ['cluster' => $mapping[$nearest], 'distance' => $distances[$nearest]];
        }
        return $result;
    }

    private function insertCentroid(string $table, int $processId, int $year, int $cluster, array $values, ?int $iteration = null): void
    {
        $payload = [
            'kmeans_proses_id'  => $processId, 'tahun'                => $year, 'cluster'                  => $cluster,
            'tinggi_air_normal' => $values[0], 'kk_normal'            => $values[1] ?? 0, 'jiwa_normal'    => $values[2] ?? 0,
            'fitur_1_normal'    => $values[0], 'fitur_2_normal'       => $values[1] ?? 0, 'fitur_3_normal' => $values[2] ?? 0,
            'centroid_values'   => json_encode($values), 'created_at' => now(), 'updated_at'               => now(),
        ];
        if ($iteration !== null) {
            $payload['iterasi'] = $iteration;
        }

        DB::table($table)->insert($payload);
    }

    private function number($value): ?float
    {
        if ($value === null) {
            return null;
        }

        $text = trim((string) $value);
        if ($text === '' || ! is_numeric($text)) {
            return null;
        }

        $number = (float) $text;
        return is_finite($number) ? $number : null;
    }

    private function distance(array $a, array $b): float
    {
        $sum = 0.0;
        foreach ($a as $i => $value) {
            $sum += ($value - $b[$i]) ** 2;
        }

        return sqrt($sum);
    }
}
