@extends('layouts.app')
@section('title', $silsilah->name . ' – SilsilahKu')

@push('styles')
<style>
    .app-layout { display: block; }
    .main-content { margin-left: 0 !important; }
    body { overflow: hidden; }
    .tree-toolbar {
        position: fixed; top: 0; left: 0; right: 0; z-index: 200;
        background: #fff; border-bottom: 1px solid #e2e8f0;
        padding: 9px 18px;
        display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .tree-toolbar-left { display: flex; align-items: center; gap: 10px; }
    .tree-toolbar-right { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
    .tree-canvas {
        position: fixed; top: 53px; left: 0; right: 0; bottom: 0;
        background: #f1f5f9;
        background-image: radial-gradient(circle, #c8d3e0 1px, transparent 1px);
        background-size: 26px 26px;
        overflow: hidden; cursor: grab;
    }
    .tree-canvas:active { cursor: grabbing; }
    .tree-container { position: absolute; transform-origin: 0 0; }
    .family-node {
        position: absolute; width: 148px;
        background: #fff; border-radius: 16px;
        border: 2px solid #e2e8f0;
        box-shadow: 0 3px 14px rgba(0,0,0,0.07);
        padding: 14px 11px 11px;
        text-align: center; cursor: pointer; user-select: none;
        transition: border-color 0.2s, box-shadow 0.15s;
    }
    .family-node:hover { border-color: #3b82f6; box-shadow: 0 6px 22px rgba(59,130,246,0.14); }
    .family-node.dragging { opacity: 0.82; z-index: 50; box-shadow: 0 14px 36px rgba(0,0,0,0.13); }
    .family-node.male   { border-top: 3px solid #3b82f6; }
    .family-node.female { border-top: 3px solid #ec4899; }
    .node-photo { width: 56px; height: 56px; border-radius: 50%; margin: 0 auto 7px; object-fit: cover; border: 2px solid #e2e8f0; display: block; }
    .node-photo-placeholder { width: 56px; height: 56px; border-radius: 50%; margin: 0 auto 7px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; border: 2px solid #f1f5f9; }
    .node-name { font-size: 0.77rem; font-weight: 700; color: #1e293b; line-height: 1.3; word-break: break-word; margin-bottom: 3px; }
    .node-sub  { font-size: 0.67rem; color: #94a3b8; margin-bottom: 6px; }
    .node-actions { display: flex; gap: 3px; justify-content: center; opacity: 0; transition: opacity 0.15s; }
    .family-node:hover .node-actions { opacity: 1; }
    .node-btn { width: 22px; height: 22px; border-radius: 5px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.6rem; transition: transform 0.12s; }
    .node-btn:hover { transform: scale(1.12); }
    .node-btn-edit   { background: #dbeafe; color: #2563eb; }
    .node-btn-delete { background: #fee2e2; color: #dc2626; }

    /* SVG edges */
    #edges-svg { position: absolute; top: 0; left: 0; pointer-events: none; overflow: visible; z-index: 0; }
    .edge-line    { fill: none; stroke-width: 2.5; }
    .edge-parent  { stroke: #3b82f6; }
    .edge-spouse  { stroke: #ec4899; stroke-dasharray: 7,3; }
    .edge-sibling { stroke: #10b981; stroke-dasharray: 4,4; }
    .edge-hit { fill: none; stroke: transparent; stroke-width: 18; cursor: pointer; pointer-events: stroke; }
    /* Highlight edge on hover via JS class */
    .edge-group:hover .edge-line { stroke-width: 4; filter: brightness(0.8); }

    /* Legend */
    .legend { position: fixed; bottom: 18px; left: 18px; background: rgba(255,255,255,0.94); backdrop-filter: blur(10px); border: 1px solid #e2e8f0; border-radius: 12px; padding: 11px 15px; font-size: 0.74rem; z-index: 90; box-shadow: 0 3px 14px rgba(0,0,0,0.07); }
    .legend-title { font-weight: 700; color: #374151; margin-bottom: 7px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .legend-item  { display: flex; align-items: center; gap: 7px; color: #64748b; margin-bottom: 4px; }
    .legend-line  { width: 22px; height: 2px; border-radius: 2px; }
    /* Zoom */
    .zoom-controls { position: fixed; bottom: 18px; right: 18px; display: flex; flex-direction: column; gap: 4px; z-index: 90; }
    .zoom-btn { width: 34px; height: 34px; border-radius: 8px; background: #fff; border: 1.5px solid #e2e8f0; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.95rem; color: #374151; transition: all 0.18s; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
    .zoom-btn:hover { border-color: #3b82f6; color: #2563eb; }
    #zoom-pct { font-size: 0.65rem; font-weight: 700; }
    /* Empty state */
    .empty-tree { position: fixed; top: 50%; left: 50%; transform: translate(-50%,-50%); text-align: center; z-index: 10; pointer-events: none; }
    .empty-tree-content { background: rgba(255,255,255,0.92); backdrop-filter: blur(12px); border-radius: 20px; padding: 36px 40px; border: 1.5px dashed #d1d5db; pointer-events: all; }

    /* Edge action tooltip */
    .edge-tooltip {
        position: fixed; z-index: 500;
        background: #1e293b; color: #fff;
        border-radius: 10px; padding: 8px 0;
        min-width: 160px;
        box-shadow: 0 8px 28px rgba(0,0,0,0.22);
        font-size: 0.8rem;
        display: none;
    }
    .edge-tooltip.show { display: block; }
    .edge-tooltip-header {
        padding: 6px 14px 8px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        font-size: 0.7rem; color: rgba(255,255,255,0.55);
        font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .edge-tooltip-item {
        padding: 7px 14px; cursor: pointer; display: flex; align-items: center; gap: 8px;
        transition: background 0.15s;
    }
    .edge-tooltip-item:hover { background: rgba(255,255,255,0.1); }
    .edge-tooltip-item.danger { color: #fca5a5; }
    .edge-tooltip-item.danger:hover { background: rgba(239,68,68,0.15); }
</style>
@endpush

@section('body')
{{-- Toolbar --}}
<div class="tree-toolbar">
    <div class="tree-toolbar-left">
        <a href="{{ route('client.dashboard') }}" class="btn btn-outline btn-sm">
            <i class="fas fa-arrow-left"></i> Dashboard
        </a>
        <div>
            <div style="font-family:'Playfair Display',serif;font-weight:700;color:#1e293b;font-size:0.95rem;">{{ $silsilah->name }}</div>
            <div style="font-size:0.7rem;color:#94a3b8;" id="member-count-display">Memuat...</div>
        </div>
    </div>
    <div class="tree-toolbar-right">
        <button class="btn btn-success btn-sm" onclick="openModal('modal-add-member')">
            <i class="fas fa-user-plus"></i> Tambah Anggota
        </button>
        <button class="btn btn-outline btn-sm" onclick="openAddRelModal()">
            <i class="fas fa-link"></i> Tambah Relasi
        </button>
        <a href="{{ route('client.silsilah.pdf', $silsilah) }}" class="btn btn-outline btn-sm" target="_blank">
            <i class="fas fa-file-pdf" style="color:#ef4444;"></i> PDF
        </a>
        <button class="btn btn-outline btn-sm" onclick="fitToScreen()">
            <i class="fas fa-compress-arrows-alt"></i> Fit
        </button>
    </div>
</div>

{{-- Canvas --}}
<div class="tree-canvas" id="tree-canvas">
    <svg id="edges-svg"></svg>
    <div class="tree-container" id="tree-container"></div>
</div>

{{-- Empty state --}}
<div class="empty-tree" id="empty-tree" style="display:none;">
    <div class="empty-tree-content">
        <div style="font-size:2.5rem;margin-bottom:12px;">🌳</div>
        <h3 style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:#1e293b;margin-bottom:8px;">Belum Ada Anggota</h3>
        <p style="color:#64748b;font-size:0.84rem;margin-bottom:18px;">Mulai tambahkan anggota keluarga ke silsilah ini.</p>
        <button class="btn btn-success" onclick="openModal('modal-add-member')">
            <i class="fas fa-user-plus"></i> Tambah Anggota Pertama
        </button>
    </div>
</div>

{{-- Legend --}}
<div class="legend">
    <div class="legend-title">Keterangan Garis</div>
    <div class="legend-item"><div class="legend-line" style="background:#3b82f6;"></div> Orang Tua → Anak</div>
    <div class="legend-item"><div class="legend-line" style="background:repeating-linear-gradient(90deg,#ec4899 0,#ec4899 5px,transparent 5px,transparent 9px);"></div> Pasangan</div>
    <div class="legend-item"><div class="legend-line" style="background:repeating-linear-gradient(90deg,#10b981 0,#10b981 3px,transparent 3px,transparent 6px);"></div> Saudara</div>
    <div style="font-size:0.65rem;color:#94a3b8;margin-top:6px;"><i class="fas fa-info-circle"></i> Klik garis untuk edit / hapus</div>
</div>

{{-- Zoom --}}
<div class="zoom-controls">
    <button class="zoom-btn" onclick="zoom(0.15)"><i class="fas fa-plus"></i></button>
    <button class="zoom-btn" id="zoom-pct">100%</button>
    <button class="zoom-btn" onclick="zoom(-0.15)"><i class="fas fa-minus"></i></button>
</div>

{{-- Edge action tooltip --}}
<div class="edge-tooltip" id="edge-tooltip">
    <div class="edge-tooltip-header" id="edge-tooltip-header">Relasi</div>
    <div class="edge-tooltip-item" onclick="editRelationFromTooltip()">
        <i class="fas fa-edit" style="color:#60a5fa;font-size:0.75rem;"></i> Edit Relasi
    </div>
    <div class="edge-tooltip-item danger" onclick="deleteRelationFromTooltip()">
        <i class="fas fa-trash" style="font-size:0.75rem;"></i> Hapus Relasi
    </div>
</div>

{{-- ============ MODALS ============ --}}

{{-- Add Member --}}
<div class="modal-backdrop" id="modal-add-member">
    <div class="modal" style="max-width:580px;">
        <div class="modal-header">
            <div class="modal-title">Tambah Anggota Keluarga</div>
            <button class="modal-close" onclick="closeModal('modal-add-member')"><i class="fas fa-times"></i></button>
        </div>
        <form id="form-add-member" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:13px;">
                    <div style="grid-column:1/-1;" class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input class="form-input" type="text" name="name" required placeholder="Nama anggota keluarga">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin *</label>
                        <select class="form-select" name="gender" required>
                            <option value="male">Laki-laki</option>
                            <option value="female">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pekerjaan</label>
                        <input class="form-input" type="text" name="occupation" placeholder="Pekerjaan">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Lahir</label>
                        <input class="form-input" type="date" name="birth_date">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tempat Lahir</label>
                        <input class="form-input" type="text" name="birth_place" placeholder="Kota lahir">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Telepon</label>
                        <input class="form-input" type="text" name="phone" placeholder="+62...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input class="form-input" type="email" name="email" placeholder="email@contoh.com">
                    </div>
                    <div style="grid-column:1/-1;" class="form-group">
                        <label class="form-label">Alamat</label>
                        <input class="form-input" type="text" name="address" placeholder="Alamat lengkap">
                    </div>
                    <div style="grid-column:1/-1;" class="form-group">
                        <label class="form-label">Biografi</label>
                        <textarea class="form-textarea" name="bio" rows="2" placeholder="Ceritakan sedikit..."></textarea>
                    </div>
                    <div style="grid-column:1/-1;" class="form-group">
                        <label class="form-label">Foto</label>
                        <input class="form-file" type="file" name="photo" accept="image/*">
                        <div class="form-hint">JPG/PNG, maks 2MB</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-add-member')">Batal</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-user-plus"></i> Tambah Anggota</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Member --}}
<div class="modal-backdrop" id="modal-edit-member">
    <div class="modal" style="max-width:580px;">
        <div class="modal-header">
            <div class="modal-title">Edit Anggota</div>
            <button class="modal-close" onclick="closeModal('modal-edit-member')"><i class="fas fa-times"></i></button>
        </div>
        <form id="form-edit-member" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:13px;">
                    <div style="grid-column:1/-1;" class="form-group"><label class="form-label">Nama *</label><input class="form-input" type="text" name="name" id="em-name" required></div>
                    <div class="form-group"><label class="form-label">Jenis Kelamin *</label><select class="form-select" name="gender" id="em-gender"><option value="male">Laki-laki</option><option value="female">Perempuan</option></select></div>
                    <div class="form-group"><label class="form-label">Pekerjaan</label><input class="form-input" type="text" name="occupation" id="em-occupation"></div>
                    <div class="form-group"><label class="form-label">Tanggal Lahir</label><input class="form-input" type="date" name="birth_date" id="em-birth_date"></div>
                    <div class="form-group"><label class="form-label">Tempat Lahir</label><input class="form-input" type="text" name="birth_place" id="em-birth_place"></div>
                    <div class="form-group"><label class="form-label">Telepon</label><input class="form-input" type="text" name="phone" id="em-phone"></div>
                    <div class="form-group"><label class="form-label">Email</label><input class="form-input" type="email" name="email" id="em-email"></div>
                    <div style="grid-column:1/-1;" class="form-group"><label class="form-label">Alamat</label><input class="form-input" type="text" name="address" id="em-address"></div>
                    <div style="grid-column:1/-1;" class="form-group"><label class="form-label">Biografi</label><textarea class="form-textarea" name="bio" id="em-bio" rows="2"></textarea></div>
                    <div style="grid-column:1/-1;" class="form-group"><label class="form-label">Ganti Foto</label><input class="form-file" type="file" name="photo" accept="image/*"><div class="form-hint">Kosongkan jika tidak ingin ganti</div></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-edit-member')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Add / Edit Relation (shared modal) --}}
<div class="modal-backdrop" id="modal-relation">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title" id="modal-relation-title">Tambah Relasi</div>
            <button class="modal-close" onclick="closeModal('modal-relation')"><i class="fas fa-times"></i></button>
        </div>
        <form id="form-relation">
            @csrf
            {{-- hidden: set when editing --}}
            <input type="hidden" id="rel-edit-id" value="">
            <div class="modal-body">
                <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:9px;padding:10px 14px;margin-bottom:14px;font-size:0.82rem;color:#1d4ed8;" id="rel-info-box">
                    <i class="fas fa-info-circle"></i> Klik garis pada diagram untuk edit atau hapus relasi.
                </div>

                <div class="form-group">
                    <label class="form-label">Tipe Relasi *</label>
                    <select class="form-select" id="rel-type" required onchange="onRelTypeChange()">
                        <option value="parent">Orang Tua → Anak</option>
                        <option value="spouse">Pasangan / Suami-Istri</option>
                        <option value="sibling">Saudara</option>
                    </select>
                </div>

                {{-- Parent mode --}}
                <div id="rel-parent-fields">
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:9px;padding:9px 13px;margin-bottom:12px;font-size:0.8rem;color:#15803d;">
                        <i class="fas fa-lightbulb"></i>
                        Pilih <strong>anak</strong>, lalu pilih <strong>pasangan orang tua</strong> (suami+istri otomatis terhubung keduanya ke anak).
                        Atau pilih orang tua tunggal saja.
                    </div>
                    <div class="form-group">
                        <label class="form-label">Anak *</label>
                        <select class="form-select" id="rel-child" required><option value="">-- Pilih anak --</option></select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Orang Tua *</label>
                        <select class="form-select" id="rel-parent-couple" required onchange="onParentCoupleChange()">
                            <option value="">-- Pilih orang tua --</option>
                        </select>
                        <div class="form-hint" id="rel-parent-hint"></div>
                    </div>
                </div>

                {{-- Spouse / Sibling mode --}}
                <div id="rel-pair-fields" style="display:none;">
                    <div class="form-group">
                        <label class="form-label" id="rel-from-label">Anggota 1 *</label>
                        <select class="form-select" id="rel-from" required><option value="">-- Pilih --</option></select>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" id="rel-to-label">Anggota 2 *</label>
                        <select class="form-select" id="rel-to" required><option value="">-- Pilih --</option></select>
                    </div>
                </div>

                {{-- Validation warning shown live --}}
                <div id="rel-validation-warning" style="display:none;margin-top:12px;background:#fef2f2;border:1px solid #fecaca;border-radius:9px;padding:9px 13px;font-size:0.82rem;color:#b91c1c;">
                    <i class="fas fa-exclamation-circle"></i> <span id="rel-validation-msg"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-relation')">Batal</button>
                <button type="submit" class="btn btn-primary" id="rel-submit-btn">
                    <i class="fas fa-link"></i> Tambah Relasi
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const SILSILAH_ID = {{ $silsilah->id }};
const BASE_URL    = '{{ url("/app/silsilah/".$silsilah->id) }}';
const CSRF        = document.querySelector('meta[name=csrf-token]').content;

let nodes=[], edges=[], scale=1, panX=60, panY=60;
let isPanning=false, startPX=0, startPY=0;
const canvas    = document.getElementById('tree-canvas');
const container = document.getElementById('tree-container');
const svgEl     = document.getElementById('edges-svg');

// ── Load ──────────────────────────────────────────────────────────
async function loadTree(){
    const res  = await fetch(`${BASE_URL}/tree-data`);
    const data = await res.json();
    nodes = data.nodes; edges = data.edges;
    autoLayoutIfNeeded();
    renderAll();
    if(nodes.length) fitToScreen(); else document.getElementById('empty-tree').style.display='flex';
}

// Auto-layout: if all nodes are at 0,0 or within a 20px cluster, spread them out smartly
function autoLayoutIfNeeded(){
    if(!nodes.length) return;
    const xs = nodes.map(n=>n.pos_x||0);
    const ys = nodes.map(n=>n.pos_y||0);
    const spreadX = Math.max(...xs) - Math.min(...xs);
    const spreadY = Math.max(...ys) - Math.min(...ys);
    // If everything is bunched within 20px, do a full auto-layout
    if(spreadX < 20 && spreadY < 20) applyAutoLayout();
}

function applyAutoLayout(){
    // BFS from roots, assign generation-based positions
    const childrenOf={}, parentsOf={}, spousesOf={};
    edges.forEach(e=>{
        if(e.relation_type==='parent'){
            if(!childrenOf[e.from]) childrenOf[e.from]=[];
            if(!parentsOf[e.to])   parentsOf[e.to]=[];
            childrenOf[e.from].push(e.to);
            parentsOf[e.to].push(e.from);
        } else if(e.relation_type==='spouse'){
            if(!spousesOf[e.from]) spousesOf[e.from]=[];
            if(!spousesOf[e.to])   spousesOf[e.to]=[];
            spousesOf[e.from].push(e.to);
            spousesOf[e.to].push(e.from);
        }
    });

    // Assign generations via BFS
    const gen={}, visited=new Set();
    const roots=nodes.filter(n=>!parentsOf[n.id]||parentsOf[n.id].length===0).map(n=>n.id);
    const queue=(roots.length?roots:[nodes[0].id]).map(id=>({id,g:0}));
    while(queue.length){
        const {id,g}=queue.shift();
        if(visited.has(id)){gen[id]=Math.max(gen[id]??0,g);continue;}
        visited.add(id); gen[id]=g;
        // Also place spouses in same generation
        (spousesOf[id]||[]).forEach(sid=>{
            if(!visited.has(sid)){visited.add(sid);gen[sid]=g;queue.push({id:sid,g});}
        });
        (childrenOf[id]||[]).forEach(cid=>{
            if(!visited.has(cid)) queue.push({id:cid,g:g+1});
        });
    }
    nodes.forEach(n=>{if(gen[n.id]===undefined) gen[n.id]=0;});

    // Group by gen, count per gen
    const byGen={};
    nodes.forEach(n=>{ const g=gen[n.id]; if(!byGen[g]) byGen[g]=[]; byGen[g].push(n); });

    const NODE_W=168, NODE_H=200, GEN_GAP=220;
    Object.entries(byGen).forEach(([g,grp])=>{
        const totalW = grp.length * NODE_W;
        grp.forEach((n,i)=>{
            n.pos_x = 60 + i * NODE_W + (grp.length===1 ? 200 : 0);
            n.pos_y = 60 + parseInt(g) * GEN_GAP;
        });
    });

    // Center each gen row around x=500 (approx middle of screen)
    Object.values(byGen).forEach(grp=>{
        const totalW = grp.length * NODE_W;
        const offsetX = Math.max(60, 500 - totalW/2);
        grp.forEach((n,i)=>{ n.pos_x = offsetX + i * NODE_W; });
    });
}

function renderAll(){
    container.innerHTML=''; svgEl.innerHTML='';
    document.getElementById('member-count-display').textContent = nodes.length+' anggota';
    document.getElementById('empty-tree').style.display = nodes.length===0 ? 'flex' : 'none';
    populateRelSelects();
    nodes.forEach(n=>renderNode(n));
    renderEdges();
}

// ── Populate dropdowns ────────────────────────────────────────────
function populateRelSelects(){
    // child dropdown — all members
    ['rel-child','rel-from','rel-to'].forEach(id=>{
        const s=document.getElementById(id); if(!s) return;
        const v=s.value;
        s.innerHTML='<option value="">-- Pilih --</option>';
        nodes.forEach(n=>{ const o=document.createElement('option'); o.value=n.id; o.textContent=n.name+(n.gender==='male'?' (L)':' (P)'); s.appendChild(o); });
        s.value=v;
    });
    // Parent couple dropdown — build smart options
    buildParentCoupleOptions();
}

// Build the parent-couple select:
// Shows individual members AND existing couples as one combined option
function buildParentCoupleOptions(selectedVal){
    const s = document.getElementById('rel-parent-couple'); if(!s) return;
    s.innerHTML = '<option value="">-- Pilih orang tua --</option>';

    // Find all spouse pairs
    const paired = new Set();
    const coupleOptions = [];
    edges.filter(e=>e.relation_type==='spouse').forEach(e=>{
        const key = [Math.min(e.from,e.to), Math.max(e.from,e.to)].join('-');
        if(paired.has(key)) return;
        paired.add(key);
        const a=nodes.find(n=>n.id===e.from), b=nodes.find(n=>n.id===e.to);
        if(!a||!b) return;
        // Make sure it's male-female (prevent same-gender couple errors)
        if(a.gender===b.gender) return;
        const male   = a.gender==='male'?a:b;
        const female = a.gender==='female'?a:b;
        coupleOptions.push({ value:`couple:${male.id}:${female.id}`, label:`💑 ${male.name} & ${female.name}`, ids:[male.id,female.id] });
        paired.add(String(a.id)); paired.add(String(b.id));
    });

    // Add couple options first
    if(coupleOptions.length){
        const g=document.createElement('optgroup'); g.label='Pasangan Suami-Istri';
        coupleOptions.forEach(c=>{ const o=document.createElement('option'); o.value=c.value; o.textContent=c.label; g.appendChild(o); });
        s.appendChild(g);
    }

    // Single members (not in a couple) — or all singles if no couples
    const inCouple = new Set(coupleOptions.flatMap(c=>c.ids));
    const singles = nodes.filter(n=>!inCouple.has(n.id));
    if(singles.length){
        const g=document.createElement('optgroup'); g.label='Anggota Lainnya (orang tua tunggal)';
        singles.forEach(n=>{ const o=document.createElement('option'); o.value=`single:${n.id}`; o.textContent=n.name+(n.gender==='male'?' (L)':' (P)'); g.appendChild(o); });
        s.appendChild(g);
    }

    if(selectedVal) s.value=selectedVal;
}

function onParentCoupleChange(){
    const val=document.getElementById('rel-parent-couple').value;
    const hint=document.getElementById('rel-parent-hint');
    if(val.startsWith('couple:')){
        const [,a,b]=val.split(':');
        const na=nodes.find(n=>n.id===parseInt(a)), nb=nodes.find(n=>n.id===parseInt(b));
        hint.textContent=`✓ Akan membuat 2 relasi: ${na?.name} → anak dan ${nb?.name} → anak`;
        hint.style.color='#15803d';
    } else if(val.startsWith('single:')){
        hint.textContent='Hanya 1 relasi orang tua tunggal yang akan dibuat.';
        hint.style.color='#64748b';
    } else {
        hint.textContent='';
    }
    runRelValidation();
}

function onRelTypeChange(){
    const t=document.getElementById('rel-type').value;
    const isParent=(t==='parent');
    document.getElementById('rel-parent-fields').style.display=isParent?'':'none';
    document.getElementById('rel-pair-fields').style.display=isParent?'none':'';
    document.getElementById('rel-child').required=isParent;
    document.getElementById('rel-parent-couple').required=isParent;
    document.getElementById('rel-from').required=!isParent;
    document.getElementById('rel-to').required=!isParent;
    const lbl=document.getElementById('rel-from-label'),lbl2=document.getElementById('rel-to-label');
    if(t==='spouse'){lbl.textContent='Pasangan 1 *';lbl2.textContent='Pasangan 2 *';}
    else{lbl.textContent='Dari Anggota *';lbl2.textContent='Ke Anggota *';}
    document.getElementById('rel-validation-warning').style.display='none';
}

// ── Frontend validation ────────────────────────────────────────────
// Runs on select change to show warnings before submit
function runRelValidation(){
    const type=document.getElementById('rel-type').value;
    const warn=document.getElementById('rel-validation-warning');
    const msg =document.getElementById('rel-validation-msg');
    const editId=parseInt(document.getElementById('rel-edit-id').value)||0;

    let problem='';

    if(type==='parent'){
        const childId=parseInt(document.getElementById('rel-child').value)||0;
        const coupleVal=document.getElementById('rel-parent-couple').value;
        if(!childId||!coupleVal){ warn.style.display='none'; return; }

        let parentIds=[];
        if(coupleVal.startsWith('couple:')){ const [,a,b]=coupleVal.split(':'); parentIds=[parseInt(a),parseInt(b)]; }
        else if(coupleVal.startsWith('single:')){ parentIds=[parseInt(coupleVal.split(':')[1])]; }

        // Check if child === parent
        if(parentIds.includes(childId)){ problem='Anak dan orang tua tidak boleh sama.'; }

        // Check existing parents of this child (excluding current edit)
        if(!problem){
            const existingParentRels=edges.filter(e=>e.relation_type==='parent'&&e.to===childId&&e.id!==editId);
            const existingParentIds=existingParentRels.map(e=>e.from);
            // How many slots remain?
            const slotsUsed=existingParentIds.length;
            const newParents=parentIds.filter(pid=>!existingParentIds.includes(pid));
            const dupParents=parentIds.filter(pid=>existingParentIds.includes(pid));

            if(dupParents.length>0){
                const names=dupParents.map(pid=>nodes.find(n=>n.id===pid)?.name||'?').join(', ');
                problem=`Relasi orang tua ini sudah ada: ${names}.`;
            } else if(slotsUsed+newParents.length>2){
                problem=`Anggota ini sudah memiliki ${slotsUsed} orang tua. Maksimal 2 orang tua.`;
            }
        }
    }

    if(type==='spouse'){
        const fromId=parseInt(document.getElementById('rel-from').value)||0;
        const toId  =parseInt(document.getElementById('rel-to').value)||0;
        if(!fromId||!toId){ warn.style.display='none'; return; }
        if(fromId===toId){ problem='Tidak bisa memilih orang yang sama.'; }

        if(!problem){
            const fromNode=nodes.find(n=>n.id===fromId), toNode=nodes.find(n=>n.id===toId);
            // Same gender check
            if(fromNode&&toNode&&fromNode.gender===toNode.gender){
                problem=`Keduanya berjenis kelamin ${fromNode.gender==='male'?'laki-laki':'perempuan'}. Pasangan harus laki-laki dan perempuan.`;
            }
        }
        if(!problem){
            // Exact pair already exists?
            const exists=edges.find(e=>e.relation_type==='spouse'&&e.id!==editId&&
                ((e.from===fromId&&e.to===toId)||(e.from===toId&&e.to===fromId)));
            if(exists) problem='Keduanya sudah terdaftar sebagai pasangan.';
        }
        if(!problem){
            // Either already has a different spouse?
            const fromSpouse=edges.find(e=>e.relation_type==='spouse'&&e.id!==editId&&(e.from===fromId||e.to===fromId));
            const toSpouse  =edges.find(e=>e.relation_type==='spouse'&&e.id!==editId&&(e.from===toId||e.to===toId));
            const fromName=nodes.find(n=>n.id===fromId)?.name, toName=nodes.find(n=>n.id===toId)?.name;
            if(fromSpouse) problem=`${fromName} sudah memiliki pasangan. Hapus relasi pasangan lama terlebih dahulu, atau lanjut untuk mengganti.`;
            else if(toSpouse) problem=`${toName} sudah memiliki pasangan. Hapus relasi pasangan lama terlebih dahulu, atau lanjut untuk mengganti.`;
        }
    }

    if(type==='sibling'){
        const fromId=parseInt(document.getElementById('rel-from').value)||0;
        const toId  =parseInt(document.getElementById('rel-to').value)||0;
        if(!fromId||!toId){ warn.style.display='none'; return; }
        if(fromId===toId){ problem='Tidak bisa memilih orang yang sama.'; }
        if(!problem){
            const exists=edges.find(e=>e.relation_type==='sibling'&&e.id!==editId&&
                ((e.from===fromId&&e.to===toId)||(e.from===toId&&e.to===fromId)));
            if(exists) problem='Keduanya sudah terdaftar sebagai saudara.';
        }
    }

    if(problem){
        msg.textContent=problem;
        warn.style.display='';
    } else {
        warn.style.display='none';
    }
}

// Attach live validation to pair dropdowns
['rel-child','rel-from','rel-to'].forEach(id=>{
    document.getElementById(id)?.addEventListener('change', runRelValidation);
});

// ── Render node ────────────────────────────────────────────────────
function renderNode(n){
    const d=document.createElement('div');
    d.className=`family-node ${n.gender}`; d.id=`node-${n.id}`;
    d.style.cssText=`left:${n.pos_x}px;top:${n.pos_y}px;`;
    const bg = n.gender==='female'?'linear-gradient(135deg,#fce7f3,#fbcfe8)':'linear-gradient(135deg,#dbeafe,#bfdbfe)';
    const em = n.gender==='female'?'👩':'👨';
    const ph = n.photo
        ? `<img class="node-photo" src="${n.photo}" alt="${n.name}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">`
        + `<div class="node-photo-placeholder" style="display:none;background:${bg};">${em}</div>`
        : `<div class="node-photo-placeholder" style="background:${bg};">${em}</div>`;
    d.innerHTML=`${ph}
        <div class="node-name">${n.name}</div>
        ${n.occupation?`<div class="node-sub">${n.occupation}</div>`:''}
        <div class="node-actions">
            <button class="node-btn node-btn-edit"  onclick="openEditMember(${n.id})" title="Edit"><i class="fas fa-edit"></i></button>
            <button class="node-btn node-btn-delete" onclick="deleteMember(${n.id},'${n.name.replace(/'/g,"\\'")}',event)" title="Hapus"><i class="fas fa-trash"></i></button>
        </div>`;
    makeDraggable(d, n);
    container.appendChild(d);
}

// ── Render edges ───────────────────────────────────────────────────
function renderEdges(){
    svgEl.innerHTML='';
    edges.forEach(e=>{
        const fn=nodes.find(n=>n.id===e.from), tn=nodes.find(n=>n.id===e.to);
        if(!fn||!tn) return;
        const x1=fn.pos_x+74, y1=fn.pos_y+90, x2=tn.pos_x+74, y2=tn.pos_y;
        const my=(y1+y2)/2;
        const d=`M${x1},${y1} C${x1},${my} ${x2},${my} ${x2},${y2}`;

        // Wrap in a <g> for group hover
        const g=document.createElementNS('http://www.w3.org/2000/svg','g');
        g.setAttribute('class','edge-group');

        const path=document.createElementNS('http://www.w3.org/2000/svg','path');
        path.setAttribute('d',d);
        path.setAttribute('class',`edge-line edge-${e.relation_type}`);

        // Invisible hit area for easier clicking
        const hit=document.createElementNS('http://www.w3.org/2000/svg','path');
        hit.setAttribute('d',d);
        hit.setAttribute('class','edge-hit');
        hit.addEventListener('click', ev=>{ ev.stopPropagation(); showEdgeTooltip(e, ev); });

        g.appendChild(path);
        g.appendChild(hit);
        svgEl.appendChild(g);
    });
}

// ── Edge tooltip ───────────────────────────────────────────────────
let activeEdge = null;
const tooltip  = document.getElementById('edge-tooltip');

function showEdgeTooltip(edge, ev){
    activeEdge = edge;
    const fn=nodes.find(n=>n.id===edge.from), tn=nodes.find(n=>n.id===edge.to);
    const typeLabel={parent:'Orang Tua → Anak',spouse:'Pasangan',sibling:'Saudara'}[edge.relation_type];
    document.getElementById('edge-tooltip-header').textContent=`${typeLabel}: ${fn?.name} ↔ ${tn?.name}`;
    tooltip.style.left=(ev.clientX+8)+'px';
    tooltip.style.top =(ev.clientY-10)+'px';
    tooltip.classList.add('show');
}

// Hide tooltip on outside click
document.addEventListener('click', e=>{
    if(!tooltip.contains(e.target)) tooltip.classList.remove('show');
});

function editRelationFromTooltip(){
    tooltip.classList.remove('show');
    if(!activeEdge) return;
    openEditRelModal(activeEdge);
}
function deleteRelationFromTooltip(){
    tooltip.classList.remove('show');
    if(!activeEdge) return;
    deleteRelation(activeEdge.id);
}

// ── Drag Node ─────────────────────────────────────────────────────
function makeDraggable(el, nd){
    let dragging=false, ox=0, oy=0;
    el.addEventListener('mousedown',e=>{
        if(e.target.closest('.node-actions')) return;
        e.stopPropagation(); dragging=true; el.classList.add('dragging');
        ox=(e.clientX-panX)/scale - parseFloat(el.style.left);
        oy=(e.clientY-panY)/scale - parseFloat(el.style.top);
    });
    document.addEventListener('mousemove',e=>{
        if(!dragging) return;
        nd.pos_x=(e.clientX-panX)/scale-ox;
        nd.pos_y=(e.clientY-panY)/scale-oy;
        el.style.left=nd.pos_x+'px'; el.style.top=nd.pos_y+'px';
        renderEdges();
    });
    document.addEventListener('mouseup',()=>{ if(dragging){ dragging=false; el.classList.remove('dragging'); savePos(nd.id,nd.pos_x,nd.pos_y); }});
}
async function savePos(id,x,y){
    await fetch(`${BASE_URL}/member/${id}/position`,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify({x,y})});
}

// ── Pan Canvas ────────────────────────────────────────────────────
canvas.addEventListener('mousedown',e=>{ if(e.target===canvas||e.target===svgEl){ isPanning=true; startPX=e.clientX-panX; startPY=e.clientY-panY; }});
document.addEventListener('mousemove',e=>{ if(!isPanning) return; panX=e.clientX-startPX; panY=e.clientY-startPY; applyTransform(); });
document.addEventListener('mouseup',()=>{ isPanning=false; });
canvas.addEventListener('wheel',e=>{ e.preventDefault(); zoom(e.deltaY<0?0.1:-0.1); },{passive:false});

function zoom(d){ scale=Math.max(0.2,Math.min(2.5,scale+d)); document.getElementById('zoom-pct').textContent=Math.round(scale*100)+'%'; applyTransform(); }
function applyTransform(){ container.style.transform=`translate(${panX}px,${panY}px) scale(${scale})`; svgEl.style.transform=`translate(${panX}px,${panY}px) scale(${scale})`; }
function fitToScreen(){
    if(!nodes.length){ panX=80;panY=80;scale=1;applyTransform();return; }
    const xs=nodes.map(n=>n.pos_x), ys=nodes.map(n=>n.pos_y);
    const minX=Math.min(...xs),maxX=Math.max(...xs)+148,minY=Math.min(...ys),maxY=Math.max(...ys)+160;
    const w=canvas.clientWidth, h=canvas.clientHeight;
    scale=Math.min(0.95,w/(maxX-minX+100),h/(maxY-minY+100));
    panX=(w-(maxX+minX)*scale)/2; panY=(h-(maxY+minY)*scale)/2+10;
    document.getElementById('zoom-pct').textContent=Math.round(scale*100)+'%';
    applyTransform();
}

// ── Add Member ────────────────────────────────────────────────────
document.getElementById('form-add-member').addEventListener('submit',async e=>{
    e.preventDefault();
    const fd=new FormData(e.target);
    try{
        const res=await fetch(`${BASE_URL}/member`,{method:'POST',headers:{'X-CSRF-TOKEN':CSRF},body:fd});
        const d=await res.json();
        if(d.success){
            nodes.push({...d.member,id:parseInt(d.member.id)});
            renderAll(); closeModal('modal-add-member'); e.target.reset();
            Swal.fire({icon:'success',title:'Berhasil!',text:'Anggota ditambahkan.',timer:1800,showConfirmButton:false,toast:true,position:'top-end'});
        }
    }catch(err){ Swal.fire({icon:'error',title:'Gagal!',text:'Terjadi kesalahan.',timer:2500,showConfirmButton:false}); }
});

// ── Edit Member ───────────────────────────────────────────────────
function openEditMember(id){
    const n=nodes.find(n=>n.id===id); if(!n) return;
    document.getElementById('em-name').value=n.name||'';
    document.getElementById('em-gender').value=n.gender||'male';
    document.getElementById('em-occupation').value=n.occupation||'';
    document.getElementById('em-birth_date').value=n.birth_date?n.birth_date.split('/').reverse().join('-'):'';
    document.getElementById('em-birth_place').value=n.birth_place||'';
    document.getElementById('em-phone').value=n.phone||'';
    document.getElementById('em-email').value=n.email||'';
    document.getElementById('em-address').value=n.address||'';
    document.getElementById('em-bio').value=n.bio||'';
    document.getElementById('form-edit-member').dataset.memberId=id;
    openModal('modal-edit-member');
}
document.getElementById('form-edit-member').addEventListener('submit',async e=>{
    e.preventDefault();
    const id=e.target.dataset.memberId;
    const fd=new FormData(e.target);
    try{
        const res=await fetch(`${BASE_URL}/member/${id}/update`,{method:'POST',headers:{'X-CSRF-TOKEN':CSRF},body:fd});
        const d=await res.json();
        if(d.success){
            const idx=nodes.findIndex(n=>n.id==id);
            if(idx!==-1) nodes[idx]={...nodes[idx],...d.member,id:parseInt(id)};
            renderAll(); closeModal('modal-edit-member');
            Swal.fire({icon:'success',title:'Tersimpan!',timer:1800,showConfirmButton:false,toast:true,position:'top-end'});
        }
    }catch(err){ Swal.fire({icon:'error',title:'Gagal!',text:'Terjadi kesalahan.'}); }
});

// ── Delete Member ─────────────────────────────────────────────────
function deleteMember(id,name,e){ e.stopPropagation();
    Swal.fire({title:'Hapus Anggota?',html:`<strong>${name}</strong> akan dihapus beserta relasinya.`,
        icon:'warning',showCancelButton:true,confirmButtonText:'Ya, Hapus!',cancelButtonText:'Batal',confirmButtonColor:'#ef4444',
    }).then(async r=>{
        if(r.isConfirmed){
            const res=await fetch(`${BASE_URL}/member/${id}`,{method:'DELETE',headers:{'X-CSRF-TOKEN':CSRF}});
            const d=await res.json();
            if(d.success){ nodes=nodes.filter(n=>n.id!==id); edges=edges.filter(e=>e.from!==id&&e.to!==id); renderAll();
                Swal.fire({icon:'success',title:'Dihapus!',timer:1600,showConfirmButton:false,toast:true,position:'top-end'}); }
        }
    });
}

// ── Open Add Relation Modal ───────────────────────────────────────
function openAddRelModal(){
    document.getElementById('rel-edit-id').value='';
    document.getElementById('modal-relation-title').textContent='Tambah Relasi';
    document.getElementById('rel-submit-btn').innerHTML='<i class="fas fa-link"></i> Tambah Relasi';
    document.getElementById('rel-info-box').style.display='';
    document.getElementById('rel-type').value='parent';
    document.getElementById('form-relation').reset();
    // Reset hidden edit id explicitly
    document.getElementById('rel-edit-id').value='';
    onRelTypeChange();
    buildParentCoupleOptions();
    document.getElementById('rel-validation-warning').style.display='none';
    openModal('modal-relation');
}

// ── Open Edit Relation Modal ──────────────────────────────────────
function openEditRelModal(edge){
    document.getElementById('rel-edit-id').value=edge.id;
    document.getElementById('modal-relation-title').textContent='Edit Relasi';
    document.getElementById('rel-submit-btn').innerHTML='<i class="fas fa-save"></i> Simpan Perubahan';
    document.getElementById('rel-info-box').style.display='none';

    document.getElementById('rel-type').value=edge.relation_type;
    onRelTypeChange();

    if(edge.relation_type==='parent'){
        // Pre-fill: child = edge.to, parent = edge.from
        buildParentCoupleOptions();
        document.getElementById('rel-child').value=edge.to;
        // Find if from has a spouse
        const spouseEdge=edges.find(e=>e.relation_type==='spouse'&&(e.from===edge.from||e.to===edge.from));
        if(spouseEdge){
            const spouseId=spouseEdge.from===edge.from?spouseEdge.to:spouseEdge.from;
            const male  =nodes.find(n=>n.id===edge.from)?.gender==='male'?edge.from:spouseId;
            const female=nodes.find(n=>n.id===edge.from)?.gender==='female'?edge.from:spouseId;
            document.getElementById('rel-parent-couple').value=`couple:${male}:${female}`;
            onParentCoupleChange();
        } else {
            document.getElementById('rel-parent-couple').value=`single:${edge.from}`;
            onParentCoupleChange();
        }
    } else {
        document.getElementById('rel-from').value=edge.from;
        document.getElementById('rel-to').value=edge.to;
    }
    document.getElementById('rel-validation-warning').style.display='none';
    openModal('modal-relation');
}

// ── Submit Relation (Add or Edit) ─────────────────────────────────
document.getElementById('form-relation').addEventListener('submit', async e=>{
    e.preventDefault();

    // Block if frontend validation shows a problem (except soft-conflict warnings for spouse)
    const warnEl=document.getElementById('rel-validation-warning');
    const warnMsg=document.getElementById('rel-validation-msg').textContent;
    if(warnEl.style.display!=='none'){
        // For spouse conflict (already has different partner), allow with confirm
        const isConflict=warnMsg.includes('sudah memiliki pasangan');
        if(!isConflict){
            Swal.fire({icon:'error',title:'Tidak bisa ditambahkan',html:warnMsg,confirmButtonColor:'#64748b'});
            return;
        }
        // Soft conflict: ask user
        const r=await Swal.fire({
            icon:'warning',title:'Relasi pasangan sudah ada!',
            html:warnMsg+'<br><br>Lanjutkan untuk <strong>mengganti</strong> pasangan lama?',
            showCancelButton:true,confirmButtonText:'Ya, Ganti',cancelButtonText:'Batal',
            confirmButtonColor:'#f59e0b',cancelButtonColor:'#64748b',
        });
        if(!r.isConfirmed) return;
    }

    const type    = document.getElementById('rel-type').value;
    const editId  = document.getElementById('rel-edit-id').value;
    const isEdit  = !!editId;
    let body      = { relation_type: type, force_replace: warnMsg.includes('sudah memiliki pasangan') };

    if(type==='parent'){
        const coupleVal=document.getElementById('rel-parent-couple').value;
        const childId  =document.getElementById('rel-child').value;
        body.member_to_id=childId;
        if(coupleVal.startsWith('couple:')){
            const [,a,b]=coupleVal.split(':');
            body.member_from_id=a;
            body.member_to_id2 =b; // 2nd parent
        } else {
            body.member_from_id=coupleVal.replace('single:','');
        }
    } else {
        body.member_from_id=document.getElementById('rel-from').value;
        body.member_to_id  =document.getElementById('rel-to').value;
    }

    try{
        let url, method;
        if(isEdit){
            // PATCH/PUT to update — we DELETE old + CREATE new via controller
            url=`${BASE_URL}/relation/${editId}/update`;
            method='POST';
        } else {
            url=`${BASE_URL}/relation`;
            method='POST';
        }
        const res=await fetch(url,{method,headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify(body)});
        const d=await res.json();

        if(!d.success && d.duplicate){
            Swal.fire({icon:'error',title:'Relasi sudah ada!',html:d.message,confirmButtonColor:'#64748b'});
            return;
        }
        if(!d.success && d.conflict){
            const r=await Swal.fire({
                icon:'warning',title:'Relasi lain sudah ada!',html:d.message,
                showCancelButton:true,confirmButtonText:'Ya, Ganti',cancelButtonText:'Batal',
                confirmButtonColor:'#f59e0b',cancelButtonColor:'#64748b',
            });
            if(r.isConfirmed){
                (d.existing_ids||[]).forEach(eid=>{ edges=edges.filter(e=>e.id!==parseInt(eid)); });
                body.force_replace=true;
                const res2=await fetch(url,{method,headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},body:JSON.stringify(body)});
                const d2=await res2.json();
                if(d2.success) applyRelResult(d2, editId, isEdit);
            }
            return;
        }
        if(d.success) applyRelResult(d, editId, isEdit);

    }catch(err){
        console.error(err);
        Swal.fire({icon:'error',title:'Gagal!',text:'Terjadi kesalahan server.'});
    }
});

function applyRelResult(d, editId, isEdit){
    if(isEdit){
        // Remove old edge
        edges=edges.filter(e=>e.id!==parseInt(editId));
    }
    const rels=d.relations||[];
    rels.forEach(r=>{
        edges.push({id:r.id,from:parseInt(r.member_from_id),to:parseInt(r.member_to_id),relation_type:r.relation_type});
    });
    renderEdges();
    // Rebuild couple dropdown since spouse status may have changed
    buildParentCoupleOptions();
    closeModal('modal-relation');
    Swal.fire({icon:'success',title:isEdit?'Relasi diperbarui!':'Relasi ditambahkan!',timer:1800,showConfirmButton:false,toast:true,position:'top-end'});
}

// ── Delete Relation ───────────────────────────────────────────────
function deleteRelation(id){
    const edge=edges.find(e=>e.id===id);
    const fn=nodes.find(n=>n.id===edge?.from), tn=nodes.find(n=>n.id===edge?.to);
    const typeLabel={parent:'Orang Tua → Anak',spouse:'Pasangan',sibling:'Saudara'}[edge?.relation_type]||'Relasi';
    Swal.fire({
        title:'Hapus Relasi?',
        html:`Relasi <strong>${typeLabel}</strong> antara <strong>${fn?.name}</strong> dan <strong>${tn?.name}</strong> akan dihapus.`,
        icon:'question',showCancelButton:true,
        confirmButtonText:'Ya, Hapus',cancelButtonText:'Batal',confirmButtonColor:'#ef4444',
    }).then(async r=>{
        if(r.isConfirmed){
            const res=await fetch(`${BASE_URL}/relation/${id}`,{method:'DELETE',headers:{'X-CSRF-TOKEN':CSRF}});
            const d=await res.json();
            if(d.success){ edges=edges.filter(e=>e.id!==id); renderEdges();
                buildParentCoupleOptions();
                Swal.fire({icon:'success',title:'Dihapus!',timer:1400,showConfirmButton:false,toast:true,position:'top-end'}); }
        }
    });
}

// ── Modal helpers ─────────────────────────────────────────────────
function openModal(id){document.getElementById(id).classList.add('open');document.body.style.overflow='hidden';}
function closeModal(id){document.getElementById(id).classList.remove('open');document.body.style.overflow='';}
document.querySelectorAll('.modal-backdrop').forEach(bd=>bd.addEventListener('click',e=>{if(e.target===bd)closeModal(bd.id);}));

loadTree();
onRelTypeChange();
</script>
@endpush
@endsection
