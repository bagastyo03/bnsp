@extends('layouts.app')

@section('title', 'Edit Jurusan')
@section('subtitle', 'Ubah data jurusan yang sudah terdaftar')

@section('content')
<div style="max-width:660px;">
    <div class="card">
        <div class="card-header-custom">
            <h3>
                <i class="bi bi-pencil-square"></i>
                Edit Jurusan — {{ $jurusan->kd_jurusan }}
            </h3>
        </div>
        <div class="card-body-custom">
            <form action="{{ route('jurusan.update', $jurusan->kd_jurusan) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="form-label">Kode Jurusan</label>
                    <input type="text" value="{{ $jurusan->kd_jurusan }}" class="form-control" disabled style="background:var(--gray-100); color:var(--gray-500);">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Jurusan <span class="required">*</span></label>
                    <input type="text" name="nm_jurusan" value="{{ $jurusan->nm_jurusan }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Durasi <span class="required">*</span></label>
                    <input type="text" name="durasi" value="{{ $jurusan->durasi }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Biaya (Rp) <span class="required">*</span></label>
                    <input type="number" name="biaya" value="{{ $jurusan->biaya }}" class="form-control" required>
                </div>
                <div style="display:flex;gap:10px;padding-top:6px;">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
                    <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
