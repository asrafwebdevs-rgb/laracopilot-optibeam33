<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminDashboardController extends Controller
{
    private function checkAdmin()
    {
        if (!session('auth_user_id') || !in_array(session('auth_role'), ['admin', 'superadmin'])) {
            return redirect()->route('login')->with('error', 'Access denied. Admins only.');
        }
        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $totalUsers    = User::where('role', 'user')->count();
        $activeUsers   = User::where('role', 'user')->where('is_active', true)->count();
        $inactiveUsers = User::where('role', 'user')->where('is_active', false)->count();
        $newThisMonth  = User::where('role', 'user')
                             ->whereMonth('created_at', now()->month)
                             ->count();
        $recentUsers   = User::where('role', 'user')
                             ->orderBy('created_at', 'desc')
                             ->take(6)
                             ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'activeUsers', 'inactiveUsers', 'newThisMonth', 'recentUsers'
        ));
    }
}