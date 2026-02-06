<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use App\Models\User;
use App\Models\Website;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_websites' => Website::count(),
            'total_themes' => Theme::count(),
            'active_websites' => Website::where('is_active', true)->count(),
        ];

        $recent_websites = Website::with(['user', 'theme'])
            ->latest()
            ->take(5)
            ->get();

        $recent_themes = Theme::with('creator')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_websites', 'recent_themes'));
    }
}
