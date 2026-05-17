<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar – SilsilahKu</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:flex;background:#f1f5f9;}
        .left-panel{flex:1;background:linear-gradient(160deg,#1e3a8a 0%,#1d4ed8 45%,#db2777 100%);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:48px;position:relative;overflow:hidden;}
        .left-panel::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.04) 1px,transparent 1px);background-size:44px 44px;}
        .right-panel{width:480px;flex-shrink:0;display:flex;align-items:center;justify-content:center;padding:44px 40px;background:#fff;overflow-y:auto;}
        .brand{display:flex;align-items:center;gap:11px;margin-bottom:32px;position:relative;z-index:1;}
        .brand img{width:48px;}
        .brand-name{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:#fff;}
        .brand-tag{font-size:0.78rem;color:rgba(255,255,255,0.55);letter-spacing:1px;text-transform:uppercase;}
        .steps-preview{position:relative;z-index:1;width:100%;max-width:320px;}
        .step-p{display:flex;align-items:flex-start;gap:12px;margin-bottom:18px;color:#fff;}
        .step-circle{width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,0.18);border:1.5px solid rgba(255,255,255,0.3);display:flex;align-items:center;justify-content:center;font-size:0.72rem;font-weight:700;flex-shrink:0;margin-top:1px;}
        .step-body .step-t{font-weight:600;font-size:0.88rem;}
        .step-body .step-d{font-size:0.76rem;color:rgba(255,255,255,0.6);margin-top:2px;line-height:1.5;}
        .form-label{display:block;font-size:0.82rem;font-weight:600;color:#374151;margin-bottom:5px;}
        .form-input{width:100%;padding:10px 14px;border:1.5px solid #d1d5db;border-radius:9px;font-size:0.875rem;font-family:'Plus Jakarta Sans',sans-serif;color:#1e293b;outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
        .form-input:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,0.12);}
        .input-icon{position:relative;}
        .input-icon i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:0.85rem;}
        .input-icon .form-input{padding-left:36px;}
        .btn-submit{width:100%;padding:12px;border-radius:10px;background:linear-gradient(135deg,#ec4899,#db2777);color:#fff;font-size:0.94rem;font-weight:700;cursor:pointer;border:none;font-family:'Plus Jakarta Sans',sans-serif;transition:all 0.2s;box-shadow:0 3px 12px rgba(236,72,153,0.28);}
        .btn-submit:hover{transform:translateY(-1px);box-shadow:0 5px 18px rgba(236,72,153,0.36);}
        .error-msg{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:10px 13px;border-radius:8px;font-size:0.82rem;margin-bottom:14px;}
        @media(max-width:768px){.left-panel{display:none;}.right-panel{width:100%;padding:36px 24px;}}
    </style>
</head>
<body>
<div class="left-panel">
    <div class="brand">
        <img src="{{ asset('images/logo.svg') }}" alt="SilsilahKu">
        <div>
            <div class="brand-name">SilsilahKu</div>
            <div class="brand-tag">Pohon Keluarga Digital</div>
        </div>
    </div>
    <div class="steps-preview">
        <div style="font-size:0.72rem;font-weight:700;color:rgba(255,255,255,0.45);text-transform:uppercase;letter-spacing:1px;margin-bottom:16px;">4 Langkah Mudah</div>
        <div class="step-p"><div class="step-circle">1</div><div class="step-body"><div class="step-t">Daftar Akun Gratis</div><div class="step-d">Isi nama, email, dan password. Selesai dalam 30 detik.</div></div></div>
        <div class="step-p"><div class="step-circle">2</div><div class="step-body"><div class="step-t">Buat Silsilah Baru</div><div class="step-d">Beri nama dan deskripsi untuk grup silsilah Anda.</div></div></div>
        <div class="step-p"><div class="step-circle">3</div><div class="step-body"><div class="step-t">Tambah Anggota & Relasi</div><div class="step-d">Masukkan profil dan hubungkan dengan garis relasi.</div></div></div>
        <div class="step-p"><div class="step-circle">4</div><div class="step-body"><div class="step-t">Export & Bagikan</div><div class="step-d">Unduh PDF atau pantau dari dashboard kapan saja.</div></div></div>
    </div>
</div>

<div class="right-panel">
    <div style="width:100%;max-width:360px;">
        <div style="margin-bottom:24px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:#1e293b;margin-bottom:5px;">Buat Akun Gratis</h2>
            <p style="font-size:0.84rem;color:#64748b;">Mulai dokumentasikan silsilah keluarga Anda.</p>
        </div>

        @if($errors->any())
        <div class="error-msg">
            <i class="fas fa-exclamation-circle" style="margin-right:6px;"></i>
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div style="margin-bottom:13px;">
                <label class="form-label">Nama Lengkap</label>
                <div class="input-icon">
                    <i class="fas fa-user"></i>
                    <input class="form-input" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama lengkap Anda">
                </div>
            </div>
            <div style="margin-bottom:13px;">
                <label class="form-label">Email</label>
                <div class="input-icon">
                    <i class="fas fa-envelope"></i>
                    <input class="form-input" type="email" name="email" value="{{ old('email') }}" required placeholder="email@contoh.com">
                </div>
            </div>
            <div style="margin-bottom:13px;">
                <label class="form-label">Password</label>
                <div class="input-icon">
                    <i class="fas fa-lock"></i>
                    <input class="form-input" type="password" name="password" required placeholder="Minimal 6 karakter">
                </div>
            </div>
            <div style="margin-bottom:20px;">
                <label class="form-label">Konfirmasi Password</label>
                <div class="input-icon">
                    <i class="fas fa-shield-alt"></i>
                    <input class="form-input" type="password" name="password_confirmation" required placeholder="Ulangi password">
                </div>
            </div>
            <button type="submit" class="btn-submit"><i class="fas fa-seedling" style="margin-right:7px;"></i> Daftar & Mulai Gratis</button>
        </form>

        <div style="text-align:center;margin-top:22px;font-size:0.84rem;color:#64748b;">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color:#2563eb;font-weight:600;text-decoration:none;">Masuk Sekarang</a>
        </div>
        <div style="text-align:center;margin-top:14px;">
            <a href="{{ route('landing') }}" style="font-size:0.78rem;color:#94a3b8;text-decoration:none;"><i class="fas fa-arrow-left" style="font-size:0.7rem;margin-right:4px;"></i> Kembali ke Beranda</a>
        </div>
    </div>
</div>
</body>
</html>
