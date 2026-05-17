<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role','user')->withCount('silsilahs');
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($qb) => $qb->where('name','like',"%$q%")->orWhere('email','like',"%$q%"));
        }
        $users = $query->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load('silsilahs');
        return view('admin.users.show', compact('user'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'=>'required|string|max:100',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6|confirmed',
        ]);
        User::create(['name'=>$validated['name'],'email'=>$validated['email'],
            'password'=>Hash::make($validated['password']),'role'=>'user','is_active'=>true]);
        return back()->with('success','Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'=>'required|string|max:100',
            'email'=>'required|email|unique:users,email,'.$user->id,
            'phone'=>'nullable|string|max:20',
        ]);
        if ($request->filled('password')) {
            $request->validate(['password'=>'min:6|confirmed']);
            $validated['password'] = Hash::make($request->password);
        }
        $user->update($validated);
        return back()->with('success','Data pengguna diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success','Pengguna berhasil dihapus.');
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active'=>!$user->is_active]);
        return response()->json(['success'=>true,'is_active'=>$user->is_active]);
    }

    public function exportPdf()
    {
        $users = User::where('role','user')->withCount('silsilahs')->latest()->get();
        $pdf = Pdf::loadView('admin.users.pdf',compact('users'))->setPaper('a4','landscape');
        return $pdf->download('laporan-user-silsilahku.pdf');
    }

    public function adminAccounts()
    {
        $admins = User::where('role','admin')->latest()->get();
        return view('admin.accounts.index', compact('admins'));
    }

    public function storeAdmin(Request $request)
    {
        $validated = $request->validate([
            'name'=>'required|string|max:100',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6|confirmed',
        ]);
        User::create(['name'=>$validated['name'],'email'=>$validated['email'],
            'password'=>Hash::make($validated['password']),'role'=>'admin']);
        return back()->with('success','Admin berhasil ditambahkan.');
    }

    public function updateAdmin(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'=>'required|string|max:100',
            'email'=>'required|email|unique:users,email,'.$user->id,
        ]);
        if ($request->filled('password')) {
            $request->validate(['password'=>'min:6|confirmed']);
            $validated['password'] = Hash::make($request->password);
        }
        $user->update($validated);
        return back()->with('success','Data admin diperbarui.');
    }

    public function destroyAdmin(User $user)
    {
        if ($user->id === auth()->id()) return back()->with('error','Tidak bisa hapus akun sendiri.');
        $user->delete();
        return back()->with('success','Admin berhasil dihapus.');
    }
}
