
@extends('layouts.app')

@section('title', 'Data Kelurahan')

@section('content')
<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Data Kelurahan</h4>
        <p class="text-muted mb-0">
            Rekapitulasi kejadian banjir berdasarkan kelurahan
            di Kota Banjarmasin.
        </p>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Kelurahan</div>
                    <h3 class="fw-bold mb-0">
                        {{ number_format($totalKelurahan) }}
                    </h3>
                    <small class="text-muted">Kelurahan tercatat</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Data Banjir</div>
                    <h3 class="fw-bold mb-0">
                        {{ number_format($totalData) }}
                    </h3>
                    <small class="text-muted">Data berdasarkan kelurahan</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Data Sudah Dikelompokkan</div>
                    <h3 class="fw-bold mb-0">
                        {{ number_format($totalCluster) }}
                    </h3>
                    <small class="text-muted">Data yang memiliki cluster</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel kelurahan --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                Rekapitulasi Data Banjir per Kelurahan
            </h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Kelurahan</th>
                            <th>Nama Kecamatan</th>
                            <th class="text-center">Total Data</th>
                            <th class="text-center">Cluster 1</th>
                            <th class="text-center">Cluster 2</th>
                            <th class="text-center">Cluster 3</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kelurahans as $index => $kelurahan)
                            <tr>
                                <td class="text-center">
                                    {{ $kelurahans->firstItem() + $index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $kelurahan->kelurahan }}
                                </td>

                                <td>
                                    {{ $kelurahan->kecamatan }}
                                </td>

                                <td class="text-center">
                                    {{ number_format($kelurahan->total_data) }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-danger">
                                        {{ number_format($kelurahan->cluster_tinggi) }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-warning text-dark">
                                        {{ number_format($kelurahan->cluster_sedang) }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-success">
                                        {{ number_format($kelurahan->cluster_rendah) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data kelurahan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

        <div class="card-footer bg-white">
            {{ $kelurahans->links() }}
        </div>

    </div>

</div>
@endsection