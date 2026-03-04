@extends('layouts.app')

@section('title', $student->full_name)
@section('sidebar-color', 'bg-slate-800')
@section('avatar-color', 'bg-blue-500')
@section('page-title', 'Student Profile')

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
<div class="flex space-x-2">
    <a href="{{ route('admin.students.edit', $student->id) }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-all">
        <i class="fas fa-edit"></i><span>Edit</span>
    </a>
    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST"
          onsubmit="return confirm('Permanently delete {{ addslashes($student->full_name) }}?')">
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
    <div class="bg-gradient-to-r from-indigo-600 to-purple-700 rounded-2xl p-8 text-white mb-6 flex flex-col md:flex-row items-center md:items-start gap-6">
        <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}"
             class="w-24 h-24 rounded-2xl object-cover border-4 border-white border-opacity-30 flex-shrink-0">
        <div class="text-center md:text-left">
            <div class="flex items-center space-x-2 justify-center md:justify-start mb-1">
                <h2 class="text-2xl font-bold">{{ $student->full_name }}</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $student->status_badge }}">
                    {{ ucfirst($student->status) }}
                </span>
            </div>
            <p class="text-indigo-200 text-sm mb-1">{{ $student->email }}</p>
            <p class="text-indigo-200 text-sm mb-3">
                <span class="font-mono bg-white bg-opacity-20 px-2 py-0.5 rounded">{{ $student->student_id }}</span>
            </p>
            <div class="flex flex-wrap gap-3 justify-center md:justify-start text-sm">
                <span class="bg-white bg-opacity-10 px-3 py-1 rounded-full">{{ $student->year_level_label }}</span>
                @if($student->section)<span class="bg-white bg-opacity-10 px-3 py-1 rounded-full">Section {{ $student->section }}</span>@endif
                @if($student->gpa)<span class="bg-white bg-opacity-10 px-3 py-1 rounded-full">GPA: {{ number_format($student->gpa, 2) }}</span>@endif
                @if($student->gender)<span class="bg-white bg-opacity-10 px-3 py-1 rounded-full">{{ ucfirst($student->gender) }}</span>@endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        {{-- Academic Info --}}
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center space-x-2">
                <i class="fas fa-graduation-cap text-indigo-500 w-5"></i><span>Academic Info</span>
            </h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Course</dt>
                    <dd class="font-medium text-gray-800 text-right max-w-48">{{ $student->course }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Department</dt>
                    <dd class="font-medium text-gray-800 text-right">{{ $student->department }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Year Level</dt>
                    <dd class="font-medium text-gray-800">{{ $student->year_level_label }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Section</dt>
                    <dd class="font-medium text-gray-800">{{ $student->section ?: '—' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">GPA</dt>
                    <dd class="font-bold {{ $student->gpa >= 3.5 ? 'text-green-600' : ($student->gpa >= 2.5 ? 'text-yellow-600' : 'text-red-500') }}">
                        {{ $student->gpa ? number_format($student->gpa, 2) : '—' }}
                    </dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-gray-500">Enrolled On</dt>
                    <dd class="font-medium text-gray-800">{{ $student->enrollment_date ? $student->enrollment_date->format('M d, Y') : '—' }}</dd>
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
                        {{ $student->date_of_birth ? $student->date_of_birth->format('M d, Y') : '—' }}
                        @if($student->age) <span class="text-gray-400">({{ $student->age }} yrs)</span> @endif
                    </dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Gender</dt>
                    <dd class="font-medium text-gray-800">{{ $student->gender ? ucfirst($student->gender) : '—' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Phone</dt>
                    <dd class="font-medium text-gray-800">{{ $student->phone ?: '—' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Address</dt>
                    <dd class="font-medium text-gray-800 text-right max-w-48">{{ $student->address ?: '—' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <dt class="text-gray-500">Guardian</dt>
                    <dd class="font-medium text-gray-800">{{ $student->guardian_name ?: '—' }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-gray-500">Guardian Phone</dt>
                    <dd class="font-medium text-gray-800">{{ $student->guardian_phone ?: '—' }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('admin.students.index') }}" class="text-indigo-600 hover:underline text-sm">
            &larr; Back to student list
        </a>
    </div>
</div>
@endsection
