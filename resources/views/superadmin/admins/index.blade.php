@extends('layouts.app')

@section('title', 'Manage Admins')
@section('sidebar-color', 'bg-gray-900')
@section('avatar-color', 'bg-red-500')
@section('page-title', 'Admin Management')

@section('sidebar-links')
<a href="{{ route('superadmin.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-tachometer-alt w-5"></i><span>Dashboard</span>
</a>
<a href="{{ route('superadmin.admins.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white text-sm">
    <i class="fas fa-user-shield w-5"></i><span>Manage Admins</span>
</a>
<a href="{{ route('superadmin.users.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-users w-5"></i><span>Manage Users</span>
</a>
@endsection

@section('header-actions')
<a href="{{ route('superadmin.admins.create') }}"
   class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-all">
    <i class="fas fa-plus"></i><span>Add Admin</span>
</a>
@endsection

@section('content')
<!-- Search & Filter -->
<div class="bg-white rounded-2xl shadow-sm p-5 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-gray-500 mb-1">Search</label>
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-gray-400"><i class="fas fa-search text-sm"></i></span>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="w-full border rounded-lg py-2 pl-9 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       placeholder="Search by name, email or phone...">
            </div>
        </div>
        <div class="w-40">
            <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
            <select name="status" class="w-full border rounded-lg py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">All Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition-all">
            <i class="fas fa-filter mr-1"></i>Filter
        </button>
        @if(request()->hasAny(['search','status']))
        <a href="{{ route('superadmin.admins.index') }}" class="bg-gray-200 text-gray-600 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition-all">
            <i class="fas fa-times mr-1"></i>Clear
        </a>
        @endif
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">All Admins <span class="text-gray-400 text-sm font-normal">({{ $admins->total() }} total)</span></h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="px-6 py-3 text-left">#</th>
                    <th class="px-6 py-3 text-left">Admin</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Phone</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Joined</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($admins as $index => $admin)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-gray-400">{{ $admins->firstItem() + $index }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-800">{{ $admin->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $admin->email }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $admin->phone ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $admin->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $admin->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-400">{{ $admin->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="{{ route('superadmin.admins.edit', $admin->id) }}"
                               class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-200 transition-all" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form action="{{ route('superadmin.admins.destroy', $admin->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete admin {{ addslashes($admin->name) }}? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-8 h-8 bg-red-100 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-200 transition-all" title="Delete">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                        <i class="fas fa-user-slash text-4xl mb-3 block"></i>
                        No admins found. <a href="{{ route('superadmin.admins.create') }}" class="text-indigo-600 hover:underline">Add one</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($admins->hasPages())
    <div class="px-6 py-4 border-t">{{ $admins->links() }}</div>
    @endif
</div>
@endsection
