@extends('layouts.app')
@section('title', 'Edit Profil – SilsilahKu')

@section('body')
<div class="app-layout">
    @include('layouts.sidebar-client')

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">Edit Profil</div>
            <a href="{{ route('client.dashboard') }}" class="btn btn-outline btn-sm">
                <i class="fas fa-arrow-left"></i> Dashboard
            </a>
        </div>

        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            </div>
            @endif

            <div style="display:grid;grid-template-columns:280px 1fr;gap:22px;align-items:start;">
                {{-- Profile Card --}}
                <div class="card">
                    <div class="card-body" style="text-align:center;padding:28px 20px;">
                        @if($user->avatar)
                            <img src="{{ asset('storage/'.$user->avatar) }}" alt="Avatar"
                                style="width:80px;height:80px;border-radius:50%;object-fit:cover;margin:0 auto 14px;display:block;border:3px solid #e2e8f0;">
                        @else
                            <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#ec4899);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;color:#fff;margin:0 auto 14px;">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                        @endif
                        <div style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:#1e293b;margin-bottom:4px;">{{ $user->name }}</div>
                        <div style="font-size:0.8rem;color:#94a3b8;margin-bottom:10px;">{{ $user->email }}</div>
                        <span class="badge badge-blue">Member</span>
                        <div style="margin-top:16px;padding-top:16px;border-top:1px solid #f1f5f9;font-size:0.78rem;color:#94a3b8;">
                            Bergabung {{ $user->created_at->format('d M Y') }}
                        </div>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:20px;">
                    {{-- Edit Profile Form --}}
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Informasi Profil</div>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('client.profile.update') }}" enctype="multipart/form-data">
                                @csrf
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                                    <div class="form-group" style="grid-column:1/-1;margin-bottom:0;">
                                        <label class="form-label">Nama Lengkap <span style="color:#ef4444;">*</span></label>
                                        <input class="form-input" type="text" name="name" value="{{ old('name',$user->name) }}" required>
                                    </div>
                                    <div class="form-group" style="margin-bottom:0;">
                                        <label class="form-label">Email <span style="color:#ef4444;">*</span></label>
                                        <input class="form-input" type="email" name="email" value="{{ old('email',$user->email) }}" required>
                                    </div>
                                    <div class="form-group" style="margin-bottom:0;">
                                        <label class="form-label">No. Telepon</label>
                                        <input class="form-input" type="text" name="phone" value="{{ old('phone',$user->phone) }}" placeholder="+62...">
                                    </div>
                                    <div class="form-group" style="grid-column:1/-1;margin-bottom:0;">
                                        <label class="form-label">Bio / Tentang Saya</label>
                                        <textarea class="form-textarea" name="bio" rows="3" placeholder="Ceritakan sedikit tentang Anda...">{{ old('bio',$user->bio) }}</textarea>
                                    </div>
                                    <div class="form-group" style="grid-column:1/-1;margin-bottom:0;">
                                        <label class="form-label">Foto Profil</label>
                                        <input class="form-file" type="file" name="avatar" accept="image/*">
                                        <div class="form-hint">Format JPG/PNG, maks 2MB. Biarkan kosong jika tidak ingin ganti.</div>
                                    </div>
                                </div>
                                <div style="margin-top:18px;display:flex;justify-content:flex-end;">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Change Password Form --}}
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Ganti Password</div>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('client.profile.password') }}">
                                @csrf
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                                    <div class="form-group" style="grid-column:1/-1;margin-bottom:0;">
                                        <label class="form-label">Password Lama <span style="color:#ef4444;">*</span></label>
                                        <input class="form-input" type="password" name="current_password" required placeholder="Masukkan password saat ini">
                                        @error('current_password')<div class="form-error">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="form-group" style="margin-bottom:0;">
                                        <label class="form-label">Password Baru <span style="color:#ef4444;">*</span></label>
                                        <input class="form-input" type="password" name="password" required placeholder="Min. 6 karakter">
                                    </div>
                                    <div class="form-group" style="margin-bottom:0;">
                                        <label class="form-label">Konfirmasi Password <span style="color:#ef4444;">*</span></label>
                                        <input class="form-input" type="password" name="password_confirmation" required placeholder="Ulangi password baru">
                                    </div>
                                </div>
                                <div style="margin-top:18px;display:flex;justify-content:flex-end;">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-key"></i> Ganti Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
