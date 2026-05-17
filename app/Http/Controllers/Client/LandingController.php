<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Silsilah;
use App\Models\FamilyMember;
use App\Models\Testimonial;

class LandingController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'   => User::where('role', 'user')->count(),
            'total_families'=> Silsilah::count(),
            'total_members' => FamilyMember::count(),
        ];

        $testimonials = Testimonial::where('is_active', true)->get();

        return view('landing', compact('stats', 'testimonials'));
    }
}
