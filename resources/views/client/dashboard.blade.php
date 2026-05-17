@extends('layouts.app')
@section('title', 'Dashboard – SilsilahKu')

@section('body')
<div class="app-layout">
    @include('layouts.sidebar-client')

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">Dashboard Saya</div>
            <button class="btn btn-pink btn-sm" onclick="openModal('modal-new-silsilah')">
                <i class="fas fa-plus"></i> Silsilah Baru
            </button>
        </div>

        <div class="content-area">
            {{-- Welcome Banner --}}
            <div style="background:linear-gradient(135deg,#1e3a8a,#1d4ed8,#db2777);border-radius:18px;padding:26px 28px;margin-bottom:24px;color:#fff;position:relative;overflow:hidden;">
                <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.04) 1px,transparent 1px);background-size:40px 40px;pointer-events:none;"></div>
                <div style="position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
                    <div>
                        <div style="font-size:0.75rem;color:rgba(255,255,255,0.58);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:5px;">Selamat datang 👋</div>
                        <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;margin-bottom:4px;">{{ auth()->user()->name }}</h2>
                        <p style="font-size:0.86rem;color:rgba(255,255,255,0.75);">Anda memiliki <strong>{{ $silsilahs->count() }}</strong> silsilah keluarga.</p>
                    </div>
                    <button class="btn" style="background:rgba(255,255,255,0.18);color:#fff;border:1.5px solid rgba(255,255,255,0.32);" onclick="openModal('modal-new-silsilah')">
                        <i class="fas fa-plus"></i> Buat Silsilah
                    </button>
                </div>
            </div>

            {{-- Silsilah Grid --}}
            @if($silsilahs->isEmpty())
            <div style="text-align:center;padding:64px 24px;background:#fff;border-radius:18px;border:2px dashed #e2e8f0;">
                <div style="font-size:3rem;margin-bottom:14px;">🌳</div>
                <h3 style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:#1e293b;margin-bottom:8px;">Belum Ada Silsilah</h3>
                <p style="color:#64748b;font-size:0.875rem;margin-bottom:20px;">Mulai buat silsilah keluarga pertama Anda.</p>
                <button class="btn btn-pink" onclick="openModal('modal-new-silsilah')">
                    <i class="fas fa-seedling"></i> Buat Silsilah Pertama
                </button>
            </div>
            @else
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:18px;">
                @foreach($silsilahs as $silsilah)
                <div class="card" style="overflow:hidden;transition:all 0.2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 28px rgba(0,0,0,0.09)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <div style="height:5px;background:linear-gradient(90deg,#2563eb,#ec4899);"></div>
                    <div class="card-body">
                        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:10px;">
                            <div style="display:flex;align-items:center;gap:11px;">
                                <div style="width:42px;height:42px;border-radius:11px;background:linear-gradient(135deg,#dbeafe,#fce7f3);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">🌳</div>
                                <div>
                                    <div style="font-weight:700;font-size:0.95rem;color:#1e293b;">{{ $silsilah->name }}</div>
                                    <div style="font-size:0.72rem;color:#94a3b8;margin-top:1px;">{{ $silsilah->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div style="display:flex;gap:5px;flex-shrink:0;">
                                <button class="btn btn-outline btn-icon btn-sm"
                                    onclick='editSilsilah({{ $silsilah->id }},{{ json_encode($silsilah->name) }},{{ json_encode($silsilah->description) }})' title="Edit">
                                    <i class="fas fa-edit" style="font-size:0.75rem;"></i>
                                </button>
                                <button class="btn btn-danger btn-icon btn-sm"
                                    onclick="deleteSilsilah({{ $silsilah->id }},'{{ addslashes($silsilah->name) }}')" title="Hapus">
                                    <i class="fas fa-trash" style="font-size:0.75rem;"></i>
                                </button>
                            </div>
                        </div>
                        @if($silsilah->description)
                        <p style="font-size:0.82rem;color:#64748b;margin-bottom:12px;line-height:1.55;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $silsilah->description }}</p>
                        @endif
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:10px;">
                            <span class="badge badge-blue"><i class="fas fa-users" style="font-size:0.6rem;"></i> {{ $silsilah->members_count }} anggota</span>
                            <a href="{{ route('client.silsilah.tree', $silsilah) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-project-diagram"></i> Buka
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal: New Silsilah --}}
<div class="modal-backdrop" id="modal-new-silsilah">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Buat Silsilah Baru</div>
            <button class="modal-close" onclick="closeModal('modal-new-silsilah')"><i class="fas fa-times"></i></button>
        </div>
        <form method="POST" action="{{ route('client.silsilah.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Silsilah <span style="color:#ef4444;">*</span></label>
                    <input class="form-input" type="text" name="name" placeholder="Contoh: Keluarga Besar Ahmad" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi (opsional)</label>
                    <textarea class="form-textarea" name="description" placeholder="Ceritakan sedikit tentang silsilah ini..." rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-new-silsilah')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-seedling"></i> Buat Silsilah</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit Silsilah --}}
<div class="modal-backdrop" id="modal-edit-silsilah">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Edit Silsilah</div>
            <button class="modal-close" onclick="closeModal('modal-edit-silsilah')"><i class="fas fa-times"></i></button>
        </div>
        <form method="POST" id="form-edit-silsilah">
            @csrf
            <input type="hidden" name="_method" value="PUT">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Silsilah <span style="color:#ef4444;">*</span></label>
                    <input class="form-input" type="text" name="name" id="edit-silsilah-name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-textarea" name="description" id="edit-silsilah-desc" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-edit-silsilah')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

<form id="form-delete-silsilah" method="POST" style="display:none;">@csrf<input type="hidden" name="_method" value="DELETE"></form>

@push('scripts')
<script>
function openModal(id) { document.getElementById(id).classList.add('open'); document.body.style.overflow='hidden'; }
function closeModal(id) { document.getElementById(id).classList.remove('open'); document.body.style.overflow=''; }
document.querySelectorAll('.modal-backdrop').forEach(bd => bd.addEventListener('click', e => { if(e.target===bd) closeModal(bd.id); }));

function editSilsilah(id, name, desc) {
    document.getElementById('edit-silsilah-name').value = name;
    document.getElementById('edit-silsilah-desc').value = desc||'';
    document.getElementById('form-edit-silsilah').action = '/app/silsilah/'+id;
    openModal('modal-edit-silsilah');
}
function deleteSilsilah(id, name) {
    Swal.fire({
        title:'Hapus Silsilah?',
        html:`Silsilah <strong>"${name}"</strong> dan semua anggotanya akan dihapus permanen.`,
        icon:'warning', showCancelButton:true,
        confirmButtonText:'Ya, Hapus!', cancelButtonText:'Batal', confirmButtonColor:'#ef4444',
    }).then(r => { if(r.isConfirmed) { const f=document.getElementById('form-delete-silsilah'); f.action='/app/silsilah/'+id; f.submit(); }});
}

// Auto-open modal if redirected from sidebar "Silsilah Baru"
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('new') === '1') {
    openModal('modal-new-silsilah');
    history.replaceState(null,'',window.location.pathname);
}
</script>
@endpush
@endsection
