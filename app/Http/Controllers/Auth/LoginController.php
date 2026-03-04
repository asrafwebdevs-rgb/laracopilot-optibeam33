<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (session('auth_user_id')) {
            return $this->redirectByRole(session('auth_role'));
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }

        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Your account has been deactivated. Please contact support.'])->withInput();
        }

        Session::put([
            'auth_user_id'   => $user->id,
            'auth_user_name' => $user->name,
            'auth_user_email'=> $user->email,
            'auth_role'      => $user->role,
        ]);

        return $this->redirectByRole($user->role);
    }

    public function logout()
    {
        Session::forget(['auth_user_id', 'auth_user_name', 'auth_user_email', 'auth_role']);
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }

    private function redirectByRole(string $role)
    {
        return match($role) {
            'superadmin' => redirect()->route('superadmin.dashboard'),
            'admin'      => redirect()->route('admin.dashboard'),
            default      => redirect()->route('user.dashboard'),
        };
    }
}