<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserDashboardController extends Controller
{
    private function checkUser()
    {
        if (!session('auth_user_id')) {
            return redirect()->route('login')->with('error', 'Please login to continue.');
        }
        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->checkUser()) return $redirect;
        $user = User::findOrFail(session('auth_user_id'));
        return view('user.dashboard', compact('user'));
    }

    public function profile()
    {
        if ($redirect = $this->checkUser()) return $redirect;
        $user = User::findOrFail(session('auth_user_id'));
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        if ($redirect = $this->checkUser()) return $redirect;

        $user = User::findOrFail(session('auth_user_id'));

        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:20',
            'bio'      => 'nullable|string|max:500',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = [
            'name'  => $request->name,
            'phone' => $request->phone,
            'bio'   => $request->bio,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        session(['auth_user_name' => $user->name]);

        return redirect()->route('user.profile')->with('success', 'Profile updated successfully.');
    }
}