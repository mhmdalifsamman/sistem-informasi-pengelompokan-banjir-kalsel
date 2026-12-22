<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MasterDataController extends Controller
{
    private array $masters = [
        'kabupaten-kota' => [
            'title'  => 'Kabupaten/Kota', 'table' => 'm_kabupaten_kota', 'key' => 'id_kabupaten_kota',
            'fields' => [
                'nama_kabupaten_kota' => ['label' => 'Nama Kabupaten/Kota', 'type' => 'text', 'rules' => 'required|string|max:150'],
                'jenis_wilayah'       => ['label' => 'Jenis Wilayah', 'type' => 'select', 'options' => ['Kabupaten' => 'Kabupaten', 'Kota' => 'Kota'], 'rules' => 'required|in:Kabupaten,Kota'],
            ],
        ],
        'kecamatan'      => [
            'title'  => 'Kecamatan', 'table' => 'm_kecamatan', 'key' => 'id_kecamatan',
            'fields' => [
                'id_kabupaten_kota' => ['label' => 'Kabupaten/Kota', 'type' => 'relation', 'table' => 'm_kabupaten_kota', 'value' => 'id_kabupaten_kota', 'text' => 'nama_kabupaten_kota', 'rules' => 'required|exists:m_kabupaten_kota,id_kabupaten_kota'],
                'nama_kecamatan'    => ['label' => 'Nama Kecamatan', 'type' => 'text', 'rules' => 'required|string|max:150'],
            ],
        ],
        'kelurahan'      => [
            'title'  => 'Kelurahan', 'table' => 'm_kelurahan', 'key' => 'id_kelurahan',
            'fields' => [
                'id_kecamatan'   => ['label' => 'Kecamatan', 'type' => 'relation', 'table' => 'm_kecamatan', 'value' => 'id_kecamatan', 'text' => 'nama_kecamatan', 'rules' => 'required|exists:m_kecamatan,id_kecamatan'],
                'nama_kelurahan' => ['label' => 'Nama Kelurahan', 'type' => 'text', 'rules' => 'required|string|max:150'],
            ],
        ],
        'jenis-bencana'  => [
            'title'  => 'Jenis Bencana', 'table' => 'm_jenis_bencana', 'key' => 'id_jenis_bencana',
            'fields' => [
                'nama_jenis_asli' => ['label' => 'Nama Jenis Asli', 'type' => 'text', 'rules' => 'required|string|max:180'],
                'kategori_baku'   => ['label' => 'Kategori Baku', 'type' => 'text', 'rules' => 'nullable|string|max:180'],
            ],
        ],
        'sumber-data'    => [
            'title'  => 'Sumber Data', 'table' => 'm_sumber_data', 'key' => 'id_sumber',
            'fields' => [
                'nama_sumber'  => ['label' => 'Nama Sumber', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'periode_data' => ['label' => 'Periode Data', 'type' => 'textarea', 'rules' => 'nullable|string'],
                'is_simulasi'  => ['label' => 'Data Simulasi?', 'type' => 'select', 'options' => ['Tidak' => 'Tidak', 'Ya' => 'Ya'], 'rules' => 'required|in:Tidak,Ya'],
                'keterangan'   => ['label' => 'Keterangan', 'type' => 'textarea', 'rules' => 'nullable|string'],
            ],
        ],
        'model-cluster'  => [
            'title'  => 'Model Cluster', 'table' => 'm_model_cluster', 'key' => 'id_model_cluster',
            'fields' => [
                'id_sumber'     => ['label' => 'Sumber Data', 'type' => 'relation', 'table' => 'm_sumber_data', 'value' => 'id_sumber', 'text' => 'nama_sumber', 'rules' => 'required|exists:m_sumber_data,id_sumber'],
                'nama_model'    => ['label' => 'Nama Model', 'type' => 'text', 'rules' => 'required|string|max:255'],
                'label_cluster' => ['label' => 'Label Cluster', 'type' => 'text', 'rules' => 'required|string|max:100'],
                'nomor_cluster' => ['label' => 'Nomor Cluster', 'type' => 'number', 'rules' => 'nullable|integer|min:1'],
            ],
        ],
        'tahun'          => [
            'title'  => 'Tahun', 'table' => 'm_tahun', 'key' => 'id_tahun',
            'fields' => [
                'tahun' => ['label' => 'Tahun Kejadian', 'type' => 'number', 'rules' => 'required|integer|min:1900|max:2200'],
            ],
        ],
    ];

    private function config(string $type): array
    {
        abort_unless(isset($this->masters[$type]), 404);
        return $this->masters[$type];
    }

    private function options(array $config): array
    {
        $options = [];
        foreach ($config['fields'] as $name => $field) {
            if (($field['type'] ?? '') === 'relation') {
                $options[$name] = DB::table($field['table'])
                    ->orderBy($field['text'])
                    ->pluck($field['text'], $field['value'])->all();
            } elseif (($field['type'] ?? '') === 'select') {
                $options[$name] = $field['options'];
            }
        }
        return $options;
    }

    public function index(Request $request, string $type)
    {
        $config = $this->config($type);
        $query  = DB::table($config['table']);
        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($sub) use ($config, $search) {
                foreach ($config['fields'] as $field => $definition) {
                    if (in_array($definition['type'], ['text', 'textarea', 'number'], true)) {
                        $sub->orWhere($field, 'like', "%{$search}%");
                    }
                }
            });
        }
        $items = $query->orderBy($config['key'])->paginate(15)->withQueryString();

        foreach ($items as $item) {
            $item->_display = [];
            foreach ($config['fields'] as $field => $definition) {
                $value = $item->{$field} ?? null;
                if (($definition['type'] ?? '') === 'relation') {
                    $value = DB::table($definition['table'])
                        ->where($definition['value'], $value)
                        ->value($definition['text']) ?? $value;
                } elseif (($definition['type'] ?? '') === 'select') {
                    $value = $definition['options'][$value] ?? $value;
                }
                $item->_display[$field] = $value;
            }
        }

        return view('master-data.index', compact('config', 'type', 'items', 'search'));
    }

    public function create(string $type)
    {
        $config  = $this->config($type);
        $options = $this->options($config);
        return view('master-data.form', compact('config', 'type', 'options'))->with('item', null);
    }

    public function store(Request $request, string $type)
    {
        $config = $this->config($type);
        $data   = $this->validatedData($request, $config);
        DB::table($config['table'])->insert($data);
        return redirect()->route('master-data.index', $type)->with('success', $config['title'] . ' berhasil ditambahkan.');
    }

    public function edit(string $type, int $id)
    {
        $config = $this->config($type);
        $item   = DB::table($config['table'])->where($config['key'], $id)->first();
        abort_if(! $item, 404);
        $options = $this->options($config);
        return view('master-data.form', compact('config', 'type', 'options', 'item'));
    }

    public function update(Request $request, string $type, int $id)
    {
        $config = $this->config($type);
        $exists = DB::table($config['table'])->where($config['key'], $id)->exists();
        abort_unless($exists, 404);
        $data = $this->validatedData($request, $config, $id);
        DB::table($config['table'])->where($config['key'], $id)->update($data);
        return redirect()->route('master-data.index', $type)->with('success', $config['title'] . ' berhasil diperbarui.');
    }

    public function destroy(string $type, int $id)
    {
        $config = $this->config($type);

        $query = DB::table($config['table'])
            ->where($config['key'], $id);

        if (! $query->exists()) {
            return redirect()
                ->route('master-data.index', $type)
                ->with('error', 'Data yang akan dihapus tidak ditemukan.');
        }

        try {
            $deleted = $query->delete();

            if ($deleted === 0) {
                return redirect()
                    ->route('master-data.index', $type)
                    ->with('error', 'Data gagal dihapus atau sudah tidak tersedia.');
            }

            return redirect()
                ->route('master-data.index', $type)
                ->with('success', 'Data berhasil dihapus.');

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('master-data.index', $type)
                ->with('error', 'Data tidak dapat dihapus karena masih digunakan oleh data lain.');
        }
    }

    private function validatedData(Request $request, array $config, ?int $id = null): array
    {
        $rules = [];

        foreach ($config['fields'] as $field => $definition) {
            $rules[$field] = $definition['rules'];
        }

        $table = $config['table'];

        // Validasi unik nama Kabupaten/Kota
        if ($table === 'm_kabupaten_kota') {
            $rules['nama_kabupaten_kota'] = [
                'required',
                'string',
                'max:150',
                Rule::unique($table, 'nama_kabupaten_kota')
                    ->ignore($id, $config['key']),
            ];
        }

        // Validasi unik Kecamatan dalam Kabupaten/Kota yang sama
        if ($table === 'm_kecamatan') {
            $rules['nama_kecamatan'] = [
                'required',
                'string',
                'max:150',
                Rule::unique($table, 'nama_kecamatan')
                    ->where(fn($query) => $query->where(
                        'id_kabupaten_kota',
                        $request->input('id_kabupaten_kota')
                    ))
                    ->ignore($id, $config['key']),
            ];
        }

        // Validasi unik Kelurahan dalam Kecamatan yang sama
        if ($table === 'm_kelurahan') {
            $rules['nama_kelurahan'] = [
                'required',
                'string',
                'max:150',
                Rule::unique($table, 'nama_kelurahan')
                    ->where(fn($query) => $query->where(
                        'id_kecamatan',
                        $request->input('id_kecamatan')
                    ))
                    ->ignore($id, $config['key']),
            ];
        }

        // Validasi unik nama jenis bencana
        if ($table === 'm_jenis_bencana') {
            $rules['nama_jenis_asli'] = [
                'required',
                'string',
                'max:180',
                Rule::unique($table, 'nama_jenis_asli')
                    ->ignore($id, $config['key']),
            ];
        }
        // Validasi unik nama Sumber Data
        if ($table === 'm_sumber_data') {
            $rules['nama_sumber'] = [
                'required',
                'string',
                'max:255',
                Rule::unique($table, 'nama_sumber')
                    ->ignore($id, $config['key']),
            ];
        }

        // Validasi kombinasi sumber, model, dan nomor cluster.
        // Jika nomor_cluster NULL, validasi kombinasi ini dilewati
        // sesuai perilaku indeks unik MySQL.
        if (
            $table === 'm_model_cluster' &&
            $request->filled('nomor_cluster')
        ) {
            $rules['nama_model'] = [
                'required',
                'string',
                'max:255',
                Rule::unique($table, 'nama_model')
                    ->where(fn($query) => $query
                            ->where('id_sumber', $request->input('id_sumber'))
                            ->where('nomor_cluster', $request->input('nomor_cluster'))
                    )
                    ->ignore($id, $config['key']),
            ];
        }

        // Validasi tahun
        if ($table === 'm_tahun') {
            $rules['tahun'] = [
                'required',
                'integer',
                'min:1900',
                'max:2200',
                Rule::unique($table, 'tahun')
                    ->ignore($id, $config['key']),
            ];
        }

        $data = $request->validate($rules);

        $data['updated_at'] = now();

        if ($id === null) {
            $data[$config['key']] = ((int) DB::table($table)->max($config['key'])) + 1;
            $data['created_at']   = now();
        }

        return $data;
    }

}
