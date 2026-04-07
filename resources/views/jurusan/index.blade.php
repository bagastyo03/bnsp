@extends('layouts.app')

@section('title', 'Data Jurusan')
@section('subtitle', 'Kelola data jurusan kursus yang tersedia')

@section('content')
<div class="card">
    <div class="card-header-custom">
        <h3><i class="bi bi-book" style="margin-right:8px;"></i>Daftar Jurusan</h3>
        <a href="{{ route('jurusan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Jurusan
        </a>
    </div>
    <div class="card-body-custom" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Jurusan</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurusans as $j)
                    <tr>
                        <td><code style="background:var(--bg-page);padding:3px 8px;border-radius:4px;font-size:0.8rem;">{{ $j->kd_jurusan }}</code></td>
                        <td style="font-weight:500;">{{ $j->nm_jurusan }}</td>
                        <td>{{ $j->durasi }}</td>
                        <td style="font-weight:600;">Rp {{ number_format($j->biaya, 0, ',', '.') }}</td>
                        <td style="text-align:right;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="{{ route('jurusan.edit', $j->kd_jurusan) }}" class="btn btn-warning btn-sm btn-icon" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('jurusan.destroy', $j->kd_jurusan) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jurusan ini?');">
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
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="bi bi-journal-x"></i>
                                <p>Belum ada data jurusan.</p>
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
