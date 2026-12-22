<?php
    namespace App\Exports;

    use App\Models\KmeansHasilCluster;
    use Illuminate\Database\Eloquent\Builder;
    use Maatwebsite\Excel\Concerns\FromQuery;
    use Maatwebsite\Excel\Concerns\ShouldAutoSize;
    use Maatwebsite\Excel\Concerns\WithHeadings;
    use Maatwebsite\Excel\Concerns\WithMapping;
    use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

    class HasilClusterExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStrictNullComparison
    {
    protected int $prosesId;
    protected int $tahun;
    protected ?int $cluster;
    protected string $keyword;
    protected string $jenisDataset;

    public function __construct(
        int $prosesId,
        int $tahun,
        ?int $cluster = null,
        string $keyword = '',
        string $jenisDataset = 'DIBI'
    ) {
        $this->prosesId     = $prosesId;
        $this->tahun        = $tahun;
        $this->cluster      = $cluster;
        $this->keyword      = $keyword;
        $this->jenisDataset = strtoupper($jenisDataset);
    }

    public function query(): Builder
    {
        $query = KmeansHasilCluster::with('unitAnalisis')
            ->where('kmeans_proses_id', $this->prosesId)
            ->where('tahun', $this->tahun);

        if (in_array($this->cluster, [1, 2, 3], true)) {
            $query->where('cluster', $this->cluster);
        }

        if ($this->keyword !== '') {
            $keyword      = $this->keyword;
            $jenisDataset = $this->jenisDataset;

            $query->whereHas('unitAnalisis', function ($q) use (
                $keyword,
                $jenisDataset
            ) {
                if ($jenisDataset === 'ROB') {
                    $q->where('kecamatan', 'LIKE', "%{$keyword}%")
                        ->orWhere('kelurahan', 'LIKE', "%{$keyword}%");
                } else {
                    $q->where(
                        'kabupaten_kota',
                        'LIKE',
                        "%{$keyword}%"
                    );
                }
            });
        }

        return $query
            ->orderBy('cluster')
            ->orderBy('kmeans_unit_analisis_id');
    }

    public function headings(): array
    {
        if ($this->jenisDataset === 'ROB') {
            return [
                'Kecamatan',
                'Kelurahan',
                'Tinggi Genangan (cm)',
                'Durasi Genangan (jam)',
                'Cluster',
            ];
        }

        return [
            'Kabupaten/Kota',
            'Terdampak/Mengungsi',
            'Rumah Terendam',
            'Rumah Rusak Berat',
            'Cluster',
        ];
    }

    public function map($row): array
    {
        $unit = $row->unitAnalisis;

        $label = [
            1 => 'Cluster 1 - Dampak Tinggi',
            2 => 'Cluster 2 - Dampak Sedang',
            3 => 'Cluster 3 - Dampak Rendah',
        ];

        if ($this->jenisDataset === 'ROB') {
            return [
                $unit?->kecamatan ?? '-',
                $unit?->kelurahan ?? '-',
                is_numeric($unit?->fitur_1)
                    ? $unit->fitur_1 : 0,
                is_numeric($unit?->fitur_2)
                    ? $unit->fitur_2 : 0,
                $label[(int) $row->cluster] ?? 'Tidak diketahui',
            ];
        }

        return [
            $unit?->kabupaten_kota ?? '-',
            is_numeric($unit?->fitur_1)
                ? $unit->fitur_1 : 0,
            is_numeric($unit?->fitur_2)
                ? $unit->fitur_2 : 0,
            is_numeric($unit?->fitur_3)
                ? $unit->fitur_3 : 0,
            $label[(int) $row->cluster] ?? 'Tidak diketahui',
        ];
    }
}
