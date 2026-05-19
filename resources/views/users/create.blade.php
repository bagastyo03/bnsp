@extends('layouts.app')

@section('title', 'Buat Akun')
@section('subtitle', 'Buat akun untuk peserta kursus')

@section('content')
<div style="max-width:660px;">
    <div class="card">
        <div class="card-header-custom">
            <h3>
                <i class="bi bi-person-plus"></i>
                Form Pembuatan Akun
            </h3>
        </div>
        <div class="card-body-custom">
            @if($pesertas->isEmpty())
                <div class="alert alert-warning" style="background:#fffbeb; color:#d97706; border:1px solid #fde68a;">
                    <i class="bi bi-info-circle-fill"></i>
                    Semua peserta yang terdaftar sudah memiliki akun.
                </div>
                <a href="{{ route('users.index') }}" class="btn btn-secondary mt-4">Kembali</a>
            @else
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role" value="peserta">
                    
                    <div class="form-group">
                        <label class="form-label">Pilih Profil Peserta <span class="required">*</span></label>
                        <select name="id_peserta" id="id_peserta" class="form-select" required onchange="updateName()">
                            <option value="">— Pilih peserta —</option>
                            @foreach($pesertas as $p)
                                <option value="{{ $p->id_peserta }}" data-name="{{ $p->nm_peserta }}">{{ $p->nm_peserta }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size:0.75rem; margin-top:4px; display:block;">Pilih data peserta untuk dihubungkan ke akun ini.</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Nama pengguna" value="{{ old('name') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="Alamat email" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password <span class="required">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password <span class="required">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang password" required>
                    </div>

                    <div style="display:flex;gap:10px;padding-top:6px;">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Buat Akun</button>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>

<script>
    function updateName() {
        const select = document.getElementById('id_peserta');
        const nameInput = document.getElementById('name');
        if (select.selectedIndex > 0) {
            const selectedOption = select.options[select.selectedIndex];
            nameInput.value = selectedOption.getAttribute('data-name');
        } else {
            nameInput.value = '';
        }
    }
</script>
@endsection
