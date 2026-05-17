<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Silsilah;
use App\Models\FamilyMember;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'     => User::where('role', 'user')->count(),
            'total_silsilahs' => Silsilah::count(),
            'total_members'   => FamilyMember::count(),
            'active_users'    => User::where('role', 'user')->where('is_active', true)->count(),
        ];

        $recent_users = User::where('role', 'user')
            ->withCount('silsilahs')
            ->latest()
            ->take(6)
            ->get();

        $recent_silsilahs = Silsilah::with('user')
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_silsilahs'));
    }
}
