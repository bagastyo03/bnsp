@extends('layouts.app')

@section('title', 'Edit Peserta')
@section('subtitle', 'Ubah data peserta yang sudah terdaftar')

@section('content')
<div class="card" style="max-width: 640px;">
    <div class="card-header-custom">
        <h3><i class="bi bi-pencil" style="margin-right:8px;"></i>Edit Peserta — {{ $peserta->nm_peserta }}</h3>
    </div>
    <div class="card-body-custom">
        <form action="{{ route('peserta.update', $peserta->id_peserta) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Peserta</label>
                <input type="text" name="nm_peserta" value="{{ $peserta->nm_peserta }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jekel" class="form-select" required>
                    <option value="L" {{ $peserta->jekel == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ $peserta->jekel == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" value="{{ $peserta->no_hp }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" required>{{ $peserta->alamat }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Jurusan</label>
                <select name="kd_jurusan" class="form-select" required>
                    @foreach($jurusans as $j)
                        <option value="{{ $j->kd_jurusan }}" {{ $peserta->kd_jurusan == $j->kd_jurusan ? 'selected' : '' }}>{{ $j->nm_jurusan }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update</button>
                <a href="{{ route('peserta.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
