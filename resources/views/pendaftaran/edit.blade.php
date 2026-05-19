@extends('layouts.app')

@section('title', 'Edit Pendaftaran')
@section('subtitle', 'Ubah data pendaftaran atau status peserta')

@section('content')
<div style="max-width:660px;">
    <div class="card">
        <div class="card-header-custom">
            <h3>
                <i class="bi bi-pencil-square"></i>
                Edit Pendaftaran <span class="code-chip" style="font-size:0.78rem;">#{{ $pendaftaran->id_daftar }}</span>
            </h3>
        </div>
        <div class="card-body-custom">
            <form action="{{ route('pendaftaran.update', $pendaftaran->id_daftar) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="form-label">Pilih Peserta <span class="required">*</span></label>
                    <select name="id_peserta" class="form-select" required>
                        @foreach($pesertas as $p)
                            <option value="{{ $p->id_peserta }}" {{ $pendaftaran->id_peserta == $p->id_peserta ? 'selected' : '' }}>{{ $p->nm_peserta }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Jurusan otomatis mengikuti pilihan peserta -->
                <div class="form-group">
                    <label class="form-label">Tanggal Daftar <span class="required">*</span></label>
                    <input type="date" name="tgl_daftar" class="form-control" value="{{ $pendaftaran->tgl_daftar }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Status <span class="required">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="Aktif"   {{ $pendaftaran->status == 'Aktif'   ? 'selected' : '' }}>Aktif</option>
                        <option value="Selesai" {{ $pendaftaran->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Batal"   {{ $pendaftaran->status == 'Batal'   ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>
                <div style="display:flex;gap:10px;padding-top:6px;">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
                    <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
