@extends('layouts.app')
@section('title', 'Detail Pengguna – SilsilahKu Admin')
@section('body')
<div class="app-layout">
    @include('layouts.sidebar-admin')
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">Detail Pengguna</div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
        <div class="content-area">
            <div style="display:grid;grid-template-columns:280px 1fr;gap:20px;">
                <div class="card">
                    <div class="card-body" style="text-align:center;padding:28px 20px;">
                        <div style="width:68px;height:68px;border-radius:50%;background:linear-gradient(135deg,#dbeafe,#fce7f3);display:flex;align-items:center;justify-content:center;font-size:1.7rem;font-weight:700;color:#2563eb;margin:0 auto 12px;">{{ strtoupper(substr($user->name,0,1)) }}</div>
                        <div style="font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:700;color:#1e293b;margin-bottom:3px;">{{ $user->name }}</div>
                        <div style="font-size:0.8rem;color:#94a3b8;margin-bottom:12px;">{{ $user->email }}</div>
                        @if($user->is_active)<span class="badge badge-green" style="padding:4px 14px;">Aktif</span>@else<span class="badge badge-red" style="padding:4px 14px;">Nonaktif</span>@endif
                        <div style="margin-top:18px;padding-top:18px;border-top:1px solid #f1f5f9;display:grid;grid-template-columns:1fr 1fr;gap:8px;text-align:center;">
                            <div><div style="font-size:1.5rem;font-weight:700;color:#1e293b;">{{ $user->silsilahs->count() }}</div><div style="font-size:0.7rem;color:#94a3b8;">Silsilah</div></div>
                            <div><div style="font-size:1.5rem;font-weight:700;color:#1e293b;">{{ $user->silsilahs->sum('member_count') }}</div><div style="font-size:0.7rem;color:#94a3b8;">Anggota</div></div>
                        </div>
                        <div style="margin-top:14px;font-size:0.75rem;color:#94a3b8;">Bergabung {{ $user->created_at->format('d M Y') }}</div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><div class="card-title">Daftar Silsilah</div></div>
                    <div class="table-wrapper" style="border-radius:0;border:none;border-top:1px solid #f1f5f9;">
                        <table>
                            <thead><tr><th>Nama Silsilah</th><th>Deskripsi</th><th>Anggota</th><th>Dibuat</th></tr></thead>
                            <tbody>
                                @forelse($user->silsilahs as $s)
                                <tr>
                                    <td><strong>{{ $s->name }}</strong></td>
                                    <td style="color:#64748b;">{{ Str::limit($s->description,50)??'-' }}</td>
                                    <td><span class="badge badge-blue">{{ $s->member_count }}</span></td>
                                    <td style="font-size:0.78rem;color:#94a3b8;">{{ $s->created_at->format('d M Y') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" style="text-align:center;color:#94a3b8;padding:28px;">Belum ada silsilah.</td></tr>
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
