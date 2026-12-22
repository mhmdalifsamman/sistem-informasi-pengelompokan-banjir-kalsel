@extends('layouts.app')

@section('title', 'Data Wilayah | BPBD Kota Banjarmasin')

@section('content')
    @php
        $isDibi = $dataset === 'DIBI';
        $fmt = fn($value, $decimals = 0) => $value === null ? '-' : number_format((float) $value, $decimals, ',', '.');

        $clusterInfo = function ($cluster) {
            return match ((int) $cluster) {
                1 => ['Tinggi', 'cluster-high'],
                2 => ['Sedang', 'cluster-medium'],
                3 => ['Rendah', 'cluster-low'],
                default => ['Belum diklaster', 'cluster-none'],
            };
        };
    @endphp

    <style>
        .wilayah-wrap {
            color: #263445
        }

        .wilayah-hero {
            padding: 26px 28px;
            border-radius: 18px;
            background: linear-gradient(120deg, #9b4519, #e87519 68%, #f59a48);
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            box-shadow: 0 12px 28px #9b451926
        }

        .wilayah-hero h1 {
            font-size: 25px;
            font-weight: 750;
            margin: 0 0 7px
        }

        .wilayah-hero p {
            margin: 0;
            color: #fff9;
            font-size: 13px
        }

        .wilayah-hero a {
            background: #fff;
            color: #a84c17;
            text-decoration: none;
            border-radius: 10px;
            padding: 10px 15px;
            font-weight: 700;
            font-size: 13px;
            white-space: nowrap
        }

        .wilayah-tabs {
            display: flex;
            gap: 8px;
            margin: 20px 0 14px
        }

        .wilayah-tabs a {
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            background: #fff;
            color: #687386;
            border: 1px solid #e7e2da
        }

        .wilayah-tabs a.active {
            background: #e87519;
            color: #fff;
            border-color: #e87519;
            box-shadow: 0 5px 12px #e875192b
        }

        .wilayah-note {
            background: #fff8f1;
            border: 1px solid #f4d5bd;
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 16px;
            color: #81421e;
            font-size: 13px
        }

        .wilayah-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 18px
        }

        .wilayah-stat,
        .wilayah-panel {
            background: #fff;
            border: 1px solid #e7e2da;
            border-radius: 14px;
            box-shadow: 0 3px 12px #26344508
        }

        .wilayah-stat {
            padding: 17px
        }

        .wilayah-stat small {
            display: block;
            color: #788292;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em
        }

        .wilayah-stat strong {
            display: block;
            margin-top: 7px;
            font-size: 23px;
            color: #263445;
            font-weight: 800
        }

        .wilayah-stat span {
            font-size: 11px;
            color: #8b94a1
        }

        .wilayah-panel {
            overflow: hidden
        }

        .wilayah-panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            padding: 18px 20px;
            border-bottom: 1px solid #eee9e2
        }

        .wilayah-panel-head h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 750;
            color: #263445
        }

        .wilayah-panel-head p {
            margin: 4px 0 0;
            font-size: 12px;
            color: #858d99
        }

        .wilayah-filters {
            display: flex;
            gap: 9px;
            align-items: center;
            flex-wrap: wrap
        }

        .wilayah-filters input,
        .wilayah-filters select {
            height: 39px;
            border: 1px solid #e3ded6;
            border-radius: 9px;
            padding: 0 12px;
            background: #fff;
            color: #344054;
            font-size: 13px;
            min-width: 130px
        }

        .wilayah-filters input {
            min-width: 220px
        }

        .wilayah-filters button {
            height: 39px;
            border: 0;
            border-radius: 9px;
            background: #e87519;
            color: #fff;
            padding: 0 16px;
            font-weight: 700;
            cursor: pointer
        }

        .wilayah-table-wrap {
            overflow-x: auto
        }

        .wilayah-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
            font-size: 13px
        }

        .wilayah-table th {
            background: #faf7f3;
            color: #76685c;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .06em;
            padding: 13px 15px;
            white-space: nowrap
        }

        .wilayah-table td {
            padding: 13px 15px;
            border-top: 1px solid #f0ede8;
            color: #485365;
            vertical-align: middle
        }

        .wilayah-table tbody tr:hover {
            background: #fffaf5
        }

        .wilayah-table .main-cell {
            font-weight: 700;
            color: #273548
        }

        .wilayah-table .sub-cell {
            font-size: 11px;
            color: #9299a4;
            margin-top: 3px
        }

        .cluster-pill {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap
        }

        .cluster-high {
            background: #fee8df;
            color: #a83d1c
        }

        .cluster-medium {
            background: #fff3cf;
            color: #946200
        }

        .cluster-low {
            background: #e2f4e8;
            color: #247343
        }

        .cluster-none {
            background: #edf0f3;
            color: #687386
        }

        .wilayah-empty {
            padding: 38px 15px !important;
            text-align: center;
            color: #858d99 !important
        }

        .wilayah-footer {
            padding: 14px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            border-top: 1px solid #eee9e2;
            font-size: 12px;
            color: #7b8491
        }

        .wilayah-footer nav {
            display: flex;
            gap: 5px;
            flex-wrap: wrap
        }

        .wilayah-footer nav a,
        .wilayah-footer nav span {
            padding: 7px 10px;
            border: 1px solid #e7e2da;
            border-radius: 7px;
            text-decoration: none;
            color: #596475
        }

        .wilayah-footer nav span[aria-current=page] {
            background: #e87519;
            color: #fff;
            border-color: #e87519
        }

        @media(max-width:900px) {
            .wilayah-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }

            .wilayah-panel-head {
                align-items: flex-start;
                flex-direction: column
            }
        }

        @media(max-width:600px) {
            .wilayah-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 21px
            }

            .wilayah-hero h1 {
                font-size: 21px
            }

            .wilayah-stats {
                gap: 9px
            }

            .wilayah-stat {
                padding: 13px
            }

            .wilayah-stat strong {
                font-size: 19px
            }

            .wilayah-filters,
            .wilayah-filters input,
            .wilayah-filters select {
                width: 100%
            }

            .wilayah-filters button {
                width: 100%
            }
        }
    </style>

    <style>
        /* Perbaikan kontras dan penyelarasan tema Data Wilayah */
        .wilayah-wrap { color:#263445; }
        .wilayah-hero {
            min-height:148px;
            padding:27px 30px;
            background:linear-gradient(118deg,#142338 0%,#1B3049 58%,#29435D 100%);
            border:1px solid rgba(255,255,255,.08);
            box-shadow:0 12px 28px rgba(23,38,58,.16);
        }
        .wilayah-hero h1 {
            color:#FFFFFF;
            font-size:27px;
            line-height:1.2;
            letter-spacing:-.025em;
            text-shadow:0 1px 2px rgba(0,0,0,.12);
        }
        .wilayah-hero p {
            max-width:760px;
            color:#F1F5FA;
            opacity:1;
            font-size:14px;
            line-height:1.65;
            font-weight:500;
        }
        .wilayah-hero a {
            background:#E87519;
            color:#FFFFFF;
            border:1px solid #F08A36;
            box-shadow:0 5px 13px rgba(0,0,0,.15);
        }
        .wilayah-hero a:hover { background:#C85D16; color:#FFFFFF; }
        .wilayah-note {
            background:#F1E9DE;
            border:1px solid #DCCDBB;
            color:#514333;
            font-size:13.5px;
            line-height:1.7;
            padding:14px 17px;
        }
        .wilayah-note strong { color:#9A4B19; }
        .wilayah-stat, .wilayah-panel {
            background:#F8F5EF;
            border-color:#DED8CE;
            box-shadow:0 5px 17px rgba(38,52,69,.055);
        }
        .wilayah-stat small { color:#647083; }
        .wilayah-stat strong { color:#1B2B40; }
        .wilayah-stat span { color:#737E8D; }
        .wilayah-panel-head { border-bottom-color:#E2DBD0; }
        .wilayah-panel-head h2 { color:#1B2B40; }
        .wilayah-panel-head p { color:#727D8C; }
        .wilayah-filters input, .wilayah-filters select {
            background:#FCFAF6;
            border-color:#D8D0C4;
            color:#344054;
        }
        .wilayah-table th { background:#E8E1D6; color:#5D5145; }
        .wilayah-table td { color:#455164; border-top-color:#E8E1D7; }
        .wilayah-table tbody tr:nth-child(even) { background:#F1EDE5; }
        .wilayah-table tbody tr:hover { background:#ECE4D8; }
        .wilayah-footer { border-top-color:#E2DBD0; }
        @media(max-width:600px) {
            .wilayah-hero { min-height:0; padding:22px; }
            .wilayah-hero h1 { font-size:22px; }
            .wilayah-hero p { font-size:13px; }
        }
    </style>

    <div class="wilayah-wrap">
        <section class="wilayah-hero">
            <div>
                <h1>Data Wilayah Terdampak Banjir</h1>
                <p>Data unit analisis yang digunakan dalam pengelompokan K-Means BPBD Kota Banjarmasin.</p>
            </div>
            <a href="{{ route('dashboard') }}">← Dashboard</a>
        </section>

        <nav class="wilayah-tabs" aria-label="Pilih dataset">
            <a href="{{ route('wilayah.index', ['dataset' => 'DIBI']) }}" class="{{ $isDibi ? 'active' : '' }}">Data DIBI</a>
            <a href="{{ route('wilayah.index', ['dataset' => 'ROB']) }}" class="{{ !$isDibi ? 'active' : '' }}">Data ROB</a>
        </nav>

        <div class="wilayah-note">
            @if ($isDibi)
                <strong>DIBI:</strong> unit analisis per Kabupaten/Kota dan tahun. Fitur yang ditampilkan adalah penduduk
                terdampak/mengungsi, rumah terendam, dan rumah rusak berat.
            @else
                <strong>ROB:</strong> unit analisis per Kelurahan di Kota Banjarmasin. Cakupan data Januari–Februari 2026,
                dengan fitur tinggi genangan dan durasi genangan.
            @endif
            @if ($proses)
                <span> Proses yang digunakan: <strong>V{{ $proses->versi }}</strong> — {{ $proses->nama_proses }}.</span>
            @else
                <span> Belum tersedia proses K-Means berhasil untuk dataset ini.</span>
            @endif
        </div>

        <section class="wilayah-stats">
            <div class="wilayah-stat">
                <small>Total unit analisis</small>
                <strong>{{ number_format((int) $summary->total_unit, 0, ',', '.') }}</strong>
                <span>{{ $tahun ? 'Tahun ' . $tahun : 'Sesuai filter saat ini' }}</span>
            </div>
            @if ($isDibi)
                <div class="wilayah-stat">
                    <small>Penduduk terdampak/mengungsi</small>
                    <strong>{{ $fmt($summary->total_fitur_1) }}</strong>
                    <span>Akumulasi unit yang ditampilkan</span>
                </div>
                <div class="wilayah-stat">
                    <small>Rumah terendam</small>
                    <strong>{{ $fmt($summary->total_fitur_2) }}</strong>
                    <span>Akumulasi unit yang ditampilkan</span>
                </div>
                <div class="wilayah-stat">
                    <small>Rumah rusak berat</small>
                    <strong>{{ $fmt($summary->total_fitur_3) }}</strong>
                    <span>{{ number_format((int) $summary->total_tercluster, 0, ',', '.') }} unit sudah memiliki
                        cluster</span>
                </div>
            @else
                <div class="wilayah-stat">
                    <small>Tinggi genangan maksimum</small>
                    <strong>{{ $fmt($summary->total_fitur_1) }} <span>cm</span></strong>
                    <span>Nilai maksimum unit terfilter</span>
                </div>
                <div class="wilayah-stat">
                    <small>Durasi genangan maksimum</small>
                    <strong>{{ $fmt($summary->total_fitur_2, 1) }} <span>jam</span></strong>
                    <span>Nilai maksimum unit terfilter</span>
                </div>
                <div class="wilayah-stat">
                    <small>Sudah memiliki cluster</small>
                    <strong>{{ number_format((int) $summary->total_tercluster, 0, ',', '.') }}</strong>
                    <span>Dari {{ number_format((int) $summary->total_unit, 0, ',', '.') }} unit analisis</span>
                </div>
            @endif
        </section>

        <section class="wilayah-panel">
            <header class="wilayah-panel-head">
                <div>
                    <h2>Daftar Unit Analisis {{ $dataset }}</h2>
                    <p>Satu baris mewakili satu unit analisis yang digunakan dalam K-Means.</p>
                </div>
                <form class="wilayah-filters" method="GET" action="{{ route('wilayah.index') }}">
                    <input type="hidden" name="dataset" value="{{ $dataset }}">
                    <input type="search" name="q" value="{{ $keyword }}" placeholder="Cari nama wilayah...">
                    <select name="tahun" aria-label="Filter tahun">
                        <option value="">Semua tahun</option>
                        @foreach ($tahunList as $year)
                            <option value="{{ $year }}" @selected((string) $tahun === (string) $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                    <button type="submit">Terapkan</button>
                </form>
            </header>

            <div class="wilayah-table-wrap">
                <table class="wilayah-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tahun</th>
                            @if ($isDibi)
                                <th>Kabupaten/Kota</th>
                                <th>Penduduk terdampak</th>
                                <th>Rumah terendam</th>
                                <th>Rumah rusak berat</th>
                            @else
                                <th>Kecamatan</th>
                                <th>Kelurahan</th>
                                <th>Tinggi genangan</th>
                                <th>Durasi genangan</th>
                            @endif
                            <th>Jumlah data sumber</th>
                            <th>Cluster</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $index => $row)
                            @php [$clusterLabel, $clusterClass] = $clusterInfo($row->cluster); @endphp
                            <tr>
                                <td>{{ $data->firstItem() + $index }}</td>
                                <td>{{ $row->tahun }}</td>
                                @if ($isDibi)
                                    <td class="main-cell">{{ $row->kabupaten_kota }}</td>
                                    <td>{{ $fmt($row->fitur_1) }}</td>
                                    <td>{{ $fmt($row->fitur_2) }}</td>
                                    <td>{{ $fmt($row->fitur_3) }}</td>
                                @else
                                    <td>{{ $row->kecamatan ?: '-' }}</td>
                                    <td class="main-cell">{{ $row->kelurahan ?: '-' }}</td>
                                    <td>{{ $fmt($row->fitur_1) }} cm</td>
                                    <td>{{ $fmt($row->fitur_2, 1) }} jam</td>
                                @endif
                                <td>{{ number_format((int) $row->jumlah_data_sumber, 0, ',', '.') }}</td>
                                <td><span class="cluster-pill {{ $clusterClass }}">{{ $clusterLabel }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isDibi ? 8 : 8 }}" class="wilayah-empty">
                                    Tidak ada unit analisis yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="wilayah-footer">
                <span>
                    Menampilkan {{ $data->firstItem() ?? 0 }}–{{ $data->lastItem() ?? 0 }}
                    dari {{ number_format($data->total(), 0, ',', '.') }} unit analisis
                </span>
                {{ $data->onEachSide(1)->links() }}
            </footer>
        </section>
    </div>
@endsection
