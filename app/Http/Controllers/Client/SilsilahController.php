<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Silsilah;
use App\Models\FamilyMember;
use App\Models\FamilyRelation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class SilsilahController extends Controller
{
    private function ownSilsilah(Silsilah $silsilah): void
    {
        if ($silsilah->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function dashboard()
    {
        $silsilahs = Silsilah::where('user_id', Auth::id())
            ->withCount('members')
            ->latest()->get();
        return view('client.dashboard', compact('silsilahs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string',
        ]);
        $silsilah = Silsilah::create(['user_id' => Auth::id(), ...$validated]);
        return redirect()->route('client.silsilah.tree', $silsilah)
            ->with('success', 'Silsilah berhasil dibuat!');
    }

    public function update(Request $request, Silsilah $silsilah)
    {
        $this->ownSilsilah($silsilah);
        $silsilah->update($request->validate(['name' => 'required|string|max:150','description' => 'nullable|string']));
        return back()->with('success', 'Silsilah diperbarui.');
    }

    public function destroy(Silsilah $silsilah)
    {
        $this->ownSilsilah($silsilah);
        $silsilah->delete();
        return redirect()->route('client.dashboard')->with('success', 'Silsilah dihapus.');
    }

    public function tree(Silsilah $silsilah)
    {
        $this->ownSilsilah($silsilah);
        return view('client.silsilah.tree', compact('silsilah'));
    }

    public function getTreeData(Silsilah $silsilah)
    {
        $this->ownSilsilah($silsilah);
        $members   = $silsilah->members()->get();
        $relations = $silsilah->relations()->get();

        $nodes = $members->map(fn($m) => [
            'id' => $m->id, 'name' => $m->name, 'gender' => $m->gender,
            'photo' => $m->photo_url, 'birth_date' => $m->birth_date?->format('d/m/Y'),
            'death_date' => $m->death_date?->format('d/m/Y'), 'occupation' => $m->occupation,
            'bio' => $m->bio, 'birth_place' => $m->birth_place, 'phone' => $m->phone,
            'email' => $m->email, 'address' => $m->address,
            'pos_x' => (float)($m->pos_x ?? 0), 'pos_y' => (float)($m->pos_y ?? 0),
        ]);
        $edges = $relations->map(fn($r) => [
            'id' => $r->id, 'from' => $r->member_from_id,
            'to' => $r->member_to_id, 'relation_type' => $r->relation_type,
        ]);
        return response()->json(['nodes' => $nodes, 'edges' => $edges]);
    }

    public function storeMember(Request $request, Silsilah $silsilah)
    {
        $this->ownSilsilah($silsilah);
        $validated = $request->validate([
            'name'=>'required|string|max:150','gender'=>'required|in:male,female',
            'birth_date'=>'nullable|date','death_date'=>'nullable|date',
            'birth_place'=>'nullable|string|max:100','occupation'=>'nullable|string|max:100',
            'bio'=>'nullable|string','phone'=>'nullable|string|max:20',
            'email'=>'nullable|email|max:100','address'=>'nullable|string|max:255',
            'photo'=>'nullable|image|max:2048',
        ]);
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('photos','public');
        }
        // Stagger new nodes so they don't overlap
        $count = $silsilah->members()->count();
        $validated['pos_x'] = 60 + ($count % 5) * 180;
        $validated['pos_y'] = 60 + floor($count / 5) * 210;

        $member = FamilyMember::create([...$validated,'silsilah_id'=>$silsilah->id,'user_id'=>Auth::id()]);
        $silsilah->updateMemberCount();

        return response()->json(['success'=>true,'member'=>[
            'id'=>$member->id,'name'=>$member->name,'gender'=>$member->gender,
            'photo'=>$member->photo_url,'occupation'=>$member->occupation,
            'birth_date'=>$member->birth_date?->format('d/m/Y'),'birth_place'=>$member->birth_place,
            'phone'=>$member->phone,'email'=>$member->email,'address'=>$member->address,
            'bio'=>$member->bio,'death_date'=>$member->death_date?->format('d/m/Y'),
            'pos_x'=>$member->pos_x,'pos_y'=>$member->pos_y,
        ]]);
    }

    public function updateMember(Request $request, Silsilah $silsilah, FamilyMember $member)
    {
        $this->ownSilsilah($silsilah);
        $validated = $request->validate([
            'name'=>'required|string|max:150','gender'=>'required|in:male,female',
            'birth_date'=>'nullable|date','death_date'=>'nullable|date',
            'birth_place'=>'nullable|string|max:100','occupation'=>'nullable|string|max:100',
            'bio'=>'nullable|string','phone'=>'nullable|string|max:20',
            'email'=>'nullable|email|max:100','address'=>'nullable|string|max:255',
            'photo'=>'nullable|image|max:2048',
        ]);
        if ($request->hasFile('photo')) {
            if ($member->photo) Storage::disk('public')->delete($member->photo);
            $validated['photo'] = $request->file('photo')->store('photos','public');
        }
        $member->update($validated);
        return response()->json(['success'=>true,'member'=>[
            'id'=>$member->id,'name'=>$member->name,'gender'=>$member->gender,
            'photo'=>$member->photo_url,'occupation'=>$member->occupation,
            'birth_date'=>$member->birth_date?->format('d/m/Y'),'birth_place'=>$member->birth_place,
            'phone'=>$member->phone,'email'=>$member->email,'address'=>$member->address,
            'bio'=>$member->bio,'death_date'=>$member->death_date?->format('d/m/Y'),
        ]]);
    }

    public function destroyMember(Silsilah $silsilah, FamilyMember $member)
    {
        $this->ownSilsilah($silsilah);
        if ($member->photo) Storage::disk('public')->delete($member->photo);
        FamilyRelation::where('member_from_id',$member->id)->orWhere('member_to_id',$member->id)->delete();
        $member->delete();
        $silsilah->updateMemberCount();
        return response()->json(['success'=>true]);
    }

    public function updatePosition(Request $request, Silsilah $silsilah, FamilyMember $member)
    {
        $this->ownSilsilah($silsilah);
        $member->update(['pos_x'=>$request->x,'pos_y'=>$request->y]);
        return response()->json(['success'=>true]);
    }

    public function storeRelation(Request $request, Silsilah $silsilah)
    {
        $this->ownSilsilah($silsilah);
        $request->validate([
            'member_from_id' => 'required|exists:family_members,id',
            'member_to_id'   => 'required|exists:family_members,id|different:member_from_id',
            'member_to_id2'  => 'nullable|exists:family_members,id',
            'relation_type'  => 'required|in:parent,spouse,sibling',
            'force_replace'  => 'nullable|boolean',
        ]);

        $fromId = (int) $request->member_from_id;
        $toId   = (int) $request->member_to_id;
        $toId2  = $request->filled('member_to_id2') ? (int) $request->member_to_id2 : null;
        $type   = $request->relation_type;
        $force  = $request->boolean('force_replace');

        // ── Helpers ───────────────────────────────────────────────────────
        // Check if exact pair already exists (bidirectional)
        $pairExists = fn(int $a, int $b, string $t) => FamilyRelation::where('silsilah_id', $silsilah->id)
            ->where('relation_type', $t)
            ->where(fn($q) => $q
                ->where(fn($q2) => $q2->where('member_from_id', $a)->where('member_to_id', $b))
                ->orWhere(fn($q2) => $q2->where('member_from_id', $b)->where('member_to_id', $a))
            )->exists();

        // All relations of a given type involving a member
        $memberRels = fn(int $id, string $t) => FamilyRelation::where('silsilah_id', $silsilah->id)
            ->where('relation_type', $t)
            ->where(fn($q) => $q->where('member_from_id', $id)->orWhere('member_to_id', $id))
            ->get();

        // ── TYPE: spouse & sibling ────────────────────────────────────────
        // Rule: each member can only have ONE spouse / ONE sibling group entry per pair.
        // If the exact same pair exists → block entirely (no force needed, truly duplicate).
        // If a DIFFERENT partner exists → warn & offer to replace.
        if (in_array($type, ['spouse', 'sibling'])) {
            // Exact duplicate?
            if ($pairExists($fromId, $toId, $type)) {
                $label = $type === 'spouse' ? 'pasangan' : 'saudara';
                return response()->json([
                    'success'    => false,
                    'duplicate'  => true,
                    'message'    => ucfirst($label) . ' antara kedua anggota ini sudah ada. Relasi tidak ditambahkan.',
                ]);
            }

            // Different existing partner(s)?
            $existingFrom = $memberRels($fromId, $type);
            $existingTo   = $memberRels($toId,   $type);
            $existing     = $existingFrom->merge($existingTo)->unique('id');

            if ($existing->isNotEmpty() && !$force) {
                $label = $type === 'spouse' ? 'pasangan' : 'saudara';
                return response()->json([
                    'success'      => false,
                    'conflict'     => true,
                    'message'      => 'Salah satu anggota sudah memiliki relasi ' . $label . ' dengan anggota lain. Lanjutkan untuk <strong>mengganti</strong> relasi lama, atau batalkan.',
                    'existing_ids' => $existing->pluck('id')->values(),
                ]);
            }

            if ($existing->isNotEmpty() && $force) {
                $existing->each->delete();
            }
        }

        // ── TYPE: parent ──────────────────────────────────────────────────
        // Rule: a child can have at most 2 parents. Each parent→child pair must be unique.
        if ($type === 'parent') {
            // Check exact pair duplicate (parent1 → child)
            if ($pairExists($fromId, $toId, 'parent')) {
                return response()->json([
                    'success'   => false,
                    'duplicate' => true,
                    'message'   => 'Relasi orang tua ini sudah ada. Relasi tidak ditambahkan.',
                ]);
            }
            // Check child already has 2 parents
            $existingParents = FamilyRelation::where('silsilah_id', $silsilah->id)
                ->where('relation_type', 'parent')
                ->where('member_to_id', $toId)
                ->count();
            if ($existingParents >= 2) {
                return response()->json([
                    'success'   => false,
                    'duplicate' => true,
                    'message'   => 'Anggota ini sudah memiliki 2 orang tua. Hapus salah satu relasi orang tua dulu.',
                ]);
            }
        }

        // ── Create relations ──────────────────────────────────────────────
        $created = [];

        $rel1 = FamilyRelation::create([
            'silsilah_id'    => $silsilah->id,
            'member_from_id' => $fromId,
            'member_to_id'   => $toId,
            'relation_type'  => $type,
        ]);
        $created[] = $rel1;

        // Parent type: optional 2nd parent, with same duplicate guards
        if ($type === 'parent' && $toId2 && $toId2 !== $fromId && $toId2 !== $toId) {
            // 2nd parent duplicate check
            if (!$pairExists($toId2, $toId, 'parent')) {
                $existingParents2 = FamilyRelation::where('silsilah_id', $silsilah->id)
                    ->where('relation_type', 'parent')
                    ->where('member_to_id', $toId)
                    ->count();
                if ($existingParents2 < 2) {
                    $rel2 = FamilyRelation::create([
                        'silsilah_id'    => $silsilah->id,
                        'member_from_id' => $toId2,
                        'member_to_id'   => $toId,
                        'relation_type'  => 'parent',
                    ]);
                    $created[] = $rel2;
                }
            }
        }

        return response()->json([
            'success'   => true,
            'relations' => $created,
        ]);
    }

    public function updateRelation(Request $request, Silsilah $silsilah, FamilyRelation $relation)
    {
        $this->ownSilsilah($silsilah);
        // Delete the old relation, then create new one(s) via storeRelation logic
        $relation->delete();
        return $this->storeRelation($request, $silsilah);
    }

    public function destroyRelation(Silsilah $silsilah, FamilyRelation $relation)
    {
        $this->ownSilsilah($silsilah);
        $relation->delete();
        return response()->json(['success'=>true]);
    }

    public function exportPdf(Silsilah $silsilah)
    {
        $this->ownSilsilah($silsilah);
        $members   = $silsilah->members()->get();
        $relations = $silsilah->relations()->with(['memberFrom','memberTo'])->get();
        $pdf = Pdf::loadView('client.silsilah.pdf', compact('silsilah','members','relations'))
            ->setPaper('a4','landscape');
        return $pdf->download('silsilah-'.str()->slug($silsilah->name).'.pdf');
    }
}
