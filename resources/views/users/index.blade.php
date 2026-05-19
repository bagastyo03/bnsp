@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('subtitle', 'Kelola data akun pengguna (Admin & Peserta)')

@section('content')
<div class="card">
    <div class="card-header-custom">
        <h3>
            <i class="bi bi-shield-lock"></i>
            Daftar Akun Pengguna
        </h3>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill"></i> Buat Akun Peserta
        </a>
    </div>
    <div class="card-body-custom" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width:60px;">No</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status Profil</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $u)
                    <tr>
                        <td><span class="code-chip">{{ $i + 1 }}</span></td>
                        <td class="fw-600">{{ $u->name }}</td>
                        <td class="text-muted">{{ $u->email }}</td>
                        <td>
                            @if($u->role === 'admin')
                                <span class="badge" style="background:#dbeafe; color:#1d4ed8; padding:3px 10px;">Admin</span>
                            @else
                                <span class="badge" style="background:#d1fae5; color:#065f46; padding:3px 10px;">Peserta</span>
                            @endif
                        </td>
                        <td>
                            @if($u->role === 'admin')
                                <span class="text-muted" style="font-size:0.8rem;">—</span>
                            @elseif($u->peserta)
                                <span class="badge badge-selesai" style="font-size:0.75rem;"><i class="bi bi-check-circle"></i> Terhubung</span>
                            @else
                                <span class="badge badge-batal" style="font-size:0.75rem;"><i class="bi bi-exclamation-circle"></i> Belum Terhubung</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            @if($u->id !== auth()->id())
                            <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                            @else
                            <span class="text-muted" style="font-size:0.8rem;">(Anda)</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-people"></i>
                                <p>Belum ada data pengguna.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
