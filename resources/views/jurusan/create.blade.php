@extends('layouts.app')

@section('title', 'Tambah Jurusan')
@section('subtitle', 'Masukkan data jurusan baru ke dalam sistem')

@section('content')
<div style="max-width:660px;">
    <div class="card">
        <div class="card-header-custom">
            <h3>
                <i class="bi bi-plus-circle"></i>
                Form Tambah Jurusan
            </h3>
        </div>
        <div class="card-body-custom">
            <form action="{{ route('jurusan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Kode Jurusan <span class="required">*</span></label>
                    <input type="text" name="kd_jurusan" class="form-control" placeholder="Contoh: JRS-004" value="{{ old('kd_jurusan') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Jurusan <span class="required">*</span></label>
                    <input type="text" name="nm_jurusan" class="form-control" placeholder="Nama jurusan kursus" value="{{ old('nm_jurusan') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Durasi <span class="required">*</span></label>
                    <input type="text" name="durasi" class="form-control" placeholder="Contoh: 3 Bulan" value="{{ old('durasi') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Biaya (Rp) <span class="required">*</span></label>
                    <input type="number" name="biaya" class="form-control" placeholder="Contoh: 1000000" value="{{ old('biaya') }}" required>
                </div>
                <div style="display:flex;gap:10px;padding-top:6px;">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Data</button>
                    <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
