@extends('layouts.app')

@section('title', 'Tambah Jurusan')
@section('subtitle', 'Masukkan data jurusan baru ke dalam sistem')

@section('content')
<div class="card" style="max-width: 640px;">
    <div class="card-header-custom">
        <h3><i class="bi bi-plus-circle" style="margin-right:8px;"></i>Form Tambah Jurusan</h3>
    </div>
    <div class="card-body-custom">
        <form action="{{ route('jurusan.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Kode Jurusan</label>
                <input type="text" name="kd_jurusan" class="form-control" placeholder="Contoh: JRS-004" value="{{ old('kd_jurusan') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Jurusan</label>
                <input type="text" name="nm_jurusan" class="form-control" placeholder="Nama jurusan" value="{{ old('nm_jurusan') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Durasi</label>
                <input type="text" name="durasi" class="form-control" placeholder="Contoh: 3 Bulan" value="{{ old('durasi') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Biaya (Rp)</label>
                <input type="number" name="biaya" class="form-control" placeholder="Contoh: 1000000" value="{{ old('biaya') }}" required>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan</button>
                <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
