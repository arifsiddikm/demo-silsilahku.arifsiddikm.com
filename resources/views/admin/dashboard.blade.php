@extends('layouts.app')
@section('title', 'Admin Dashboard – SilsilahKu')

@section('body')
<div class="app-layout">
    @include('layouts.sidebar-admin')

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">Dashboard Admin</div>
            <div style="font-size:0.8rem;color:#64748b;"><i class="fas fa-calendar" style="margin-right:4px;"></i>{{ now()->format('d M Y') }}</div>
        </div>

        <div class="content-area">
            {{-- Banner --}}
            <div style="background:linear-gradient(135deg,#1e3a8a,#2563eb,#db2777);border-radius:18px;padding:24px 28px;margin-bottom:24px;color:#fff;position:relative;overflow:hidden;">
                <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.04) 1px,transparent 1px);background-size:40px 40px;pointer-events:none;"></div>
                <div style="position:relative;z-index:1;">
                    <div style="font-size:0.72rem;color:rgba(255,255,255,0.55);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Admin Panel</div>
                    <h2 style="font-family:'Playfair Display',serif;font-size:1.45rem;font-weight:700;margin-bottom:4px;">Selamat datang, {{ auth()->user()->name }}</h2>
                    <p style="font-size:0.86rem;color:rgba(255,255,255,0.72);">Monitor dan kelola platform SilsilahKu dari sini.</p>
                </div>
            </div>

            {{-- Stats --}}
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
                <div class="stat-card">
                    <div class="stat-icon" style="background:linear-gradient(135deg,#dbeafe,#eff6ff);"><i class="fas fa-users" style="color:#2563eb;"></i></div>
                    <div><div class="stat-label">Total Pengguna</div><div class="stat-value">{{ number_format($stats['total_users']) }}</div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:linear-gradient(135deg,#fce7f3,#fdf2f8);"><i class="fas fa-sitemap" style="color:#ec4899;"></i></div>
                    <div><div class="stat-label">Total Silsilah</div><div class="stat-value">{{ number_format($stats['total_silsilahs']) }}</div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:linear-gradient(135deg,#dcfce7,#f0fdf4);"><i class="fas fa-heart" style="color:#16a34a;"></i></div>
                    <div><div class="stat-label">Total Anggota</div><div class="stat-value">{{ number_format($stats['total_members']) }}</div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:linear-gradient(135deg,#fef9c3,#fefce8);"><i class="fas fa-user-check" style="color:#ca8a04;"></i></div>
                    <div><div class="stat-label">User Aktif</div><div class="stat-value">{{ number_format($stats['active_users']) }}</div></div>
                </div>
            </div>

            {{-- Tables --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Pengguna Terbaru</div>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
                    </div>
                    <div class="table-wrapper" style="border-radius:0;border:none;border-top:1px solid #f1f5f9;">
                        <table>
                            <thead><tr><th>Pengguna</th><th>Silsilah</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($recent_users as $u)
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:8px;">
                                            <div style="width:30px;height:30px;border-radius:8px;background:linear-gradient(135deg,#dbeafe,#fce7f3);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.72rem;color:#2563eb;flex-shrink:0;">{{ strtoupper(substr($u->name,0,1)) }}</div>
                                            <div><div style="font-weight:600;font-size:0.82rem;color:#1e293b;">{{ $u->name }}</div><div style="font-size:0.7rem;color:#94a3b8;">{{ $u->email }}</div></div>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-blue">{{ $u->silsilahs_count }}</span></td>
                                    <td>@if($u->is_active)<span class="badge badge-green">Aktif</span>@else<span class="badge badge-red">Nonaktif</span>@endif</td>
                                </tr>
                                @empty
                                <tr><td colspan="3" style="text-align:center;color:#94a3b8;">Belum ada pengguna.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Silsilah Terbaru</div>
                    </div>
                    <div class="table-wrapper" style="border-radius:0;border:none;border-top:1px solid #f1f5f9;">
                        <table>
                            <thead><tr><th>Nama Silsilah</th><th>Pemilik</th><th>Anggota</th></tr></thead>
                            <tbody>
                                @forelse($recent_silsilahs as $s)
                                <tr>
                                    <td><div style="font-weight:600;font-size:0.82rem;color:#1e293b;">{{ $s->name }}</div><div style="font-size:0.7rem;color:#94a3b8;">{{ $s->created_at->diffForHumans() }}</div></td>
                                    <td style="font-size:0.82rem;">{{ $s->user?->name }}</td>
                                    <td><span class="badge badge-pink">{{ $s->member_count }}</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="3" style="text-align:center;color:#94a3b8;">Belum ada silsilah.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
