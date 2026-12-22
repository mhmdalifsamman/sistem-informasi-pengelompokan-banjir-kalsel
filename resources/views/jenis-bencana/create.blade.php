@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Tambah Data Jenis Bencana</h4>
        <p class="text-muted mb-0">
            Tambahkan informasi kejadian banjir di Kota Banjarmasin.
        </p>
    </div>

    {{-- Form Tambah --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-1">Form Tambah Data</h5>
            <p class="text-muted small mb-0">
                Lengkapi informasi kejadian bencana berikut.
            </p>
        </div>

        <div class="card-body px-4 py-4">

            <form action="{{ route('jenis-bencana.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    {{-- Kecamatan --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Kecamatan <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="kecamatan"
                            class="form-control @error('kecamatan') is-invalid @enderror"
                            value="{{ old('kecamatan') }}"
                            placeholder="Masukkan nama kecamatan"
                            required
                        >
                        @error('kecamatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kelurahan --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Kelurahan <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="kelurahan"
                            class="form-control @error('kelurahan') is-invalid @enderror"
                            value="{{ old('kelurahan') }}"
                            placeholder="Masukkan nama kelurahan"
                            required
                        >
                        @error('kelurahan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jenis Bencana --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Jenis Bencana <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="jenis_banjir"
                            class="form-control @error('jenis_banjir') is-invalid @enderror"
                            value="{{ old('jenis_banjir') }}"
                            placeholder="Contoh: Banjir Genangan"
                            required
                        >
                        @error('jenis_banjir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tinggi Air --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Tinggi Air (cm)
                        </label>
                        <input
                            type="number"
                            name="tinggi_air"
                            min="0"
                            class="form-control @error('tinggi_air') is-invalid @enderror"
                            value="{{ old('tinggi_air') }}"
                            placeholder="Masukkan tinggi air"
                        >
                        @error('tinggi_air')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- KK Terdampak --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Jumlah KK Terdampak
                        </label>
                        <input
                            type="number"
                            name="kk_terdampak"
                            min="0"
                            class="form-control @error('kk_terdampak') is-invalid @enderror"
                            value="{{ old('kk_terdampak') }}"
                            placeholder="Masukkan jumlah KK"
                        >
                        @error('kk_terdampak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jiwa Terdampak --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Jumlah Jiwa Terdampak
                        </label>
                        <input
                            type="number"
                            name="jiwa_terdampak"
                            min="0"
                            class="form-control @error('jiwa_terdampak') is-invalid @enderror"
                            value="{{ old('jiwa_terdampak') }}"
                            placeholder="Masukkan jumlah jiwa"
                        >
                        @error('jiwa_terdampak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Alamat Lokasi Kejadian
                        </label>
                        <textarea
                            name="alamat"
                            rows="3"
                            class="form-control @error('alamat') is-invalid @enderror"
                            placeholder="Masukkan alamat atau lokasi kejadian"
                        >{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                {{-- Tombol --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('jenis-bencana.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i>
                        Simpan Data
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
