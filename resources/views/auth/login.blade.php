<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk – SilsilahKu</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:flex;background:#f1f5f9;}
        .left-panel{flex:1;background:linear-gradient(160deg,#1e3a8a 0%,#1d4ed8 45%,#db2777 100%);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:48px;position:relative;overflow:hidden;}
        .left-panel::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.04) 1px,transparent 1px);background-size:44px 44px;}
        .right-panel{width:460px;flex-shrink:0;display:flex;align-items:center;justify-content:center;padding:48px 40px;background:#fff;}
        .brand{display:flex;align-items:center;gap:11px;margin-bottom:36px;position:relative;z-index:1;}
        .brand img{width:48px;}
        .brand-name{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:#fff;}
        .brand-tag{font-size:0.78rem;color:rgba(255,255,255,0.55);letter-spacing:1px;text-transform:uppercase;}
        .feature-list{position:relative;z-index:1;}
        .feature-item{display:flex;align-items:flex-start;gap:12px;margin-bottom:20px;color:#fff;}
        .feature-icon{width:34px;height:34px;border-radius:9px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;font-size:0.9rem;flex-shrink:0;margin-top:1px;}
        .feature-title{font-weight:600;font-size:0.9rem;}
        .feature-desc{font-size:0.77rem;color:rgba(255,255,255,0.63);margin-top:2px;line-height:1.5;}
        .form-label{display:block;font-size:0.82rem;font-weight:600;color:#374151;margin-bottom:5px;}
        .form-input{width:100%;padding:10px 14px;border:1.5px solid #d1d5db;border-radius:9px;font-size:0.875rem;font-family:'Plus Jakarta Sans',sans-serif;color:#1e293b;outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
        .form-input:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,0.12);}
        .input-icon{position:relative;}
        .input-icon i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:0.85rem;}
        .input-icon .form-input{padding-left:36px;}
        .btn-submit{width:100%;padding:12px;border-radius:10px;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;font-size:0.94rem;font-weight:700;cursor:pointer;border:none;font-family:'Plus Jakarta Sans',sans-serif;transition:all 0.2s;box-shadow:0 3px 12px rgba(37,99,235,0.28);}
        .btn-submit:hover{background:linear-gradient(135deg,#1d4ed8,#1e40af);transform:translateY(-1px);box-shadow:0 5px 18px rgba(37,99,235,0.36);}
        .divider{display:flex;align-items:center;gap:12px;margin:18px 0;color:#94a3b8;font-size:0.8rem;}
        .divider::before,.divider::after{content:'';flex:1;height:1px;background:#e2e8f0;}
        .autofill-row{display:grid;grid-template-columns:1fr 1fr;gap:9px;margin-bottom:18px;}
        .autofill-btn{padding:8px 0;border-radius:8px;border:1.5px solid;font-size:0.78rem;font-weight:600;cursor:pointer;font-family:'Plus Jakarta Sans',sans-serif;transition:all 0.2s;display:flex;align-items:center;justify-content:center;gap:6px;}
        .autofill-admin{background:#fdf2f8;border-color:#f9a8d4;color:#be185d;}
        .autofill-admin:hover{background:#fce7f3;}
        .autofill-user{background:#eff6ff;border-color:#93c5fd;color:#1d4ed8;}
        .autofill-user:hover{background:#dbeafe;}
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
    <div class="feature-list">
        <div class="feature-item">
            <div class="feature-icon"><i class="fas fa-project-diagram"></i></div>
            <div><div class="feature-title">Diagram Pohon Interaktif</div><div class="feature-desc">Visualisasikan silsilah keluarga dengan drag-drop yang intuitif.</div></div>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="fas fa-camera"></i></div>
            <div><div class="feature-title">Foto untuk Setiap Anggota</div><div class="feature-desc">Unggah foto agar kenangan semakin hidup dan personal.</div></div>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="fas fa-file-pdf"></i></div>
            <div><div class="feature-title">Export PDF Landscape</div><div class="feature-desc">Cetak silsilah untuk reuni atau disimpan sebagai kenangan.</div></div>
        </div>
    </div>
</div>

<div class="right-panel">
    <div style="width:100%;max-width:340px;">
        <div style="margin-bottom:28px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:1.55rem;font-weight:700;color:#1e293b;margin-bottom:5px;">Selamat Datang Kembali!</h2>
            <p style="font-size:0.84rem;color:#64748b;">Masuk ke akun SilsilahKu Anda.</p>
        </div>

        {{-- Autofill buttons for testing --}}
        <div style="margin-bottom:6px;font-size:0.72rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;">Testing Cepat</div>
        <div class="autofill-row">
            <button type="button" class="autofill-btn autofill-admin" onclick="autofill('admin@silsilahku.com','admin123')">
                <i class="fas fa-user-shield"></i> Login Admin
            </button>
            <button type="button" class="autofill-btn autofill-user" onclick="autofill('demo@silsilahku.com','demo123')">
                <i class="fas fa-user"></i> Login User
            </button>
        </div>
        <div class="divider">atau masukkan manual</div>

        @if($errors->any())
        <div class="error-msg"><i class="fas fa-exclamation-circle" style="margin-right:6px;"></i>{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div style="margin-bottom:13px;">
                <label class="form-label">Email</label>
                <div class="input-icon">
                    <i class="fas fa-envelope"></i>
                    <input class="form-input" type="email" name="email" id="email-field" value="{{ old('email') }}" required autofocus placeholder="email@contoh.com">
                </div>
            </div>
            <div style="margin-bottom:16px;">
                <label class="form-label">Password</label>
                <div class="input-icon">
                    <i class="fas fa-lock"></i>
                    <input class="form-input" type="password" name="password" id="password-field" required placeholder="Masukkan password">
                </div>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
                <label style="display:flex;align-items:center;gap:7px;cursor:pointer;">
                    <input type="checkbox" name="remember" style="accent-color:#2563eb;width:14px;height:14px;">
                    <span style="font-size:0.82rem;color:#374151;">Ingat saya</span>
                </label>
            </div>
            <button type="submit" class="btn-submit"><i class="fas fa-sign-in-alt" style="margin-right:7px;"></i> Masuk</button>
        </form>

        <div style="text-align:center;margin-top:22px;font-size:0.84rem;color:#64748b;">
            Belum punya akun?
            <a href="{{ route('register') }}" style="color:#2563eb;font-weight:600;text-decoration:none;">Daftar Gratis</a>
        </div>
        <div style="text-align:center;margin-top:14px;">
            <a href="{{ route('landing') }}" style="font-size:0.78rem;color:#94a3b8;text-decoration:none;"><i class="fas fa-arrow-left" style="font-size:0.7rem;margin-right:4px;"></i> Kembali ke Beranda</a>
        </div>
    </div>
</div>

<script>
function autofill(email, password) {
    document.getElementById('email-field').value = email;
    document.getElementById('password-field').value = password;
}
</script>
</body>
</html>
