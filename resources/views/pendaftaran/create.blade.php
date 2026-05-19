@extends('layouts.app')

@section('title', 'Tambah Pendaftaran')
@section('subtitle', 'Daftarkan peserta baru ke jurusan kursus')

@section('content')
<div style="max-width:660px;">
    <div class="card">
        <div class="card-header-custom">
            <h3>
                <i class="bi bi-journal-plus"></i>
                Form Pendaftaran Baru
            </h3>
        </div>
        <div class="card-body-custom">
            <form action="{{ route('pendaftaran.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Pilih Peserta <span class="required">*</span></label>
                    <select name="id_peserta" class="form-select" required>
                        <option value="">— Pilih peserta —</option>
                        @foreach($pesertas as $p)
                            <option value="{{ $p->id_peserta }}" {{ old('id_peserta') == $p->id_peserta ? 'selected' : '' }}>{{ $p->nm_peserta }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Jurusan otomatis mengikuti pilihan saat peserta daftar -->
                <div class="form-group">
                    <label class="form-label">Tanggal Daftar <span class="required">*</span></label>
                    <input type="date" name="tgl_daftar" class="form-control" value="{{ old('tgl_daftar', date('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Status <span class="required">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="Aktif"   {{ old('status') == 'Aktif'   ? 'selected' : '' }}>Aktif</option>
                        <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Batal"   {{ old('status') == 'Batal'   ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>
                <div style="display:flex;gap:10px;padding-top:6px;">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Data</button>
                    <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
