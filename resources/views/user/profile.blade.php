@extends('layouts.app')

@section('title', 'My Profile')
@section('sidebar-color', 'bg-emerald-800')
@section('avatar-color', 'bg-emerald-400')
@section('page-title', 'My Profile')

@section('sidebar-links')
<a href="{{ route('user.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-home w-5"></i><span>Dashboard</span>
</a>
<a href="{{ route('user.profile') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white text-sm">
    <i class="fas fa-user-circle w-5"></i><span>My Profile</span>
</a>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm p-8">
        <div class="flex items-center space-x-4 mb-8">
            <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 text-3xl font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-gray-400">{{ $user->email }}</p>
            </div>
        </div>

        <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full border rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 @error('name') border-red-400 @enderror">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full border rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                <textarea name="bio" rows="3"
                          class="w-full border rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                          placeholder="Tell us about yourself...">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <hr class="border-gray-200">
            <p class="text-sm font-medium text-gray-500">Change Password <span class="font-normal">(leave blank to keep current)</span></p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input type="password" name="password"
                           class="w-full border rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 @error('password') border-red-400 @enderror"
                           placeholder="Min. 8 characters">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                           placeholder="Repeat password">
                </div>
            </div>

            <div class="flex items-center space-x-3 pt-2">
                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
                <a href="{{ route('user.dashboard') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-2.5 rounded-lg text-sm font-medium transition-all">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
