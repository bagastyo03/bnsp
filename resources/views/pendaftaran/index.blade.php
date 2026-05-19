@extends('layouts.app')

@section('title', 'Data Pendaftaran')
@section('subtitle', 'Kelola data pendaftaran peserta kursus')

@section('content')
<div class="card">
    <div class="card-header-custom">
        <h3>
            <i class="bi bi-journal-text"></i>
            Daftar Pendaftaran
        </h3>
        <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Pendaftaran
        </a>
    </div>
    <div class="card-body-custom" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width:60px;">No</th>
                        <th>Peserta</th>
                        <th>Jurusan</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $p)
                    <tr>
                        <td><span class="code-chip">#{{ $p->id_daftar }}</span></td>
                        <td class="fw-600">{{ $p->peserta->nm_peserta ?? '—' }}</td>
                        <td>{{ $p->jurusan->nm_jurusan ?? '—' }}</td>
                        <td class="text-muted">{{ \Carbon\Carbon::parse($p->tgl_daftar)->format('d M Y') }}</td>
                        <td>
                            @if($p->status == 'Aktif')
                                <span class="badge badge-aktif"><span class="badge-dot"></span>Aktif</span>
                            @elseif($p->status == 'Selesai')
                                <span class="badge badge-selesai"><span class="badge-dot"></span>Selesai</span>
                            @else
                                <span class="badge badge-batal"><span class="badge-dot"></span>Batal</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="{{ route('pendaftaran.edit', $p->id_daftar) }}" class="btn btn-warning btn-sm btn-icon" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('pendaftaran.destroy', $p->id_daftar) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pendaftaran ini?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-journal-x"></i>
                                <p>Belum ada data pendaftaran. <a href="{{ route('pendaftaran.create') }}">Buat pendaftaran baru</a></p>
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
