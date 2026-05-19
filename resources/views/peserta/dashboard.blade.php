@extends('layouts.app')

@section('title', 'Dashboard Saya')
@section('subtitle', 'Informasi pendaftaran dan status kursus Anda')

@section('content')

{{-- Profil Peserta --}}
@if($peserta)
<div class="card" style="margin-bottom: 22px;">
    <div class="card-body-custom">
        <div style="display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
            <div style="width:56px;height:56px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:#1d4ed8;flex-shrink:0;">
                <i class="bi bi-person-circle"></i>
            </div>
            <div style="flex:1;">
                <div style="font-size:1.15rem;font-weight:700;color:#0f172a;letter-spacing:-0.01em;">{{ $peserta->nm_peserta }}</div>
                <div style="font-size:0.82rem;color:#64748b;margin-top:2px;display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                    <span><i class="bi bi-book" style="margin-right:4px;"></i>{{ $peserta->jurusan->nm_jurusan ?? '—' }}</span>
                    <span><i class="bi bi-telephone" style="margin-right:4px;"></i>{{ $peserta->no_hp }}</span>
                    <span><i class="bi bi-gender-ambiguous" style="margin-right:4px;"></i>{{ $peserta->jekel == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
            </div>
            <div>
                @php $aktif = $pendaftarans->where('status','Aktif')->count(); @endphp
                @if($aktif > 0)
                    <span class="badge badge-aktif" style="font-size:0.78rem;padding:5px 14px;">
                        <span class="badge-dot"></span> Kursus Aktif
                    </span>
                @else
                    <span class="badge badge-batal" style="font-size:0.78rem;padding:5px 14px;">
                        <span class="badge-dot"></span> Tidak Aktif
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

{{-- Stat mini --}}
<div class="stat-grid" style="margin-bottom:22px;">
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-value">{{ $pendaftarans->count() }}</div>
                <div class="stat-label">Total Pendaftaran</div>
            </div>
            <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;">
                <i class="bi bi-journal-check"></i>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-value">{{ $pendaftarans->where('status','Aktif')->count() }}</div>
                <div class="stat-label">Kursus Aktif</div>
            </div>
            <div class="stat-icon" style="background:#ecfdf5;color:#059669;">
                <i class="bi bi-play-circle-fill"></i>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-value">{{ $pendaftarans->where('status','Selesai')->count() }}</div>
                <div class="stat-label">Kursus Selesai</div>
            </div>
            <div class="stat-icon" style="background:#fffbeb;color:#d97706;">
                <i class="bi bi-patch-check-fill"></i>
            </div>
        </div>
    </div>
</div>

{{-- Riwayat Pendaftaran --}}
<div class="card">
    <div class="card-header-custom">
        <h3>
            <i class="bi bi-journal-text"></i>
            Riwayat Pendaftaran Saya
        </h3>
    </div>
    <div class="card-body-custom" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width:60px;">No</th>
                        <th>Jurusan</th>
                        <th>Tanggal Daftar</th>
                        <th>Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $i => $p)
                    <tr>
                        <td><span class="code-chip">{{ $i + 1 }}</span></td>
                        <td class="fw-600">{{ $p->jurusan->nm_jurusan ?? '—' }}</td>
                        <td class="text-muted">{{ \Carbon\Carbon::parse($p->tgl_daftar)->format('d M Y') }}</td>
                        <td class="fw-600" style="color:#059669;">
                            Rp {{ number_format($p->jurusan->biaya ?? 0, 0, ',', '.') }}
                        </td>
                        <td>
                            @if($p->status == 'Aktif')
                                <span class="badge badge-aktif"><span class="badge-dot"></span>Aktif</span>
                            @elseif($p->status == 'Selesai')
                                <span class="badge badge-selesai"><span class="badge-dot"></span>Selesai</span>
                            @else
                                <span class="badge badge-batal"><span class="badge-dot"></span>Batal</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="bi bi-journal-x"></i>
                                <p>Belum ada data pendaftaran kursus.</p>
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
