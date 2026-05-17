<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Pengguna – SilsilahKu</title>
<style>
    body{font-family:Arial,sans-serif;font-size:11px;color:#1e293b;margin:0;padding:20px;}
    h1{font-size:18px;font-weight:bold;color:#1d4ed8;margin-bottom:4px;}
    .subtitle{font-size:10px;color:#64748b;margin-bottom:18px;}
    table{width:100%;border-collapse:collapse;}
    th{background:#1d4ed8;color:#fff;padding:8px 10px;font-size:10px;text-align:left;}
    td{padding:7px 10px;border-bottom:1px solid #e2e8f0;font-size:10px;}
    tr:nth-child(even) td{background:#f8fafc;}
    .badge{display:inline-block;padding:2px 8px;border-radius:10px;font-size:9px;font-weight:bold;}
    .active{background:#dcfce7;color:#15803d;}
    .inactive{background:#fee2e2;color:#b91c1c;}
    .footer{margin-top:20px;font-size:9px;color:#94a3b8;text-align:right;}
</style>
</head>
<body>
<h1>Laporan Data Pengguna</h1>
<div class="subtitle">SilsilahKu – Dicetak pada {{ now()->format('d M Y H:i') }}</div>
<table>
    <thead>
        <tr>
            <th>#</th><th>Nama</th><th>Email</th><th>Total Silsilah</th><th>Status</th><th>Bergabung</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $i => $user)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->silsilahs_count }}</td>
            <td><span class="badge {{ $user->is_active ? 'active' : 'inactive' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td>{{ $user->created_at->format('d M Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="footer">Total: {{ $users->count() }} pengguna | SilsilahKu Admin Panel</div>
</body>
</html>
