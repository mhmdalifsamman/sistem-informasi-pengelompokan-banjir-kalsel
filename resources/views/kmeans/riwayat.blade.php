@extends('layouts.app')

@section('title', 'Riwayat Proses K-Means | BPBD')

@push('styles')
    <style>
        .history-page {
            --history-navy: #17283d;
            --history-ink: #263445;
            --history-muted: #596779;
            --history-line: #e5dfd5;
            --history-orange: #e87519;
            color: var(--history-ink);
        }

        .history-page .history-head {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            min-height: 10rem;
            margin-bottom: 1.25rem;
            padding: 1.6rem 1.8rem;
            color: #fff;
            background: linear-gradient(115deg, #17283d 0%, #203750 62%, #344b63 100%);
            border: 1px solid rgb(255 255 255 / 10%);
            border-radius: 1rem;
            box-shadow: 0 12px 28px rgb(23 40 61 / 14%);
        }

        .history-page .history-head::after {
            content: "";
            position: absolute;
            width: 17rem;
            height: 17rem;
            top: -11rem;
            right: 10%;
            border: 1px solid rgb(255 255 255 / 9%);
            border-radius: 50%;
            box-shadow: 0 0 0 2rem rgb(255 255 255 / 3%), 0 0 0 4rem rgb(255 255 255 / 2%);
            pointer-events: none;
        }

        .history-page .history-head>div {
            position: relative;
            z-index: 1;
        }

        .history-page .master-page__eyebrow {
            margin-bottom: .55rem;
            color: #f6b77d;
            font-size: .82rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .history-page .history-head h1 {
            margin: 0 0 .45rem;
            color: #fff;
            font-size: clamp(1.55rem, 2vw, 2rem);
            font-weight: 800;
            letter-spacing: -.025em;
        }

        .history-page .history-head p {
            margin: 0;
            color: #e0e8f1;
            font-size: .98rem;
            font-weight: 500;
            line-height: 1.55;
        }

        .history-page .history-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--history-line);
            border-radius: 1rem;
            box-shadow: 0 5px 18px rgb(38 52 69 / 6%);
        }

        .history-page .master-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            min-height: 3.8rem;
            padding: .95rem 1.2rem;
            color: var(--history-ink);
            background: #fbf9f5;
            border-bottom: 1px solid var(--history-line);
            font-size: .96rem;
        }

        .history-page .master-page__count {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .45rem .75rem;
            color: #34465b;
            background: #f0e9dd;
            border: 1px solid #e3d9ca;
            border-radius: 999px;
            font-size: .84rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .history-page .history-table {
            width: 100%;
        }

        .history-page .history-table table {
            min-width: 980px;
            color: var(--history-ink);
            font-size: .9rem;
        }

        .history-page .history-table thead th {
            padding: .95rem .85rem;
            color: #465366;
            background: #f0ede5;
            border-bottom: 1px solid #ded7cb;
            font-size: .78rem;
            font-weight: 850;
            letter-spacing: .045em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .history-page .history-table tbody td {
            padding: .9rem .85rem;
            color: #344256;
            border-color: #eee9e1;
            font-size: .9rem;
            font-weight: 550;
            vertical-align: middle;
        }

        .history-page .history-table tbody tr:nth-child(even) td {
            background: #fbf9f5;
        }

        .history-page .history-table tbody tr:hover td {
            background: #fff3e8;
        }

        .history-page .history-version,
        .history-page .history-dataset,
        .history-page .history-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            min-height: 1.8rem;
            padding: .25rem .65rem;
            border-radius: 999px;
            font-size: .8rem;
            font-weight: 850;
            white-space: nowrap;
        }

        .history-page .history-version {
            color: #fff;
            background: var(--history-navy);
        }

        .history-page .history-dataset {
            color: #a64e12;
            background: #fff0e2;
            border: 1px solid #f3d4b8;
        }

        .history-page .history-status--ok {
            color: #17633d;
            background: #e5f5eb;
        }

        .history-page .history-status--other {
            color: #77500d;
            background: #fff4d6;
        }

        .history-page .master-empty {
            padding: 2.5rem 1rem !important;
            color: var(--history-muted) !important;
            text-align: center;
            font-size: .92rem !important;
        }

        .history-page .master-empty strong {
            color: var(--history-ink);
            font-size: 1rem;
        }

        @media (max-width: 767.98px) {
            .history-page .history-head {
                align-items: flex-start;
                min-height: auto;
                padding: 1.25rem;
            }

            .history-page .master-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-3 history-page">
        <div class="history-head">
            <div>
                <div class="master-page__eyebrow">Pengelolaan K-Means</div>
                <h1>Riwayat Proses K-Means</h1>
                <p>Daftar seluruh proses pengelompokan data banjir yang telah dilakukan.</p>
            </div>
        </div>

        <section class="history-card">
            <div class="master-toolbar">
                <div class="fw-bold"><i class="bi bi-clock-history me-2" style="color:#C85D16"></i>Daftar proses tersimpan
                </div>
                <span class="master-page__count"><i class="bi bi-database-check"></i> {{ $prosesList->count() }} proses</span>
            </div>
            <div class="table-responsive history-table">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Versi</th>
                            <th>Nama Proses</th>
                            <th>Dataset</th>
                            <th>Status</th>
                            <th>Jumlah Data</th>
                            <th>Total Iterasi</th>
                            <th>Total SSE</th>
                            <th>Tanggal Proses</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($prosesList as $proses)
                            <tr>
                                <td><span class="history-version">V{{ $proses->versi }}</span></td>
                                <td class="fw-semibold">{{ $proses->nama_proses }}</td>
                                <td>
                                    @if (in_array(strtoupper($proses->jenis_dataset ?? ''), ['DIBI', 'ROB']))
                                        <span class="history-dataset">{{ strtoupper($proses->jenis_dataset) }}</span>
                                    @else
                                        <span class="text-muted">{{ $proses->jenis_dataset ?? '-' }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if (strtolower($proses->status) === 'berhasil')
                                        <span class="history-status history-status--ok"><i
                                                class="bi bi-check-circle-fill"></i>{{ ucfirst($proses->status) }}</span>
                                    @else
                                        <span class="history-status history-status--other"><i
                                                class="bi bi-info-circle-fill"></i>{{ ucfirst($proses->status) }}</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ number_format($proses->jumlah_data, 0, ',', '.') }}</td>
                                <td>{{ number_format($proses->total_iterasi, 0, ',', '.') }}</td>
                                <td class="font-monospace">
                                    {{ $proses->total_sse !== null ? number_format($proses->total_sse, 4, ',', '.') : '-' }}
                                </td>
                                <td class="text-nowrap">
                                    {{ $proses->tanggal_mulai ? $proses->tanggal_mulai->format('d-m-Y H:i') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="master-empty">
                                    <i class="bi bi-clock-history fs-2 d-block mb-2"></i>
                                    <strong>Belum ada riwayat proses</strong>
                                    <div class="small mt-1">Proses K-Means yang tersimpan akan ditampilkan di sini.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
