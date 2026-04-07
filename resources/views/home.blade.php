@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan data peserta, jurusan, dan pendaftaran kursus')

@section('content')
{{-- Stat Cards --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(99,102,241,0.1); color: var(--accent);">
            <i class="bi bi-people-fill"></i>
        </div>
        <div class="stat-value">{{ $pesertas->count() }}</div>
        <div class="stat-label">Total Peserta</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16,185,129,0.1); color: var(--success);">
            <i class="bi bi-book-fill"></i>
        </div>
        <div class="stat-value">{{ \App\Models\Jurusan::count() }}</div>
        <div class="stat-label">Jurusan Tersedia</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245,158,11,0.1); color: var(--warning);">
            <i class="bi bi-journal-check"></i>
        </div>
        <div class="stat-value">{{ \App\Models\Pendaftaran::count() }}</div>
        <div class="stat-label">Total Pendaftaran</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(59,130,246,0.1); color: var(--info);">
            <i class="bi bi-person-check-fill"></i>
        </div>
        <div class="stat-value">{{ \App\Models\Pendaftaran::where('status', 'Aktif')->count() }}</div>
        <div class="stat-label">Peserta Aktif</div>
    </div>
</div>

{{-- Data Table --}}
<div class="card">
    <div class="card-header-custom">
        <h3><i class="bi bi-people" style="margin-right:8px;"></i>Data Seluruh Peserta</h3>
        <form action="{{ route('home') }}" method="GET">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari nama peserta..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
    <div class="card-body-custom" style="padding: 0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Peserta</th>
                        <th>Gender</th>
                        <th>No HP</th>
                        <th>Jurusan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesertas as $p)
                    <tr>
                        <td style="font-weight:600; color: var(--text-secondary);">#{{ $p->id_peserta }}</td>
                        <td style="font-weight:500;">{{ $p->nm_peserta }}</td>
                        <td>
                            @if($p->jekel == 'L')
                                <span class="badge badge-aktif"><span class="badge-dot"></span> Laki-laki</span>
                            @else
                                <span class="badge" style="background:rgba(236,72,153,0.1);color:#db2777;"><span class="badge-dot" style="background:#db2777;"></span> Perempuan</span>
                            @endif
                        </td>
                        <td>{{ $p->no_hp }}</td>
                        <td><span style="font-weight:500;">{{ $p->jurusan->nm_jurusan ?? '-' }}</span></td>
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
