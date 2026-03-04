<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;

class SuperAdminController extends Controller
{
    private function checkSuperAdmin()
    {
        if (!session('auth_user_id') || session('auth_role') !== 'superadmin') {
            return redirect()->route('login')->with('error', 'Access denied. Super Admin only.');
        }
        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->checkSuperAdmin()) return $redirect;

        $totalUsers      = User::where('role', 'user')->count();
        $totalAdmins     = User::where('role', 'admin')->count();
        $activeUsers     = User::where('role', 'user')->where('is_active', true)->count();
        $inactiveUsers   = User::where('is_active', false)->count();
        $recentUsers     = User::orderBy('created_at', 'desc')->take(8)->get();
        $roleDistribution = [
            'superadmin' => User::where('role', 'superadmin')->count(),
            'admin'      => User::where('role', 'admin')->count(),
            'user'       => User::where('role', 'user')->count(),
        ];

        return view('superadmin.dashboard', compact(
            'totalUsers', 'totalAdmins', 'activeUsers',
            'inactiveUsers', 'recentUsers', 'roleDistribution'
        ));
    }
}