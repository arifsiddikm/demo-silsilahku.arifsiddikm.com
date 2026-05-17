@extends('layouts.app')
@section('title', 'Data Pengguna – SilsilahKu Admin')

@section('body')
<div class="app-layout">
    @include('layouts.sidebar-admin')

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">Data Pengguna</div>
            <div style="display:flex;gap:8px;">
                <button class="btn btn-primary btn-sm" onclick="openModal('modal-add-user')">
                    <i class="fas fa-user-plus"></i> Tambah User
                </button>
                <a href="{{ route('admin.users.pdf') }}" class="btn btn-outline btn-sm" target="_blank">
                    <i class="fas fa-file-pdf" style="color:#ef4444;"></i> Export PDF
                </a>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))<div class="alert alert-success"><i class="fas fa-check-circle"></i>{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i>{{ session('error') }}</div>@endif

            <div class="card">
                <div class="card-header">
                    <div class="card-title">Daftar Pengguna</div>
                    <form method="GET" action="{{ route('admin.users.index') }}" style="display:flex;gap:8px;">
                        <input class="form-input" type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama / email..." style="width:220px;">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
                        @if(request('search'))<a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-times"></i></a>@endif
                    </form>
                </div>
                <div class="table-wrapper" style="border-radius:0;border:none;border-top:1px solid #f1f5f9;">
                    <table>
                        <thead>
                            <tr><th>#</th><th>Pengguna</th><th>Silsilah</th><th>Bergabung</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse($users as $i => $user)
                            <tr>
                                <td style="color:#94a3b8;font-size:0.78rem;">{{ $users->firstItem()+$i }}</td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div style="width:34px;height:34px;border-radius:9px;background:linear-gradient(135deg,#dbeafe,#fce7f3);display:flex;align-items:center;justify-content:center;font-weight:700;color:#2563eb;flex-shrink:0;">{{ strtoupper(substr($user->name,0,1)) }}</div>
                                        <div><div style="font-weight:600;color:#1e293b;font-size:0.875rem;">{{ $user->name }}</div><div style="font-size:0.73rem;color:#94a3b8;">{{ $user->email }}</div></div>
                                    </div>
                                </td>
                                <td><span class="badge badge-blue"><i class="fas fa-sitemap" style="font-size:0.58rem;"></i> {{ $user->silsilahs_count }}</span></td>
                                <td style="font-size:0.8rem;color:#64748b;">{{ $user->created_at->format('d M Y') }}</td>
                                <td>
                                    <button class="badge {{ $user->is_active ? 'badge-green' : 'badge-red' }}" style="cursor:pointer;border:none;"
                                        onclick="toggleUser({{ $user->id }},{{ $user->is_active ? 'true' : 'false' }},'{{ addslashes($user->name) }}')">
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>
                                <td>
                                    <div style="display:flex;gap:5px;">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a>
                                        <button class="btn btn-outline btn-sm"
                                            onclick='openEditUser({{ $user->id }},{{ json_encode($user->name) }},{{ json_encode($user->email) }},{{ json_encode($user->phone) }})'>
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm"
                                            onclick="deleteUser({{ $user->id }},'{{ addslashes($user->name) }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" style="text-align:center;padding:40px;color:#94a3b8;"><i class="fas fa-users" style="font-size:1.8rem;display:block;margin-bottom:8px;opacity:0.3;"></i>Tidak ada pengguna.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($users->hasPages())
                <div style="padding:14px 18px;border-top:1px solid #f1f5f9;">{{ $users->withQueryString()->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal Add User --}}
<div class="modal-backdrop" id="modal-add-user">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Tambah Pengguna Baru</div>
            <button class="modal-close" onclick="closeModal('modal-add-user')"><i class="fas fa-times"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group"><label class="form-label">Nama Lengkap *</label><input class="form-input" type="text" name="name" required placeholder="Nama pengguna"></div>
                <div class="form-group"><label class="form-label">Email *</label><input class="form-input" type="email" name="email" required placeholder="email@contoh.com"></div>
                <div class="form-group"><label class="form-label">Password *</label><input class="form-input" type="password" name="password" required placeholder="Min. 6 karakter"></div>
                <div class="form-group"><label class="form-label">Konfirmasi Password *</label><input class="form-input" type="password" name="password_confirmation" required placeholder="Ulangi password"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-add-user')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> Tambah</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit User --}}
<div class="modal-backdrop" id="modal-edit-user">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Edit Pengguna</div>
            <button class="modal-close" onclick="closeModal('modal-edit-user')"><i class="fas fa-times"></i></button>
        </div>
        <form method="POST" id="form-edit-user">
            @csrf
            <div class="modal-body">
                <div class="form-group"><label class="form-label">Nama *</label><input class="form-input" type="text" name="name" id="eu-name" required></div>
                <div class="form-group"><label class="form-label">Email *</label><input class="form-input" type="email" name="email" id="eu-email" required></div>
                <div class="form-group"><label class="form-label">Telepon</label><input class="form-input" type="text" name="phone" id="eu-phone" placeholder="+62..."></div>
                <div class="form-group"><label class="form-label">Password Baru</label><input class="form-input" type="password" name="password" placeholder="Kosongkan jika tidak ubah"></div>
                <div class="form-group"><label class="form-label">Konfirmasi Password</label><input class="form-input" type="password" name="password_confirmation" placeholder="Ulangi password baru"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-edit-user')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

<form id="form-delete-user" method="POST" style="display:none;">@csrf<input type="hidden" name="_method" value="DELETE"></form>

@push('scripts')
<script>
function openModal(id){document.getElementById(id).classList.add('open');document.body.style.overflow='hidden';}
function closeModal(id){document.getElementById(id).classList.remove('open');document.body.style.overflow='';}
document.querySelectorAll('.modal-backdrop').forEach(bd=>bd.addEventListener('click',e=>{if(e.target===bd)closeModal(bd.id);}));

function openEditUser(id,name,email,phone){
    document.getElementById('eu-name').value=name;
    document.getElementById('eu-email').value=email;
    document.getElementById('eu-phone').value=phone||'';
    document.getElementById('form-edit-user').action='/webmin/users/'+id+'/update';
    openModal('modal-edit-user');
}
function deleteUser(id,name){
    Swal.fire({title:'Hapus Pengguna?',html:`<strong>${name}</strong> beserta semua silsilahnya akan dihapus.`,
        icon:'warning',showCancelButton:true,confirmButtonText:'Ya, Hapus!',cancelButtonText:'Batal',confirmButtonColor:'#ef4444',
    }).then(r=>{if(r.isConfirmed){const f=document.getElementById('form-delete-user');f.action='/webmin/users/'+id;f.submit();}});
}
function toggleUser(id,isActive,name){
    Swal.fire({
        title:isActive?'Nonaktifkan Pengguna?':'Aktifkan Pengguna?',
        html:`<strong>${name}</strong> akan ${isActive?'dinonaktifkan':'diaktifkan'}.`,
        icon:'question',showCancelButton:true,
        confirmButtonText:isActive?'Ya, Nonaktifkan':'Ya, Aktifkan',cancelButtonText:'Batal',
        confirmButtonColor:isActive?'#ef4444':'#22c55e',
    }).then(async r=>{
        if(r.isConfirmed){
            const res=await fetch(`/webmin/users/${id}/toggle`,{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}});
            const d=await res.json();
            if(d.success) Swal.fire({icon:'success',title:'Berhasil!',text:'Status diperbarui.',timer:1600,showConfirmButton:false,toast:true,position:'top-end'}).then(()=>location.reload());
        }
    });
}
</script>
@endpush
@endsection
