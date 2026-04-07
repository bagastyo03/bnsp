@extends('layouts.app')

@section('title', 'Data Peserta')
@section('subtitle', 'Kelola data peserta yang terdaftar')

@section('content')
<div class="card">
    <div class="card-header-custom">
        <h3><i class="bi bi-people" style="margin-right:8px;"></i>Daftar Peserta</h3>
        <a href="{{ route('peserta.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill"></i> Tambah Peserta
        </a>
    </div>
    <div class="card-body-custom" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Gender</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th>Jurusan</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesertas as $p)
                    <tr>
                        <td style="font-weight:600;color:var(--text-secondary);">#{{ $p->id_peserta }}</td>
                        <td style="font-weight:500;">{{ $p->nm_peserta }}</td>
                        <td>
                            @if($p->jekel == 'L')
                                <span class="badge badge-aktif"><span class="badge-dot"></span> Laki-laki</span>
                            @else
                                <span class="badge" style="background:rgba(236,72,153,0.1);color:#db2777;"><span class="badge-dot" style="background:#db2777;"></span> Perempuan</span>
                            @endif
                        </td>
                        <td>{{ $p->no_hp }}</td>
                        <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $p->alamat }}">{{ $p->alamat }}</td>
                        <td><span style="font-weight:500;">{{ $p->jurusan->nm_jurusan ?? '-' }}</span></td>
                        <td style="text-align:right;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="{{ route('peserta.edit', $p->id_peserta) }}" class="btn btn-warning btn-sm btn-icon" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('peserta.destroy', $p->id_peserta) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus peserta ini?');">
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
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="bi bi-person-x"></i>
                                <p>Belum ada data peserta. <a href="{{ route('peserta.create') }}">Tambah peserta baru</a></p>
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
