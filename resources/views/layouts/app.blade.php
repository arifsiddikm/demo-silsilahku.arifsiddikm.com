<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SilsilahKu') – Pohon Keluarga Digital</title>
    <meta name="description" content="@yield('meta_description', 'SilsilahKu – Buat, simpan, dan bagikan silsilah keluarga Anda secara digital.')">
    <meta name="keywords" content="silsilah keluarga, pohon keluarga, family tree, genealogi Indonesia">
    <meta name="author" content="SilsilahKu">
    <meta property="og:title" content="@yield('title', 'SilsilahKu')">
    <meta property="og:description" content="@yield('meta_description', 'Platform silsilah keluarga digital terbaik di Indonesia.')">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.svg') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --sidebar-w: 260px;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; min-height: 100vh; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; color: #1e293b; }
        h1,h2,h3,.font-display { font-family: 'Playfair Display', serif; }

        /* ===== LAYOUT WRAPPER ===== */
        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            height: 100%;
            background: linear-gradient(160deg, #1e3a8a 0%, #1d4ed8 45%, #db2777 100%);
            position: fixed;
            left: 0; top: 0; bottom: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            box-shadow: 4px 0 24px rgba(0,0,0,0.15);
            overflow-y: auto;
        }
        .sidebar-logo {
            padding: 22px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            display: flex; align-items: center; gap: 12px;
            flex-shrink: 0;
        }
        .sidebar-logo img { width: 36px; height: 36px; }
        .sidebar-logo-text span {
            display: block;
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem; font-weight: 700; color: #fff; line-height: 1.2;
        }
        .sidebar-logo-text small { font-size: 0.6rem; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 1px; }
        .sidebar-nav { padding: 14px 12px; flex: 1; }
        .sidebar-section-label {
            font-size: 0.63rem; font-weight: 700; letter-spacing: 1.5px;
            text-transform: uppercase; color: rgba(255,255,255,0.4);
            padding: 10px 10px 5px;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 10px;
            color: rgba(255,255,255,0.78); font-size: 0.875rem; font-weight: 500;
            text-decoration: none; transition: all 0.2s; margin-bottom: 2px;
            cursor: pointer; border: none; background: none; width: 100%;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(255,255,255,0.18); color: #fff;
        }
        .sidebar-link.active { font-weight: 600; }
        .sidebar-link i { width: 17px; text-align: center; font-size: 0.9rem; flex-shrink: 0; }
        .sidebar-footer {
            padding: 14px 12px 16px;
            border-top: 1px solid rgba(255,255,255,0.12);
            flex-shrink: 0;
        }
        .sidebar-user {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 10px;
            background: rgba(255,255,255,0.1); margin-bottom: 8px;
        }
        .sidebar-user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(255,255,255,0.25);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #fff; font-size: 0.85rem; flex-shrink: 0;
        }
        .sidebar-user-info { flex: 1; min-width: 0; }
        .sidebar-user-name { font-size: 0.82rem; font-weight: 600; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-user-role { font-size: 0.67rem; color: rgba(255,255,255,0.55); }
        .sidebar-logout-btn {
            width: 100%; padding: 9px 12px; border-radius: 10px;
            background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.85); font-size: 0.845rem; font-weight: 500;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: all 0.2s; font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .sidebar-logout-btn:hover { background: rgba(255,255,255,0.2); color: #fff; }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-w);
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f1f5f9;
            min-width: 0;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 13px 28px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
            flex-shrink: 0;
        }
        .topbar-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem; font-weight: 700; color: #1e293b;
        }
        .content-area { padding: 26px 28px; flex: 1; }

        /* ===== CARDS ===== */
        .card { background: #fff; border-radius: 16px; box-shadow: 0 1px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .card-header { padding: 16px 22px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .card-title { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: #1e293b; }
        .card-body { padding: 22px; }

        /* ===== STAT CARDS ===== */
        .stat-card { background: #fff; border-radius: 16px; padding: 20px; border: 1px solid #e2e8f0; box-shadow: 0 1px 6px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 14px; }
        .stat-icon { width: 50px; height: 50px; border-radius: 13px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
        .stat-label { font-size: 0.77rem; color: #64748b; font-weight: 500; }
        .stat-value { font-size: 1.75rem; font-weight: 700; color: #1e293b; line-height: 1.1; }

        /* ===== FORMS ===== */
        .form-label { display: block; font-size: 0.82rem; font-weight: 600; color: #374151; margin-bottom: 5px; }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 9px 13px;
            border: 1.5px solid #d1d5db; border-radius: 9px;
            font-size: 0.875rem; font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b; background: #fff; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.11);
        }
        .form-textarea { resize: vertical; min-height: 80px; }
        .form-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%236b7280'%3E%3Cpath fill-rule='evenodd' d='M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; background-size: 15px; padding-right: 34px; }
        .form-error { font-size: 0.77rem; color: #ef4444; margin-top: 4px; }
        .form-hint  { font-size: 0.77rem; color: #94a3b8; margin-top: 4px; }
        .form-file  { width: 100%; padding: 7px 12px; border: 1.5px dashed #d1d5db; border-radius: 9px; font-size: 0.84rem; color: #64748b; background: #f8fafc; cursor: pointer; transition: border-color 0.2s; }
        .form-file:hover { border-color: #3b82f6; }
        .form-check { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .form-check input[type="checkbox"], .form-check input[type="radio"] { width: 16px; height: 16px; accent-color: #3b82f6; cursor: pointer; flex-shrink: 0; }
        .form-check-label { font-size: 0.875rem; color: #374151; font-weight: 500; cursor: pointer; }
        .form-group { margin-bottom: 15px; }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 9px 18px; border-radius: 9px; font-size: 0.875rem; font-weight: 600;
            cursor: pointer; border: none; text-decoration: none; transition: all 0.2s;
            font-family: 'Plus Jakarta Sans', sans-serif; white-space: nowrap; line-height: 1;
        }
        .btn:disabled { opacity: 0.55; cursor: not-allowed; }
        .btn-primary  { background: linear-gradient(135deg,#2563eb,#1d4ed8); color:#fff; box-shadow: 0 2px 8px rgba(37,99,235,0.28); }
        .btn-primary:hover  { background: linear-gradient(135deg,#1d4ed8,#1e40af); transform: translateY(-1px); }
        .btn-pink     { background: linear-gradient(135deg,#ec4899,#db2777); color:#fff; box-shadow: 0 2px 8px rgba(236,72,153,0.28); }
        .btn-pink:hover     { background: linear-gradient(135deg,#db2777,#be185d); transform: translateY(-1px); }
        .btn-success  { background: linear-gradient(135deg,#22c55e,#16a34a); color:#fff; box-shadow: 0 2px 8px rgba(34,197,94,0.28); }
        .btn-success:hover  { background: linear-gradient(135deg,#16a34a,#15803d); transform: translateY(-1px); }
        .btn-danger   { background: linear-gradient(135deg,#ef4444,#dc2626); color:#fff; box-shadow: 0 2px 8px rgba(239,68,68,0.28); }
        .btn-danger:hover   { background: linear-gradient(135deg,#dc2626,#b91c1c); transform: translateY(-1px); }
        .btn-outline  { background: transparent; border: 1.5px solid #d1d5db; color: #374151; }
        .btn-outline:hover  { border-color: #3b82f6; color: #2563eb; background: #eff6ff; }
        .btn-sm  { padding: 6px 13px; font-size: 0.8rem; border-radius: 7px; }
        .btn-lg  { padding: 12px 26px; font-size: 0.95rem; border-radius: 11px; }
        .btn-icon { padding: 7px; border-radius: 7px; min-width: 32px; min-height: 32px; }

        /* ===== BADGES ===== */
        .badge { display: inline-flex; align-items: center; gap: 3px; padding: 3px 9px; border-radius: 20px; font-size: 0.72rem; font-weight: 600; }
        .badge-blue   { background:#dbeafe; color:#1d4ed8; }
        .badge-pink   { background:#fce7f3; color:#be185d; }
        .badge-green  { background:#dcfce7; color:#15803d; }
        .badge-red    { background:#fee2e2; color:#b91c1c; }
        .badge-gray   { background:#f1f5f9; color:#475569; }
        .badge-orange { background:#fff7ed; color:#c2410c; }

        /* ===== TABLES ===== */
        .table-wrapper { overflow-x: auto; border-radius: 12px; border: 1px solid #e2e8f0; }
        table { width: 100%; border-collapse: collapse; }
        thead th { background:#f8fafc; padding:11px 15px; font-size:0.73rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; text-align:left; border-bottom:1px solid #e2e8f0; white-space: nowrap; }
        tbody td { padding:11px 15px; font-size:0.845rem; color:#374151; border-bottom:1px solid #f1f5f9; }
        tbody tr:last-child td { border-bottom:none; }
        tbody tr:hover { background:#f8fafc; }

        /* ===== ALERTS ===== */
        .alert { padding:12px 16px; border-radius:10px; display:flex; align-items:flex-start; gap:9px; font-size:0.875rem; margin-bottom:16px; }
        .alert-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; }
        .alert-error   { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; }
        .alert-info    { background:#eff6ff; border:1px solid #bfdbfe; color:#1d4ed8; }
        .alert-warning { background:#fffbeb; border:1px solid #fed7aa; color:#c2410c; }

        /* ===== MODAL ===== */
        .modal-backdrop { position:fixed; inset:0; background:rgba(0,0,0,0.48); backdrop-filter:blur(4px); z-index:200; display:flex; align-items:center; justify-content:center; padding:20px; opacity:0; pointer-events:none; transition:opacity 0.22s; }
        .modal-backdrop.open { opacity:1; pointer-events:all; }
        .modal { background:#fff; border-radius:18px; width:100%; max-width:520px; max-height:90vh; overflow-y:auto; box-shadow:0 20px 60px rgba(0,0,0,0.18); transform:scale(0.95) translateY(10px); transition:transform 0.22s; }
        .modal-backdrop.open .modal { transform:scale(1) translateY(0); }
        .modal-header { padding:20px 22px 14px; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between; }
        .modal-title  { font-family:'Playfair Display',serif; font-size:1.1rem; font-weight:700; color:#1e293b; }
        .modal-close  { width:30px; height:30px; border-radius:7px; background:#f1f5f9; border:none; cursor:pointer; display:flex; align-items:center; justify-content:center; color:#64748b; font-size:0.95rem; transition:background 0.2s; }
        .modal-close:hover { background:#e2e8f0; color:#1e293b; }
        .modal-body   { padding:20px 22px; }
        .modal-footer { padding:14px 22px; border-top:1px solid #f1f5f9; display:flex; justify-content:flex-end; gap:9px; }

        /* ===== GRADIENT TEXT ===== */
        .gradient-text { background:linear-gradient(135deg,#2563eb,#ec4899); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width:5px; height:5px; }
        ::-webkit-scrollbar-track { background:#f1f5f9; }
        ::-webkit-scrollbar-thumb { background:#cbd5e1; border-radius:4px; }
        ::-webkit-scrollbar-thumb:hover { background:#94a3b8; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-260px); transition: transform 0.3s; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

@yield('body')

{{-- Flash Messages via SweetAlert --}}
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded',()=>{
    Swal.fire({icon:'success',title:'Berhasil!',text:@json(session('success')),timer:2500,showConfirmButton:false,toast:true,position:'top-end'});
});
</script>
@endif
@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded',()=>{
    Swal.fire({icon:'error',title:'Gagal!',text:@json(session('error')),timer:3000,showConfirmButton:false,toast:true,position:'top-end'});
});
</script>
@endif

@stack('scripts')
</body>
</html>
