@extends('layouts.app')

@section('content')
    <div class="container-fluid py-3">

        {{-- Judul Halaman --}}
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Data Jenis Bencana</h4>
            <p class="text-muted mb-0">
                Informasi jenis kejadian banjir berdasarkan kecamatan dan kelurahan
                di Kota Banjarmasin.
            </p>
        </div>

        {{-- Notifikasi Berhasil --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Ringkasan --}}
        <div class="row g-3 mb-4 statistik-bencana">

            <div class="col-md-4">
                <div class="card statistik-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon stat-orange">
                            <i class="bi bi-cloud-rain fs-3"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Jenis Bencana</div>
                            <h4 class="fw-bold mb-0">
                                {{ number_format($totalJenis) }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card statistik-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-success-subtle text-success p-3">
                            <i class="bi bi-clipboard-data fs-3"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Kejadian Tercatat</div>
                            <h4 class="fw-bold mb-0">
                                {{ number_format($totalKejadian) }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card statistik-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-warning-subtle text-warning p-3">
                            <i class="bi bi-geo-alt fs-3"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Kelurahan Tercatat</div>
                            <h4 class="fw-bold mb-0">
                                {{ number_format($totalKelurahan) }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Tabel Data --}}
        <div class="card border-0 shadow-sm">


            <div class="card-header bg-white border-0 p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="fw-bold mb-1">Daftar Jenis Bencana</h5>
                        <p class="text-muted small mb-0">
                            Kelola data kejadian bencana yang tersimpan dalam database.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <form action="{{ route('jenis-bencana.index') }}" method="GET" class="search-bencana">

                            <input type="text" name="search" class="form-control"
                                placeholder="Cari jenis atau kelurahan..." value="{{ $keyword }}">

                            <button type="submit" class="btn btn-search">
                                <i class="bi bi-search"></i>
                            </button>

                            @if ($keyword)
                                <a href="{{ route('jenis-bencana.index') }}" class="btn btn-reset">
                                    Reset
                                </a>
                            @endif
                        </form>

                        @if(auth()->user()?->role === 'admin')
                        <a href="{{ route('jenis-bencana.create') }}" class="btn btn-tambah">
                            <i class="bi bi-plus-circle me-1"></i>
                            Tambah Data
                        </a>
                        @endif
                    </div>
                </div>
            </div>


            <div class="card-body px-4">

                <div class="table-responsive">

                    <table class="table table-hover align-middle table-bencana">
                        <colgroup>
                            <col style="width: 5%">
                            <col style="width: 14%">
                            <col style="width: 15%">
                            <col style="width: 15%">
                            <col style="width: 11%">
                            <col style="width: 13%">
                            <col style="width: 14%">
                            <col style="width: 13%">
                        </colgroup>

                        <thead class="table-light">
                            <tr>
                                <th width="60">No.</th>
                                <th>Jenis Bencana</th>
                                <th>Kecamatan</th>
                                <th>Kelurahan</th>
                                <th>Tinggi Air</th>
                                <th>KK Terdampak</th>
                                <th>Jiwa Terdampak</th>
                                @if(auth()->user()?->role === 'admin')
                                    <th class="text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($dataBencana as $index => $data)
                                <tr>
                                    <td>
                                        {{ $dataBencana->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <span class="fw-semibold">
                                            {{ $data->jenis_banjir }}
                                        </span>
                                    </td>

                                    <td>{{ $data->kecamatan }}</td>

                                    <td>{{ $data->kelurahan }}</td>

                                    <td>
                                        {{ $data->tinggi_air !== null ? number_format($data->tinggi_air) . ' cm' : '-' }}
                                    </td>

                                    <td>
                                        {{ $data->kk_terdampak !== null ? number_format($data->kk_terdampak) : '-' }}
                                    </td>

                                    @if(auth()->user()?->role === 'admin')
<td>
                                        {{ $data->jiwa_terdampak !== null ? number_format($data->jiwa_terdampak) : '-' }}
                                    </td>

                                    {{-- Tombol Aksi --}}
                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-2">

                                            {{-- Edit --}}
                                            <a href="{{ route('jenis-bencana.edit', $data->id) }}"
                                                class="btn btn-sm btn-warning" title="Edit Data">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            {{-- Hapus --}}
                                            <form action="{{ route('jenis-bencana.destroy', $data->id) }}" method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus data bencana ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus Data">
                                                    <i class="bi bi-trash"></i>
                                                </button>

                                            </form>

                                        </div>

                                    </td>
@endif
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="bi bi-inbox fs-1 text-muted"></i>

                                        <p class="text-muted mt-2 mb-0">
                                            @if ($keyword)
                                                Data tidak ditemukan untuk pencarian
                                                "{{ $keyword }}".
                                            @else
                                                Belum terdapat data jenis bencana pada database.
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                @if ($dataBencana->hasPages())
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                        <small class="text-muted">
                            Menampilkan {{ $dataBencana->firstItem() ?? 0 }}
                            sampai {{ $dataBencana->lastItem() ?? 0 }}
                            dari {{ $dataBencana->total() }} data
                        </small>

                        {{ $dataBencana->links() }}

                    </div>
                @endif

            </div>
        </div>

    </div>
    <style>
        /* Tabel Data Jenis Bencana */
        .table-bencana {
            width: 100%;
            table-layout: fixed;
            margin-bottom: 0;
            font-size: 13px;
            color: #475569;
        }

        .table-bencana thead th {
            background-color: #343a40;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 14px 10px;
            vertical-align: middle;
            white-space: normal;
        }

        .table-bencana tbody td {
            padding: 13px 10px;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        .table-bencana tbody tr {
            border-bottom: 1px solid #e9edf2;
        }

        .table-bencana tbody tr:hover {
            background-color: #fff7ed;
        }

        .table-bencana tbody td:last-child {
            white-space: nowrap;
        }

        .table-bencana .btn {
            border-radius: 8px;
            min-width: 34px;
            min-height: 34px;
        }

        /* Tampilan tablet dan HP */
        @media (max-width: 992px) {
            .table-bencana {
                min-width: 900px;
            }

            .table-responsive {
                overflow-x: auto;
            }
        }


        /* Header dan toolbar Data Jenis Bencana */
        .search-bencana {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-bencana .form-control {
            width: 230px;
            min-height: 42px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13px;
            box-shadow: none;
        }

        .search-bencana .form-control:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.12);
        }

        .btn-search {
            min-width: 42px;
            height: 42px;
            border: none;
            border-radius: 8px;
            background: #f97316;
            color: white;
        }

        .btn-search:hover {
            background: #ea580c;
            color: white;
        }

        .btn-reset {
            min-height: 42px;
            display: flex;
            align-items: center;
            border-radius: 8px;
            font-size: 13px;
            border: 1px solid #e2e8f0;
            color: #64748b;
        }

        .btn-tambah {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 18px;
            border: none;
            border-radius: 8px;
            background: #168653;
            color: white;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(22, 134, 83, 0.15);
        }

        .btn-tambah:hover {
            background: #116b42;
            color: white;
        }

        @media (max-width: 768px) {
            .search-bencana {
                width: 100%;
            }

            .search-bencana .form-control {
                width: 100%;
                flex: 1;
            }

            .btn-tambah {
                width: 100%;
            }
        }


        /* Kartu Statistik BPBD */
        .statistik-card {
            position: relative;
            overflow: hidden;
            border: 1px solid #edf0f3;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
            transition: all 0.25s ease;
        }

        .statistik-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.09);
            border-color: #fed7aa;
        }

        .statistik-card::after {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            right: -35px;
            bottom: -45px;
            border-radius: 50%;
            background: rgba(249, 115, 22, 0.06);
        }

        .statistik-card .card-body {
            padding: 22px;
        }

        .stat-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            flex-shrink: 0;
        }

        .stat-icon i {
            font-size: 27px;
        }

        .stat-orange {
            color: #f97316;
            background: #fff0e5;
        }

        .stat-green {
            color: #15945b;
            background: #e4f5ec;
        }

        .stat-yellow {
            color: #e5a000;
            background: #fff5d6;
        }

        .statistik-card .text-muted {
            font-size: 12px;
            font-weight: 500;
        }

        .statistik-card h4 {
            font-size: 25px;
            font-weight: 800;
            color: #252b35;
            margin-top: 3px;
        }


        /* Pagination BPBD */
        .pagination {
            gap: 5px;
            margin-bottom: 0;
        }

        .pagination .page-link {
            border: 1px solid #e5e7eb;
            border-radius: 8px !important;
            min-width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            background: #ffffff;
            box-shadow: none;
        }

        .pagination .page-link:hover {
            background: #fff0e5;
            border-color: #fdba74;
            color: #ea580c;
        }

        .pagination .page-item.active .page-link {
            background: #f97316;
            border-color: #f97316;
            color: #ffffff;
        }

        .pagination .page-item.disabled .page-link {
            background: #f3f4f6;
            color: #9ca3af;
            border-color: #e5e7eb;
        }



        /* Tombol Aksi Data */
        .table-bencana tbody td .btn-warning {
            background: #fff1dc;
            color: #d97706;
            border: 1px solid #fed7aa;
            border-radius: 8px;
            min-width: 34px;
            min-height: 34px;
            transition: all 0.2s ease;
        }

        .table-bencana tbody td .btn-warning:hover {
            background: #f59e0b;
            color: #ffffff;
            border-color: #f59e0b;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(245, 158, 11, 0.2);
        }

        .table-bencana tbody td .btn-danger {
            background: #fff0f0;
            color: #dc3545;
            border: 1px solid #fecaca;
            border-radius: 8px;
            min-width: 34px;
            min-height: 34px;
            transition: all 0.2s ease;
        }

        .table-bencana tbody td .btn-danger:hover {
            background: #dc3545;
            color: #ffffff;
            border-color: #dc3545;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(220, 53, 69, 0.2);
        }
    </style>

@endsection
