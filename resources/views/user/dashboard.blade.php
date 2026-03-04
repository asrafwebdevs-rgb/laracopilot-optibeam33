@extends('layouts.app')

@section('title', 'My Dashboard')
@section('sidebar-color', 'bg-emerald-800')
@section('avatar-color', 'bg-emerald-400')
@section('page-title', 'My Dashboard')

@section('sidebar-links')
<a href="{{ route('user.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white text-sm">
    <i class="fas fa-home w-5"></i><span>Dashboard</span>
</a>
<a href="{{ route('user.profile') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-user-circle w-5"></i><span>My Profile</span>
</a>
@endsection

@section('content')
<div class="max-w-4xl">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl p-8 text-white mb-8">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center text-3xl font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-2xl font-bold">Welcome back, {{ $user->name }}!</h2>
                <p class="text-emerald-100 mt-1">{{ $user->email }}</p>
                <span class="inline-block mt-2 bg-white bg-opacity-20 text-white text-xs px-3 py-1 rounded-full">
                    General User
                </span>
            </div>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-3">
                <i class="fas fa-envelope text-blue-500"></i>
            </div>
            <p class="text-gray-500 text-sm">Email</p>
            <p class="font-semibold text-gray-800 truncate">{{ $user->email }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-3">
                <i class="fas fa-phone text-purple-500"></i>
            </div>
            <p class="text-gray-500 text-sm">Phone</p>
            <p class="font-semibold text-gray-800">{{ $user->phone ?? 'Not provided' }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-3">
                <i class="fas fa-calendar text-green-500"></i>
            </div>
            <p class="text-gray-500 text-sm">Member Since</p>
            <p class="font-semibold text-gray-800">{{ $user->created_at->format('M d, Y') }}</p>
        </div>
    </div>

    <!-- Account Status -->
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-4">Account Overview</h3>
        <div class="space-y-3">
            <div class="flex items-center justify-between py-3 border-b">
                <span class="text-gray-600">Account Status</span>
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <div class="flex items-center justify-between py-3 border-b">
                <span class="text-gray-600">Role</span>
                <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">General User</span>
            </div>
            <div class="flex items-center justify-between py-3">
                <span class="text-gray-600">Bio</span>
                <span class="text-gray-500 text-sm">{{ $user->bio ?: 'No bio set' }}</span>
            </div>
        </div>
        <div class="mt-5">
            <a href="{{ route('user.profile') }}"
               class="inline-flex items-center space-x-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-all">
                <i class="fas fa-edit"></i><span>Edit My Profile</span>
            </a>
        </div>
    </div>
</div>
@endsection
