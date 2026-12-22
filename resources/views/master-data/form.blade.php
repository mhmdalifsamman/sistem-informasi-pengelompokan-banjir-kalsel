@extends('layouts.app')

@section('title', ($item ? 'Edit ' : 'Tambah ') . $config['title'])

@section('content')
<style>
    .master-page {
        width:100%; max-width:none; padding:1.25rem clamp(1rem,1.6vw,1.75rem) 2rem;
        color:#243247; font-size:14px;
    }
    .master-page__head {
        display:flex; justify-content:space-between; align-items:center; gap:22px;
        flex-wrap:wrap; margin-bottom:22px; padding:27px 30px; min-height:145px;
        border-radius:18px; background:linear-gradient(115deg,#17263A 0%,#203650 62%,#344B65 100%);
        box-shadow:0 12px 28px rgba(23,38,58,.16);
    }
    .master-page__eyebrow { color:#FFC18F; font-size:12px; font-weight:800; letter-spacing:.10em; text-transform:uppercase; margin-bottom:9px; }
    .master-page__title { color:#fff !important; font-size:clamp(26px,2.2vw,34px); line-height:1.2; font-weight:850; margin:0; }
    .master-page__desc { color:#E2EAF2 !important; font-size:15px; line-height:1.55; margin:9px 0 0; }
    .master-page__head .btn { font-size:14px; font-weight:700; border-radius:10px; padding:11px 16px !important; }
    .master-form-card { max-width:980px; border:1px solid #D9D2C7; border-radius:16px; overflow:hidden; background:#FFFEFC; box-shadow:0 8px 24px rgba(38,52,69,.07); }
    .master-form-card .card-header { padding:20px 24px !important; background:#F1ECE3; border-bottom:1px solid #DED6CA; color:#243247; }
    .master-form-card .card-header .fw-bold { color:#1F2E43; font-size:17px; font-weight:800 !important; }
    .master-form-card .card-header .small { color:#596678 !important; font-size:13px; }
    .master-form-card .card-body { padding:25px 26px; }
    .master-form-card .form-label { display:block; margin-bottom:8px; color:#29384D; font-size:14px; font-weight:750; }
    .master-form-card .form-control, .master-form-card .form-select {
        min-height:46px; padding:10px 13px; border:1px solid #CFC7BA; border-radius:10px;
        background:#fff; color:#243247; font-size:14px; box-shadow:none;
    }
    .master-form-card textarea.form-control { min-height:110px; }
    .master-form-card .form-control::placeholder { color:#788292; opacity:1; }
    .master-form-card .form-control:focus, .master-form-card .form-select:focus {
        border-color:#D77A36; box-shadow:0 0 0 3px rgba(232,117,25,.14);
    }
    .master-form-card .invalid-feedback { font-size:13px; font-weight:600; }
    .master-form-actions { display:flex; flex-wrap:wrap; gap:10px; padding-top:10px; margin-top:8px; border-top:1px solid #E8E1D7; }
    .master-form-actions .btn { min-height:43px; padding:10px 20px !important; border-radius:10px; font-size:14px; font-weight:800; }
    .master-page .btn-primary { background:#E87519; border-color:#E87519; color:#fff; }
    .master-page .btn-primary:hover { background:#C85D16; border-color:#C85D16; }
    .master-page .alert { font-size:14px; font-weight:600; }
    .app-sidebar.sb .sb-section { color:#D8E3F0 !important; font-size:11px !important; font-weight:800 !important; letter-spacing:.09em !important; }
    .app-sidebar.sb .sb-link { color:#F2F5F9 !important; font-size:13px !important; font-weight:650 !important; line-height:1.35 !important; min-height:42px; white-space:normal; }
    .app-sidebar.sb .sb-link .sb-ico { color:#FFFFFF !important; flex:0 0 34px; width:34px; height:34px; }
    .app-sidebar.sb .sb-link.is-active { color:#FFFFFF !important; background:linear-gradient(110deg,#B95718,#D96B25) !important; }
    .app-sidebar.sb .sb-link.is-active::after { background:#FFFFFF !important; flex:0 0 6px; }
    @media(max-width:767px) {
        .master-page { padding:1rem .75rem 1.5rem; }
        .master-page__head { padding:22px; align-items:flex-start; }
        .master-form-card .card-body { padding:19px; }
    }
</style>

<div class="container-fluid py-3 master-page">
    <div class="master-page__head">
        <div>
            <div class="master-page__eyebrow">Master Data · Formulir</div>
            <h1 class="master-page__title">{{ $item ? 'Edit' : 'Tambah' }} {{ $config['title'] }}</h1>
            <p class="master-page__desc">Isi informasi referensi dengan benar sebelum menyimpan perubahan.</p>
        </div>
        <a href="{{ route('master-data.index', $type) }}" class="btn btn-light">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm">{{ session('error') }}</div>
    @endif

    <div class="card master-form-card">
        <div class="card-header">
            <div class="fw-bold"><i class="bi bi-card-list me-2" style="color:#C85D16"></i>Informasi {{ $config['title'] }}</div>
            <div class="small mt-1">Kolom bertanda wajib harus diisi.</div>
        </div>
        <div class="card-body">
            <form method="POST"
                action="{{ $item ? route('master-data.update', [$type, $item->{$config['key']}]) : route('master-data.store', $type) }}">
                @csrf
                @if ($item)
                    @method('PUT')
                @endif

                @foreach ($config['fields'] as $field => $definition)
                    <div class="mb-4">
                        <label for="{{ $field }}" class="form-label">{{ $definition['label'] }}</label>
                        @php($value = old($field, $item->{$field} ?? ''))
                        @if ($definition['type'] === 'relation' || $definition['type'] === 'select')
                            <select name="{{ $field }}" id="{{ $field }}"
                                class="form-select @error($field) is-invalid @enderror" required>
                                <option value="">-- Pilih {{ $definition['label'] }} --</option>
                                @foreach ($options[$field] as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                                @endforeach
                            </select>
                        @elseif($definition['type'] === 'textarea')
                            <textarea name="{{ $field }}" id="{{ $field }}" rows="4"
                                class="form-control @error($field) is-invalid @enderror">{{ $value }}</textarea>
                        @else
                            <input type="{{ $definition['type'] }}" name="{{ $field }}"
                                id="{{ $field }}" value="{{ $value }}"
                                class="form-control @error($field) is-invalid @enderror"
                                @if (!str_starts_with($definition['rules'], 'nullable')) required @endif>
                        @endif
                        @error($field)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach

                <div class="master-form-actions">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i> Simpan</button>
                    <a href="{{ route('master-data.index', $type) }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
