@extends('layouts.app')

@section('title', 'Master ' . $config['title'])

@section('content')
@php
    $isKabupatenKota = mb_strtolower(trim($config['title'])) === 'kabupaten/kota';

    // Menghitung ringkasan dari data yang sedang dimuat oleh paginator.
    // Pada halaman Kabupaten/Kota saat ini seluruh 14 data berada dalam satu halaman.
    $loadedItems = $items->getCollection();
    $jumlahKabupaten = $loadedItems->filter(function ($item) {
        return collect((array) ($item->_display ?? []))->contains(
            fn ($value) => mb_strtolower(trim((string) $value)) === 'kabupaten'
        );
    })->count();
    $jumlahKota = $loadedItems->filter(function ($item) {
        return collect((array) ($item->_display ?? []))->contains(
            fn ($value) => mb_strtolower(trim((string) $value)) === 'kota'
        );
    })->count();
@endphp

<style>
    /* Master Data - readable enterprise theme */
    .master-page {
        width:100%; max-width:none; color:#243247;
        padding:1.25rem clamp(1rem,1.6vw,1.75rem) 2rem;
        font-size:14px;
    }
    .master-page__head {
        display:flex; justify-content:space-between; align-items:center;
        gap:22px; flex-wrap:wrap; margin-bottom:20px; padding:28px 30px;
        min-height:150px; border-radius:18px;
        background:linear-gradient(115deg,#17263A 0%,#203650 62%,#344B65 100%);
        box-shadow:0 12px 28px rgba(23,38,58,.16); position:relative; overflow:hidden;
    }
    .master-page__head::after {
        content:""; position:absolute; width:260px; height:260px; right:12%; top:-190px;
        border:1px solid rgba(255,255,255,.12); border-radius:50%;
        box-shadow:0 0 0 28px rgba(255,255,255,.035),0 0 0 58px rgba(255,255,255,.025);
        pointer-events:none;
    }
    .master-page__head-copy,.master-page__head-actions { position:relative; z-index:1; }
    .master-page__eyebrow {
        color:#FFC18F; font-size:12px; font-weight:800;
        letter-spacing:.10em; text-transform:uppercase; margin-bottom:9px;
    }
    .master-page__title {
        color:#FFFFFF !important; font-size:clamp(26px,2.2vw,34px);
        line-height:1.2; font-weight:850; letter-spacing:-.025em; margin:0;
    }
    .master-page__desc { color:#E2EAF2 !important; font-size:15px; line-height:1.55; margin:9px 0 0; }
    .master-page__head-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .master-page__count {
        display:inline-flex; align-items:center; gap:8px; padding:11px 15px;
        border-radius:10px; background:rgba(255,255,255,.13); border:1px solid rgba(255,255,255,.25);
        color:#FFFFFF !important; font-size:14px; font-weight:750;
    }
    .master-summary {
        display:grid; grid-template-columns:repeat(3,minmax(0,1fr));
        gap:16px; margin:0 0 20px;
    }
    .master-summary__card {
        position:relative; overflow:hidden; min-height:124px; padding:19px 21px;
        border:1px solid #D9D2C7; border-radius:15px;
        background:linear-gradient(145deg,#FFFEFC 0%,#F3EEE5 100%);
        box-shadow:0 5px 16px rgba(38,52,69,.055);
    }
    .master-summary__card:after {
        content:""; position:absolute; width:82px; height:82px; right:-23px; bottom:-34px;
        border-radius:50%; background:rgba(232,117,25,.09);
    }
    .master-summary__top { display:flex; justify-content:space-between; align-items:center; gap:10px; }
    .master-summary__label { color:#566276; font-size:12px; font-weight:800; letter-spacing:.055em; text-transform:uppercase; }
    .master-summary__icon {
        display:grid; place-items:center; width:38px; height:38px; border-radius:10px;
        background:#FCE8D8; color:#A94713; font-size:18px;
    }
    .master-summary__value { display:block; margin-top:8px; color:#17263A; font-size:32px; line-height:1; font-weight:850; }
    .master-summary__hint { display:block; margin-top:7px; color:#5D6878; font-size:13px; }
    .master-card {
        overflow:hidden; border:1px solid #D9D2C7; border-radius:16px;
        background:#FFFEFC; box-shadow:0 7px 22px rgba(38,52,69,.055);
    }
    .master-toolbar {
        display:flex; justify-content:space-between; align-items:center;
        gap:14px; flex-wrap:wrap; padding:17px 19px;
        background:#F3EFE7; border-bottom:1px solid #DDD5C9;
    }
    .master-toolbar form { display:flex; align-items:center; gap:9px; flex:1; min-width:min(100%,360px); max-width:720px; }
    .master-toolbar .form-control {
        min-height:44px; border:1px solid #CFC7BA; border-radius:10px;
        background:#FFFFFF; color:#243247; font-size:14px; box-shadow:none;
    }
    .master-toolbar .form-control::placeholder { color:#788292; opacity:1; }
    .master-toolbar .form-control:focus {
        border-color:#D77A36; box-shadow:0 0 0 3px rgba(232,117,25,.14);
    }
    .master-toolbar .small { color:#4F5B6D !important; font-size:13px; font-weight:600; }
    .master-toolbar .btn { min-height:42px; border-radius:9px; font-size:14px; font-weight:700; }
    .master-table-wrap { overflow-x:auto; }
    .master-table-wrap .table { min-width:650px; color:#263445; }
    .master-table-wrap .table thead th {
        padding:15px 17px; background:#E8E1D6; color:#39465A;
        border-bottom:1px solid #D4CABC; font-size:12px;
        font-weight:850; letter-spacing:.045em; text-transform:uppercase; white-space:nowrap;
    }
    .master-table-wrap .table tbody td {
        padding:15px 17px; background:#FFFEFC; border-color:#E6E0D7;
        color:#39465A; font-size:14px; line-height:1.45; vertical-align:middle;
    }
    .master-table-wrap .table tbody tr:nth-child(even) td { background:#F6F2EB; }
    .master-table-wrap .table tbody tr:hover td { background:#FCEFE3; }
    .master-table-wrap .table tbody td:nth-child(2) { color:#1F2E43; font-weight:750; }
    .master-actions { display:flex; justify-content:flex-end; align-items:center; gap:8px; }
    .master-actions form { margin:0; }
    .master-actions .btn {
        display:inline-grid; place-items:center; width:38px; height:38px; padding:0;
        border-radius:9px; background:#FFFFFF; font-size:15px;
    }
    .master-actions .btn-outline-warning { color:#8B5A08; border-color:#D4A63E; }
    .master-actions .btn-outline-warning:hover { color:#fff; background:#B87912; border-color:#B87912; }
    .master-actions .btn-outline-danger { color:#A83232; border-color:#D58C8C; }
    .master-actions .btn-outline-danger:hover { color:#fff; background:#A83232; border-color:#A83232; }
    .master-empty { padding:52px 15px !important; text-align:center; color:#5E6979 !important; font-size:14px; }
    .master-pagination {
        display:flex; justify-content:space-between; align-items:center;
        gap:12px; flex-wrap:wrap; padding:15px 19px;
        background:#F3EFE7; border-top:1px solid #DDD5C9;
    }
    .master-pagination .small { color:#4F5B6D !important; font-size:13px; font-weight:600; }
    .master-pagination .pagination { margin:0; gap:5px; }
    .master-pagination .page-link {
        min-width:36px; text-align:center; border:1px solid #D3CABC; border-radius:8px !important;
        background:#FFFFFF; color:#39465A; font-size:13px;
    }
    .master-pagination .page-item.active .page-link {
        background:#17263A; border-color:#17263A; color:#fff;
    }
    .master-page .btn-primary {
        background:#E87519; border-color:#E87519; color:#fff;
        border-radius:10px; font-size:14px; font-weight:800;
        box-shadow:0 4px 10px rgba(232,117,25,.17);
    }
    .master-page .btn-primary:hover { background:#C85D16; border-color:#C85D16; }
    .master-page .alert { font-size:14px; font-weight:600; }
    /* Sidebar: perjelas teks dan cegah nama menu terpotong */
    .app-sidebar.sb .sb-section { color:#D8E3F0 !important; font-size:11px !important; font-weight:800 !important; letter-spacing:.09em !important; }
    .app-sidebar.sb .sb-link { color:#F2F5F9 !important; font-size:13px !important; font-weight:650 !important; line-height:1.35 !important; min-height:42px; white-space:normal; }
    .app-sidebar.sb .sb-link .sb-ico { color:#FFFFFF !important; flex:0 0 34px; width:34px; height:34px; }
    .app-sidebar.sb .sb-link.is-active { color:#FFFFFF !important; background:linear-gradient(110deg,#B95718,#D96B25) !important; }
    .app-sidebar.sb .sb-link.is-active::after { background:#FFFFFF !important; flex:0 0 6px; }
    @media(max-width:767px) {
        .master-page { padding:1rem .75rem 1.5rem; }
        .master-page__head { padding:22px; min-height:0; align-items:flex-start; }
        .master-page__head-actions { width:100%; }
        .master-summary { grid-template-columns:1fr; gap:10px; }
        .master-summary__card { min-height:105px; }
        .master-toolbar form { max-width:none; }
        .master-toolbar form .position-relative { min-width:0; }
        .master-pagination { align-items:flex-start; flex-direction:column; }
    }
</style>

<div class="container-fluid py-3 master-page">
    <div class="master-page__head">
        <div class="master-page__head-copy">
            <div class="master-page__eyebrow">Master Data · Referensi Wilayah</div>
            <h1 class="master-page__title">Master {{ $config['title'] }}</h1>
            <p class="master-page__desc">Kelola data referensi sistem informasi kebencanaan Kalimantan Selatan.</p>
        </div>
        <div class="master-page__head-actions">
            <span class="master-page__count"><i class="bi bi-database"></i> {{ number_format($items->total(), 0, ',', '.') }} data</span>
            @if(auth()->user()?->role === 'admin')
                <a href="{{ route('master-data.create', $type) }}" class="btn btn-primary px-3 py-2">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Data
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm"><i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}</div>
    @endif

    @if($isKabupatenKota)
        <section class="master-summary" aria-label="Ringkasan data kabupaten dan kota">
            <article class="master-summary__card">
                <div class="master-summary__top">
                    <span class="master-summary__label">Total Wilayah</span>
                    <span class="master-summary__icon"><i class="bi bi-map"></i></span>
                </div>
                <strong class="master-summary__value">{{ number_format($items->total(), 0, ',', '.') }}</strong>
                <span class="master-summary__hint">Jumlah seluruh data kabupaten/kota</span>
            </article>
            <article class="master-summary__card">
                <div class="master-summary__top">
                    <span class="master-summary__label">Kabupaten</span>
                    <span class="master-summary__icon"><i class="bi bi-geo-alt"></i></span>
                </div>
                <strong class="master-summary__value">{{ number_format($jumlahKabupaten, 0, ',', '.') }}</strong>
                <span class="master-summary__hint">Data kabupaten pada halaman ini</span>
            </article>
            <article class="master-summary__card">
                <div class="master-summary__top">
                    <span class="master-summary__label">Kota</span>
                    <span class="master-summary__icon"><i class="bi bi-buildings"></i></span>
                </div>
                <strong class="master-summary__value">{{ number_format($jumlahKota, 0, ',', '.') }}</strong>
                <span class="master-summary__hint">Data kota pada halaman ini</span>
            </article>
        </section>
    @endif

    <section class="master-card">
        <div class="master-toolbar">
            <form method="GET" action="{{ route('master-data.index', $type) }}" role="search">
                <div class="position-relative flex-grow-1">
                    <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
                    <input type="search" name="q" value="{{ $search }}" class="form-control ps-5" placeholder="Cari {{ strtolower($config['title']) }}..." aria-label="Cari data">
                </div>
                <button class="btn btn-outline-primary px-3" type="submit">Cari</button>
                @if($search)
                    <a href="{{ route('master-data.index', $type) }}" class="btn btn-outline-secondary px-3">Reset</a>
                @endif
            </form>
            <span class="small"><i class="bi bi-info-circle me-1"></i> Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} data</span>
        </div>

        <div class="table-responsive master-table-wrap">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:76px">No.</th>
                        @foreach($config['fields'] as $field => $definition)
                            <th>{{ $definition['label'] }}</th>
                        @endforeach
                        @if(auth()->user()?->role === 'admin')
                            <th class="text-end" style="width:124px">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td class="text-muted fw-semibold">{{ $items->firstItem() + $loop->index }}</td>
                            @foreach($config['fields'] as $field => $definition)
                                <td>{{ $item->_display[$field] ?? '-' }}</td>
                            @endforeach
                            @if(auth()->user()?->role === 'admin')
                                <td>
                                    <div class="master-actions">
                                        <a href="{{ route('master-data.edit', [$type, $item->{$config['key']}]) }}" class="btn btn-outline-warning" title="Edit data" aria-label="Edit data">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('master-data.destroy', [$type, $item->{$config['key']}]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus data" aria-label="Hapus data">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($config['fields']) + (auth()->user()?->role === 'admin' ? 2 : 1) }}" class="master-empty">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                <strong>Data belum tersedia</strong>
                                <div class="small mt-1">Belum ada data yang cocok dengan pencarian.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages() || $items->total() > 0)
            <div class="master-pagination">
                <span class="small">Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</span>
                {{ $items->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
