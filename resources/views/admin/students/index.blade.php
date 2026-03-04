@extends('layouts.app')

@section('title', 'Students')
@section('sidebar-color', 'bg-slate-800')
@section('avatar-color', 'bg-blue-500')
@section('page-title', 'Student Management')

@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-tachometer-alt w-5"></i><span>Dashboard</span>
</a>
<a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-users w-5"></i><span>Manage Users</span>
</a>
<a href="{{ route('admin.listings.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-th-list w-5"></i><span>Listings</span>
</a>
<a href="{{ route('admin.students.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white text-sm">
    <i class="fas fa-user-graduate w-5"></i><span>Students</span>
</a>
@endsection

@section('header-actions')
<a href="{{ route('admin.students.create') }}"
   class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-all shadow">
    <i class="fas fa-user-plus"></i><span>Enroll Student</span>
</a>
@endsection

@section('content')
{{-- KPI Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
    <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center space-x-4">
        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-user-graduate text-indigo-500 text-xl"></i>
        </div>
        <div>
            <p class="text-gray-400 text-xs">Total Students</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalStudents }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center space-x-4">
        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-check-circle text-green-500 text-xl"></i>
        </div>
        <div>
            <p class="text-gray-400 text-xs">Active Students</p>
            <p class="text-2xl font-bold text-gray-800">{{ $activeStudents }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center space-x-4">
        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-graduation-cap text-blue-500 text-xl"></i>
        </div>
        <div>
            <p class="text-gray-400 text-xs">Graduated</p>
            <p class="text-2xl font-bold text-gray-800">{{ $graduatedCount }}</p>
        </div>
    </div>
</div>

{{-- Search & Filters --}}
<div class="bg-white rounded-2xl shadow-sm p-5 mb-5">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-52">
            <label class="block text-xs font-medium text-gray-500 mb-1">Search</label>
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-gray-400"><i class="fas fa-search text-sm"></i></span>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="w-full border rounded-xl py-2.5 pl-9 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"
                       placeholder="Name, Student ID, email, course...">
            </div>
        </div>
        <div class="w-48">
            <label class="block text-xs font-medium text-gray-500 mb-1">Department</label>
            <select name="department" class="w-full border rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-32">
            <label class="block text-xs font-medium text-gray-500 mb-1">Year</label>
            <select name="year_level" class="w-full border rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="">All Years</option>
                @foreach([1,2,3,4,5] as $yr)
                <option value="{{ $yr }}" {{ request('year_level') == $yr ? 'selected' : '' }}>Year {{ $yr }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-36">
            <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
            <select name="status" class="w-full border rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="">All Status</option>
                <option value="active"    {{ request('status')==='active'    ? 'selected':'' }}>Active</option>
                <option value="inactive"  {{ request('status')==='inactive'  ? 'selected':'' }}>Inactive</option>
                <option value="graduated" {{ request('status')==='graduated' ? 'selected':'' }}>Graduated</option>
                <option value="suspended" {{ request('status')==='suspended' ? 'selected':'' }}>Suspended</option>
            </select>
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-indigo-700 transition-all">
            <i class="fas fa-filter mr-1"></i>Filter
        </button>
        @if(request()->hasAny(['search','department','year_level','status']))
        <a href="{{ route('admin.students.index') }}" class="bg-gray-100 text-gray-600 px-5 py-2.5 rounded-xl text-sm hover:bg-gray-200 transition-all">
            <i class="fas fa-times mr-1"></i>Clear
        </a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">Students
            <span class="text-gray-400 text-sm font-normal ml-1">({{ $students->total() }} records)</span>
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">Student</th>
                    <th class="px-5 py-3 text-left">Student ID</th>
                    <th class="px-5 py-3 text-left">Department / Course</th>
                    <th class="px-5 py-3 text-left">Year</th>
                    <th class="px-5 py-3 text-left">GPA</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($students as $student)
                <tr class="hover:bg-gray-50 transition-colors">
                    {{-- Student --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center space-x-3">
                            <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}"
                                 class="w-10 h-10 rounded-full object-cover flex-shrink-0 border-2 border-gray-100">
                            <div>
                                <p class="font-semibold text-gray-800 leading-tight">{{ $student->full_name }}</p>
                                <p class="text-gray-400 text-xs">{{ $student->email }}</p>
                            </div>
                        </div>
                    </td>
                    {{-- Student ID --}}
                    <td class="px-5 py-4">
                        <span class="font-mono text-xs bg-indigo-50 text-indigo-700 px-2 py-1 rounded-lg">{{ $student->student_id }}</span>
                    </td>
                    {{-- Dept / Course --}}
                    <td class="px-5 py-4">
                        <p class="text-gray-700 font-medium leading-tight">{{ $student->department }}</p>
                        <p class="text-gray-400 text-xs mt-0.5 truncate max-w-48">{{ $student->course }}</p>
                    </td>
                    {{-- Year --}}
                    <td class="px-5 py-4">
                        <span class="text-gray-700">{{ $student->year_level_label }}</span>
                        @if($student->section)
                        <span class="text-gray-400 text-xs ml-1">— Sec {{ $student->section }}</span>
                        @endif
                    </td>
                    {{-- GPA --}}
                    <td class="px-5 py-4">
                        @if($student->gpa)
                        @php
                            $gpaColor = $student->gpa >= 3.5 ? 'text-green-600' : ($student->gpa >= 2.5 ? 'text-yellow-600' : 'text-red-500');
                        @endphp
                        <span class="font-bold {{ $gpaColor }}">{{ number_format($student->gpa, 2) }}</span>
                        @else
                        <span class="text-gray-300">—</span>
                        @endif
                    </td>
                    {{-- Status --}}
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $student->status_badge }}">
                            {{ ucfirst($student->status) }}
                        </span>
                    </td>
                    {{-- Actions --}}
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end space-x-1">
                            <a href="{{ route('admin.students.show', $student->id) }}"
                               class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center hover:bg-indigo-100 transition-all" title="View">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            <a href="{{ route('admin.students.edit', $student->id) }}"
                               class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-100 transition-all" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST"
                                  onsubmit="return confirm('Delete student {{ addslashes($student->full_name) }}? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-8 h-8 bg-red-50 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-100 transition-all" title="Delete">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-user-graduate text-gray-300 text-3xl"></i>
                            </div>
                            <p class="text-gray-500 font-medium">No students found</p>
                            <p class="text-gray-400 text-sm mb-4">Try adjusting your search or filters.</p>
                            <a href="{{ route('admin.students.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm hover:bg-indigo-700 transition-all">
                                <i class="fas fa-user-plus mr-1"></i>Enroll First Student
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($students->hasPages())
    <div class="px-6 py-4 border-t">{{ $students->links() }}</div>
    @endif
</div>
@endsection
