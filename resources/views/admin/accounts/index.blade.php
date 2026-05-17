@extends('layouts.app')
@section('title', 'Kelola Admin – SilsilahKu')
@section('body')
<div class="app-layout">
    @include('layouts.sidebar-admin')
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">Kelola Akun Admin</div>
            <button class="btn btn-primary btn-sm" onclick="openModal('modal-add-admin')"><i class="fas fa-plus"></i> Tambah Admin</button>
        </div>
        <div class="content-area">
            @if(session('success'))<div class="alert alert-success"><i class="fas fa-check-circle"></i>{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i>{{ session('error') }}</div>@endif

            <div class="card">
                <div class="card-header"><div class="card-title">Daftar Akun Admin</div></div>
                <div class="table-wrapper" style="border-radius:0;border:none;border-top:1px solid #f1f5f9;">
                    <table>
                        <thead><tr><th>#</th><th>Admin</th><th>Bergabung</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @foreach($admins as $i => $admin)
                            <tr>
                                <td style="color:#94a3b8;font-size:0.78rem;">{{ $i+1 }}</td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div style="width:34px;height:34px;border-radius:9px;background:linear-gradient(135deg,#1e3a8a,#db2777);display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;flex-shrink:0;">{{ strtoupper(substr($admin->name,0,1)) }}</div>
                                        <div>
                                            <div style="font-weight:600;color:#1e293b;font-size:0.875rem;display:flex;align-items:center;gap:6px;">{{ $admin->name }}@if($admin->id===auth()->id())<span class="badge badge-blue" style="font-size:0.62rem;">Anda</span>@endif</div>
                                            <div style="font-size:0.73rem;color:#94a3b8;">{{ $admin->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:0.8rem;color:#64748b;">{{ $admin->created_at->format('d M Y') }}</td>
                                <td>
                                    <div style="display:flex;gap:5px;">
                                        <button class="btn btn-outline btn-sm" onclick='openEditAdmin({{ $admin->id }},{{ json_encode($admin->name) }},{{ json_encode($admin->email) }})'><i class="fas fa-edit"></i> Edit</button>
                                        @if($admin->id!==auth()->id())
                                        <button class="btn btn-danger btn-sm" onclick="deleteAdmin({{ $admin->id }},'{{ addslashes($admin->name) }}')"><i class="fas fa-trash"></i></button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal-backdrop" id="modal-add-admin">
    <div class="modal">
        <div class="modal-header"><div class="modal-title">Tambah Admin Baru</div><button class="modal-close" onclick="closeModal('modal-add-admin')"><i class="fas fa-times"></i></button></div>
        <form method="POST" action="{{ route('admin.accounts.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group"><label class="form-label">Nama *</label><input class="form-input" type="text" name="name" required placeholder="Nama admin"></div>
                <div class="form-group"><label class="form-label">Email *</label><input class="form-input" type="email" name="email" required placeholder="email@contoh.com"></div>
                <div class="form-group"><label class="form-label">Password *</label><input class="form-input" type="password" name="password" required placeholder="Min. 6 karakter"></div>
                <div class="form-group"><label class="form-label">Konfirmasi Password *</label><input class="form-input" type="password" name="password_confirmation" required></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-add-admin')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-user-shield"></i> Tambah Admin</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-backdrop" id="modal-edit-admin">
    <div class="modal">
        <div class="modal-header"><div class="modal-title">Edit Admin</div><button class="modal-close" onclick="closeModal('modal-edit-admin')"><i class="fas fa-times"></i></button></div>
        <form method="POST" id="form-edit-admin">
            @csrf
            <div class="modal-body">
                <div class="form-group"><label class="form-label">Nama *</label><input class="form-input" type="text" name="name" id="ea-name" required></div>
                <div class="form-group"><label class="form-label">Email *</label><input class="form-input" type="email" name="email" id="ea-email" required></div>
                <div class="form-group"><label class="form-label">Password Baru</label><input class="form-input" type="password" name="password" placeholder="Kosongkan jika tidak ubah"></div>
                <div class="form-group"><label class="form-label">Konfirmasi Password</label><input class="form-input" type="password" name="password_confirmation"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-edit-admin')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
<form id="form-delete-admin" method="POST" style="display:none;">@csrf<input type="hidden" name="_method" value="DELETE"></form>

@push('scripts')
<script>
function openModal(id){document.getElementById(id).classList.add('open');document.body.style.overflow='hidden';}
function closeModal(id){document.getElementById(id).classList.remove('open');document.body.style.overflow='';}
document.querySelectorAll('.modal-backdrop').forEach(bd=>bd.addEventListener('click',e=>{if(e.target===bd)closeModal(bd.id);}));
function openEditAdmin(id,name,email){
    document.getElementById('ea-name').value=name;document.getElementById('ea-email').value=email;
    document.getElementById('form-edit-admin').action='/webmin/accounts/'+id;
    openModal('modal-edit-admin');
}
function deleteAdmin(id,name){
    Swal.fire({title:'Hapus Admin?',html:`Admin <strong>${name}</strong> akan dihapus.`,icon:'warning',
        showCancelButton:true,confirmButtonText:'Ya, Hapus!',cancelButtonText:'Batal',confirmButtonColor:'#ef4444',
    }).then(r=>{if(r.isConfirmed){const f=document.getElementById('form-delete-admin');f.action='/webmin/accounts/'+id;f.submit();}});
}
</script>
@endpush
@endsection
