@extends('layouts.app')

@section('title', 'Super Admin Dashboard')
@section('sidebar-color', 'bg-gray-900')
@section('avatar-color', 'bg-red-500')
@section('page-title', 'Super Admin Dashboard')

@section('sidebar-links')
<a href="{{ route('superadmin.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white text-sm">
    <i class="fas fa-tachometer-alt w-5"></i><span>Dashboard</span>
</a>
<a href="{{ route('superadmin.admins.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-user-shield w-5"></i><span>Manage Admins</span>
</a>
<a href="{{ route('superadmin.users.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-users w-5"></i><span>Manage Users</span>
</a>
@endsection

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center space-x-4">
        <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-crown text-red-500 text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Super Admins</p>
            <p class="text-3xl font-bold text-gray-800">{{ $roleDistribution['superadmin'] }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center space-x-4">
        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-user-shield text-blue-500 text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Total Admins</p>
            <p class="text-3xl font-bold text-gray-800">{{ $totalAdmins }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center space-x-4">
        <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-users text-green-500 text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Total Users</p>
            <p class="text-3xl font-bold text-gray-800">{{ $totalUsers }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center space-x-4">
        <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-user-slash text-orange-500 text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Inactive Accounts</p>
            <p class="text-3xl font-bold text-gray-800">{{ $inactiveUsers }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Role Distribution -->
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-5">Role Distribution</h3>
        <div class="space-y-4">
            @php $total = array_sum($roleDistribution); @endphp
            @foreach(['superadmin' => ['Super Admin','bg-red-500'], 'admin' => ['Admin','bg-blue-500'], 'user' => ['General User','bg-green-500']] as $key => [$label, $color])
            @php $pct = $total > 0 ? round($roleDistribution[$key] / $total * 100) : 0; @endphp
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">{{ $label }}</span>
                    <span class="font-semibold">{{ $roleDistribution[$key] }} ({{ $pct }}%)</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="{{ $color }} h-2 rounded-full" style="width: {{ $pct }}%"></div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-6 grid grid-cols-2 gap-3">
            <a href="{{ route('superadmin.admins.create') }}"
               class="flex items-center justify-center space-x-2 bg-blue-600 text-white rounded-xl py-2 text-sm font-medium hover:bg-blue-700 transition-all">
                <i class="fas fa-plus"></i><span>New Admin</span>
            </a>
            <a href="{{ route('superadmin.users.create') }}"
               class="flex items-center justify-center space-x-2 bg-green-600 text-white rounded-xl py-2 text-sm font-medium hover:bg-green-700 transition-all">
                <i class="fas fa-plus"></i><span>New User</span>
            </a>
        </div>
    </div>

    <!-- Recent Accounts -->
    <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-5">Recent Accounts</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-500 border-b">
                        <th class="pb-3 text-left">Name</th>
                        <th class="pb-3 text-left">Email</th>
                        <th class="pb-3 text-left">Role</th>
                        <th class="pb-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($recentUsers as $u)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <span class="font-medium text-gray-800">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td class="py-3 text-gray-500">{{ $u->email }}</td>
                        <td class="py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $u->role_badge }}">{{ $u->role_label }}</span>
                        </td>
                        <td class="py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $u->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
