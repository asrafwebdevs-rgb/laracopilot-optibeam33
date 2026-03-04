<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    private function checkSuperAdmin()
    {
        if (!session('auth_user_id') || session('auth_role') !== 'superadmin') {
            return redirect()->route('login')->with('error', 'Access denied.');
        }
        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->checkSuperAdmin()) return $redirect;

        $query = User::where('role', 'admin');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $admins = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('superadmin.admins.index', compact('admins'));
    }

    public function create()
    {
        if ($redirect = $this->checkSuperAdmin()) return $redirect;
        return view('superadmin.admins.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkSuperAdmin()) return $redirect;

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'phone'    => 'nullable|string|max:20',
            'bio'      => 'nullable|string|max:500',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => 'admin',
            'is_active' => $request->boolean('is_active', true),
            'phone'     => $request->phone,
            'bio'       => $request->bio,
        ]);

        return redirect()->route('superadmin.admins.index')->with('success', 'Admin account created successfully.');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkSuperAdmin()) return $redirect;
        $admin = User::where('role', 'admin')->findOrFail($id);
        return view('superadmin.admins.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkSuperAdmin()) return $redirect;

        $admin = User::where('role', 'admin')->findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
            'phone'    => 'nullable|string|max:20',
            'bio'      => 'nullable|string|max:500',
        ]);

        $data = [
            'name'      => $request->name,
            'email'     => $request->email,
            'is_active' => $request->boolean('is_active'),
            'phone'     => $request->phone,
            'bio'       => $request->bio,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->route('superadmin.admins.index')->with('success', 'Admin account updated successfully.');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkSuperAdmin()) return $redirect;

        $admin = User::where('role', 'admin')->findOrFail($id);
        $admin->delete();

        return redirect()->route('superadmin.admins.index')->with('success', 'Admin account deleted successfully.');
    }
}