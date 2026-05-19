@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan data peserta, jurusan, dan pendaftaran kursus')

@section('content')
{{-- Stat Cards --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-value">{{ $pesertas->count() }}</div>
                <div class="stat-label">Total Peserta</div>
            </div>
            <div class="stat-icon" style="background:#dbeafe; color:#1d4ed8;">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-value">{{ \App\Models\Jurusan::count() }}</div>
                <div class="stat-label">Jurusan Tersedia</div>
            </div>
            <div class="stat-icon" style="background:#ecfdf5; color:#059669;">
                <i class="bi bi-book-fill"></i>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-value">{{ \App\Models\Pendaftaran::count() }}</div>
                <div class="stat-label">Total Pendaftaran</div>
            </div>
            <div class="stat-icon" style="background:#fffbeb; color:#d97706;">
                <i class="bi bi-journal-check"></i>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-value">{{ \App\Models\Pendaftaran::where('status', 'Aktif')->count() }}</div>
                <div class="stat-label">Peserta Aktif</div>
            </div>
            <div class="stat-icon" style="background:#f0f9ff; color:#0284c7;">
                <i class="bi bi-person-check-fill"></i>
            </div>
        </div>
    </div>
</div>

{{-- Data Table --}}
<div class="card">
    <div class="card-header-custom">
        <h3>
            <i class="bi bi-people"></i>
            Data Seluruh Peserta
        </h3>
        <form action="{{ route('home') }}" method="GET">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari nama peserta…" value="{{ request('search') }}">
            </div>
        </form>
    </div>
    <div class="card-body-custom" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width:60px;">ID</th>
                        <th>Nama Peserta</th>
                        <th>Gender</th>
                        <th>No HP</th>
                        <th>Jurusan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesertas as $p)
                    <tr>
                        <td><span class="code-chip">#{{ $p->id_peserta }}</span></td>
                        <td class="fw-600">{{ $p->nm_peserta }}</td>
                        <td>
                            @if($p->jekel == 'L')
                                <span class="badge badge-laki"><span class="badge-dot"></span>Laki-laki</span>
                            @else
                                <span class="badge badge-perempuan"><span class="badge-dot"></span>Perempuan</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $p->no_hp }}</td>
                        <td class="fw-600">{{ $p->jurusan->nm_jurusan ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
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
