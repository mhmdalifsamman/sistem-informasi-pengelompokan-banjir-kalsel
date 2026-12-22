@extends('layouts.app')
@section('title', 'Data Kecamatan')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">Data Kecamatan</h4>
    <p class="text-muted mb-0">
        Informasi persebaran kejadian banjir berdasarkan kecamatan
        di Kota Banjarmasin.
    </p>
</div>

{{-- Ringkasan --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Kecamatan</div>
                <h3 class="fw-bold mb-0">
                    {{ $totalKecamatan }}
                </h3>
                <small class="text-muted">Kecamatan terdata</small>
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
                <small class="text-muted">Seluruh data kejadian</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Data Berhasil Dikelompokkan</div>
                <h3 class="fw-bold mb-0">
                    {{ number_format($totalCluster) }}
                </h3>
                <small class="text-muted">Data yang memiliki hasil cluster</small>
            </div>
        </div>
    </div>

</div>

{{-- Tabel Kecamatan --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">Rekapitulasi Data Banjir per Kecamatan</h6>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th class="text-center">No.</th>
                    <th>Nama Kecamatan</th>
                    <th class="text-center">Jumlah Data</th>
                    <th class="text-center">Jumlah Kelurahan</th>
                    <th class="text-center">Cluster 1</th>
                    <th class="text-center">Cluster 2</th>
                    <th class="text-center">Cluster 3</th>
                </tr>
            </thead>

            <tbody>
                @php
                    $nomor = 0;
                @endphp

                @forelse ($kecamatan as $k)
                    @if (strtolower(trim($k->kecamatan)) !== 'seluruh kota (tidak dirinci)')
                        @php
                            $nomor++;
                        @endphp

                        <tr>
                            <td class="text-center">
                                {{ $nomor }}
                            </td>

                            <td class="fw-semibold">
                                {{ $k->kecamatan }}
                            </td>

                            <td class="text-center">
                                {{ number_format($k->total_data) }}
                            </td>

                            <td class="text-center">
                                {{ $k->total_kelurahan }}
                            </td>

                            <td class="text-center">
                                <span class="badge bg-danger">
                                    {{ number_format($k->cluster_tinggi) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-warning text-dark">
                                    {{ number_format($k->cluster_sedang) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-success">
                                    {{ number_format($k->cluster_rendah) }}
                                </span>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data kecamatan.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>

    <div class="card-footer bg-white">
        {{ $kecamatan->links() }}
    </div>

</div>

@endsection
