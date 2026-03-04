@extends('layouts.app')

@section('title', 'Login — MultiAuth Panel')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 flex items-center justify-center p-4">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 gap-0 shadow-2xl rounded-2xl overflow-hidden">

        <!-- Left Panel -->
        <div class="bg-gradient-to-br from-indigo-700 to-purple-800 p-10 text-white flex flex-col justify-between">
            <div>
                <div class="flex items-center space-x-3 mb-10">
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-shield-alt text-2xl"></i>
                    </div>
                    <span class="text-2xl font-bold">MultiAuth Panel</span>
                </div>
                <h2 class="text-3xl font-bold mb-4">Welcome Back!</h2>
                <p class="text-indigo-200 mb-8">Secure multi-role authentication system for managing Super Admins, Admins, and Users from a single platform.</p>
            </div>

            <!-- Demo Credentials -->
            <div class="space-y-3">
                <p class="text-indigo-300 text-xs uppercase font-semibold tracking-wider mb-3">Test Credentials</p>

                <div class="bg-white bg-opacity-10 rounded-xl p-4 border border-white border-opacity-20">
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="w-5 h-5 bg-red-400 rounded-full flex items-center justify-center text-xs"><i class="fas fa-crown"></i></span>
                        <span class="font-semibold text-sm">Super Admin</span>
                    </div>
                    <p class="text-indigo-200 text-xs">Email: <span class="font-mono text-white">superadmin@admin.com</span></p>
                    <p class="text-indigo-200 text-xs">Pass: <span class="font-mono text-white">superadmin123</span></p>
                </div>

                <div class="bg-white bg-opacity-10 rounded-xl p-4 border border-white border-opacity-20">
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="w-5 h-5 bg-blue-400 rounded-full flex items-center justify-center text-xs"><i class="fas fa-user-shield"></i></span>
                        <span class="font-semibold text-sm">Admin</span>
                    </div>
                    <p class="text-indigo-200 text-xs">Email: <span class="font-mono text-white">alice@admin.com</span></p>
                    <p class="text-indigo-200 text-xs">Pass: <span class="font-mono text-white">admin123</span></p>
                </div>

                <div class="bg-white bg-opacity-10 rounded-xl p-4 border border-white border-opacity-20">
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="w-5 h-5 bg-green-400 rounded-full flex items-center justify-center text-xs"><i class="fas fa-user"></i></span>
                        <span class="font-semibold text-sm">General User</span>
                    </div>
                    <p class="text-indigo-200 text-xs">Email: <span class="font-mono text-white">frank@user.com</span></p>
                    <p class="text-indigo-200 text-xs">Pass: <span class="font-mono text-white">user123</span></p>
                </div>
            </div>
        </div>

        <!-- Right Panel (Form) -->
        <div class="bg-white p-10 flex flex-col justify-center">
            <h3 class="text-2xl font-bold text-gray-800 mb-2">Sign In</h3>
            <p class="text-gray-500 mb-8">Enter your credentials to access your dashboard.</p>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full border rounded-lg py-3 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('email') border-red-400 @enderror"
                               placeholder="you@example.com" required>
                    </div>
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password"
                               class="w-full border rounded-lg py-3 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('password') border-red-400 @enderror"
                               placeholder="••••••••" required>
                    </div>
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white py-3 rounded-lg font-semibold text-sm transition-all shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-indigo-600 hover:underline font-medium">Register here</a>
            </p>
        </div>
    </div>
</div>
@endsection
