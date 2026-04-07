@extends('layouts.app')

@section('title', 'Tambah Peserta')
@section('subtitle', 'Masukkan data peserta baru ke dalam sistem')

@section('content')
<div class="card" style="max-width: 640px;">
    <div class="card-header-custom">
        <h3><i class="bi bi-person-plus" style="margin-right:8px;"></i>Form Tambah Peserta</h3>
    </div>
    <div class="card-body-custom">
        <form action="{{ route('peserta.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Peserta</label>
                <input type="text" name="nm_peserta" class="form-control" placeholder="Nama lengkap" value="{{ old('nm_peserta') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jekel" class="form-select" required>
                    <option value="">Pilih jenis kelamin...</option>
                    <option value="L" {{ old('jekel') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jekel') == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" placeholder="Alamat lengkap" required>{{ old('alamat') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Jurusan</label>
                <select name="kd_jurusan" class="form-select" required>
                    <option value="">Pilih jurusan...</option>
                    @foreach($jurusans as $j)
                        <option value="{{ $j->kd_jurusan }}" {{ old('kd_jurusan') == $j->kd_jurusan ? 'selected' : '' }}>{{ $j->nm_jurusan }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan</button>
                <a href="{{ route('peserta.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
