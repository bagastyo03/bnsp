@extends('layouts.app')

@section('title', 'Tambah Pendaftaran')
@section('subtitle', 'Daftarkan peserta baru ke jurusan kursus')

@section('content')
<div class="card" style="max-width: 640px;">
    <div class="card-header-custom">
        <h3><i class="bi bi-journal-plus" style="margin-right:8px;"></i>Form Pendaftaran Baru</h3>
    </div>
    <div class="card-body-custom">
        <form action="{{ route('pendaftaran.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Pilih Peserta</label>
                <select name="id_peserta" class="form-select" required>
                    <option value="">Pilih peserta...</option>
                    @foreach($pesertas as $p)
                        <option value="{{ $p->id_peserta }}" {{ old('id_peserta') == $p->id_peserta ? 'selected' : '' }}>{{ $p->nm_peserta }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Pilih Jurusan</label>
                <select name="kd_jurusan" class="form-select" required>
                    <option value="">Pilih jurusan...</option>
                    @foreach($jurusans as $j)
                        <option value="{{ $j->kd_jurusan }}" {{ old('kd_jurusan') == $j->kd_jurusan ? 'selected' : '' }}>{{ $j->nm_jurusan }} — Rp {{ number_format($j->biaya, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Daftar</label>
                <input type="date" name="tgl_daftar" class="form-control" value="{{ old('tgl_daftar', date('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Batal" {{ old('status') == 'Batal' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan</button>
                <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
