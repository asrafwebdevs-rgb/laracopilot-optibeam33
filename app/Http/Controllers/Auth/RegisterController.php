<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class RegisterController extends Controller
{
    public function showRegister()
    {
        if (session('auth_user_id')) {
            return redirect()->route('user.dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'phone'    => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
            'is_active'=> true,
            'phone'    => $request->phone,
        ]);

        Session::put([
            'auth_user_id'    => $user->id,
            'auth_user_name'  => $user->name,
            'auth_user_email' => $user->email,
            'auth_role'       => $user->role,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Account created successfully! Welcome aboard.');
    }
}