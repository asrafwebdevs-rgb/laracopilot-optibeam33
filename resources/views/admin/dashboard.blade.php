@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('sidebar-color', 'bg-slate-800')
@section('avatar-color', 'bg-blue-500')
@section('page-title', 'Admin Dashboard')

@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white text-sm">
    <i class="fas fa-tachometer-alt w-5"></i><span>Dashboard</span>
</a>
<a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-users w-5"></i><span>Manage Users</span>
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center space-x-4">
        <div class="w-14 h-14 bg-indigo-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-users text-indigo-500 text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Total Users</p>
            <p class="text-3xl font-bold text-gray-800">{{ $totalUsers }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center space-x-4">
        <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-user-check text-green-500 text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Active Users</p>
            <p class="text-3xl font-bold text-gray-800">{{ $activeUsers }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center space-x-4">
        <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-user-times text-red-500 text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Inactive Users</p>
            <p class="text-3xl font-bold text-gray-800">{{ $inactiveUsers }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center space-x-4">
        <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-user-plus text-yellow-500 text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">New This Month</p>
            <p class="text-3xl font-bold text-gray-800">{{ $newThisMonth }}</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between mb-5">
        <h3 class="font-bold text-gray-800">Recent Users</h3>
        <a href="{{ route('admin.users.index') }}" class="text-indigo-600 text-sm hover:underline">View all &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-gray-500 border-b">
                    <th class="pb-3 text-left">Name</th>
                    <th class="pb-3 text-left">Email</th>
                    <th class="pb-3 text-left">Status</th>
                    <th class="pb-3 text-left">Joined</th>
                    <th class="pb-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($recentUsers as $user)
                <tr class="hover:bg-gray-50">
                    <td class="py-3">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-800">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="py-3 text-gray-500">{{ $user->email }}</td>
                    <td class="py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="py-3 text-gray-400">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="py-3 text-right">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="text-blue-600 hover:underline text-xs">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
