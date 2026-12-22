@extends('layouts.app')
@section('title', 'Tambah Kelurahan')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 560px">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Tambah Kelurahan</h5>
        <form action="{{ route('kelurahan.store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label">Kecamatan</label>
                <select name="kecamatan_id" class="form-select @error('kecamatan_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach ($kecamatan as $kec)
                        <option value="{{ $kec->id }}" @selected(old('kecamatan_id') == $kec->id)>{{ $kec->nama }}</option>
                    @endforeach
                </select>
                @error('kecamatan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Kelurahan</label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                       class="form-control @error('nama') is-invalid @enderror" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <a href="{{ route('kelurahan.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection