@extends('layouts.app')

@section('title', $teacher->full_name)
@section('sidebar-color', 'bg-slate-800')
@section('avatar-color', 'bg-blue-500')
@section('page-title', 'Teacher Profile')

@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-tachometer-alt w-5"></i><span>Dashboard</span></a>
<a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-users w-5"></i><span>Manage Users</span></a>
<a href="{{ route('admin.listings.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-th-list w-5"></i><span>Listings</span></a>
<a href="{{ route('admin.students.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-user-graduate w-5"></i><span>Students</span></a>
<a href="{{ route('admin.teachers.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white text-sm"><i class="fas fa-chalkboard-teacher w-5"></i><span>Teachers</span></a>
@endsection

@section('header-actions')
<div class="flex space-x-2">
    <a href="{{ route('admin.teachers.edit', $teacher->id) }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-all">
        <i class="fas fa-edit"></i><span>Edit</span>
    </a>
    <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST"
          onsubmit="return confirm('Permanently delete {{ addslashes($teacher->full_name) }}?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-all">
            <i class="fas fa-trash"></i><span>Delete</span>
        </button>
    </form>
</div>
@endsection

@section('content')
<div class="max-w-4xl">

    {{-- Profile Header --}}
    <div class="bg-gradient-to-r from-violet-600 to-purple-700 rounded-2xl p-8 text-white mb-6">
        <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
            <img src="{{ $teacher->photo_url }}" alt="{{ $teacher->full_name }}"
                 class="w-28 h-28 rounded-2xl object-cover border-4 border-white border-opacity-30 flex-shrink-0">
            <div class="text-center md:text-left flex-1">
                <div class="flex flex-wrap items-center gap-2 justify-center md:justify-start mb-2">
                    <h2 class="text-2xl font-bold">{{ $teacher->full_name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $teacher->status_badge }}">
                        {{ $teacher->status_label }}
                    </span>
                </div>
                <p class="text-violet-200 text-sm mb-1">{{ $teacher->designation }}</p>
                <p class="text-violet-200 text-sm mb-1">{{ $teacher->department }}</p>
                <p class="text-violet-200 text-sm mb-3">
                    <span class="font-mono bg-white bg-opacity-20 px-2 py-0.5 rounded">{{ $teacher->employee_id }}</span>
                </p>
                <div class="flex flex-wrap gap-2 justify-center md:justify-start text-xs">
                    @if($teacher->qualification)
                    <span class="bg-white bg-opacity-15 px-3 py-1 rounded-full">{{ $teacher->qualification }}</span>
                    @endif
                    <span class="bg-white bg-opacity-15 px-3 py-1 rounded-full">{{ $teacher->experience_label }}</span>
                    @if($teacher->specialization)
                    <span class="bg-white bg-opacity-15 px-3 py-1 rounded-full">{{ $teacher->specialization }}</span>
                    @endif
                    @if($teacher->salary)
                    <span class="bg-white bg-opacity-15 px-3 py-1 rounded-full">${{ number_format($teacher->salary, 0) }}/mo</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($teacher->bio)
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-5">
        <h3 class="font-bold text-gray-800 mb-3 flex items-center space-x-2">
            <i class="fas fa-quote-left text-violet-400 w-5"></i><span>About</span>
        </h3>
        <p class="text-gray-600 leading-relaxed">{{ $teacher->bio }}</p>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        {{-- Professional --}}
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center space-x-2">
                <i class="fas fa-briefcase text-violet-500 w-5"></i><span>Professional Info</span>
            </h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Department</dt>
                    <dd class="font-medium text-gray-800 text-right max-w-48">{{ $teacher->department }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Designation</dt>
                    <dd class="font-medium text-gray-800">{{ $teacher->designation }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Qualification</dt>
                    <dd class="font-medium text-gray-800">{{ $teacher->qualification ?: '—' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Specialization</dt>
                    <dd class="font-medium text-gray-800 text-right max-w-48">{{ $teacher->specialization ?: '—' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Experience</dt>
                    <dd class="font-medium text-gray-800">{{ $teacher->experience_label }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Salary</dt>
                    <dd class="font-bold text-green-600">{{ $teacher->salary ? '$'.number_format($teacher->salary, 2).'/mo' : '—' }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-gray-500">Joined On</dt>
                    <dd class="font-medium text-gray-800">{{ $teacher->joining_date ? $teacher->joining_date->format('M d, Y') : '—' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Personal & Contact --}}
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center space-x-2">
                <i class="fas fa-address-card text-green-500 w-5"></i><span>Personal & Contact</span>
            </h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Date of Birth</dt>
                    <dd class="font-medium text-gray-800">
                        {{ $teacher->date_of_birth ? $teacher->date_of_birth->format('M d, Y') : '—' }}
                        @if($teacher->age)<span class="text-gray-400">({{ $teacher->age }} yrs)</span>@endif
                    </dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Gender</dt>
                    <dd class="font-medium text-gray-800">{{ $teacher->gender ? ucfirst($teacher->gender) : '—' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Email</dt>
                    <dd><a href="mailto:{{ $teacher->email }}" class="text-violet-600 hover:underline text-sm">{{ $teacher->email }}</a></dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Phone</dt>
                    <dd class="font-medium text-gray-800">{{ $teacher->phone ?: '—' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Address</dt>
                    <dd class="font-medium text-gray-800 text-right max-w-48">{{ $teacher->address ?: '—' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Emergency Contact</dt>
                    <dd class="font-medium text-gray-800">{{ $teacher->emergency_contact_name ?: '—' }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-gray-500">Emergency Phone</dt>
                    <dd class="font-medium text-gray-800">{{ $teacher->emergency_contact_phone ?: '—' }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('admin.teachers.index') }}" class="text-violet-600 hover:underline text-sm">
            &larr; Back to teacher list
        </a>
    </div>
</div>
@endsection
