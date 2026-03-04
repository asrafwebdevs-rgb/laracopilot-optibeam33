@extends('layouts.app')

@section('title', $listing->title)
@section('sidebar-color', 'bg-slate-800')
@section('avatar-color', 'bg-blue-500')
@section('page-title', 'Listing Details')

@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-tachometer-alt w-5"></i><span>Dashboard</span>
</a>
<a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm">
    <i class="fas fa-users w-5"></i><span>Manage Users</span>
</a>
<a href="{{ route('admin.listings.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white text-sm">
    <i class="fas fa-th-list w-5"></i><span>Listings</span>
</a>
@endsection

@section('header-actions')
<div class="flex space-x-2">
    <a href="{{ route('admin.listings.edit', $listing->id) }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-all">
        <i class="fas fa-edit"></i><span>Edit</span>
    </a>
    <form action="{{ route('admin.listings.destroy', $listing->id) }}" method="POST"
          onsubmit="return confirm('Delete this listing permanently?')">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-all">
            <i class="fas fa-trash"></i><span>Delete</span>
        </button>
    </form>
</div>
@endsection

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        {{-- Hero Image --}}
        <div class="relative h-72 bg-gray-100 overflow-hidden">
            <img src="{{ $listing->image_url }}" alt="{{ $listing->title }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent"></div>
            <div class="absolute bottom-5 left-6 right-6 flex items-end justify-between">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $listing->status_badge }} mb-2">
                        @if($listing->status === 'featured') <i class="fas fa-star mr-1"></i> @endif
                        {{ ucfirst($listing->status) }}
                    </span>
                    <h1 class="text-2xl font-bold text-white leading-tight">{{ $listing->title }}</h1>
                </div>
                @if($listing->price)
                <div class="text-right">
                    <span class="text-3xl font-black text-white">${{ number_format($listing->price, 2) }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Details --}}
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-tag text-indigo-500 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Category</p>
                        <p class="font-semibold text-gray-800">{{ $listing->category }}</p>
                    </div>
                </div>
                @if($listing->location)
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-map-marker-alt text-red-500 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Location</p>
                        <p class="font-semibold text-gray-800">{{ $listing->location }}</p>
                    </div>
                </div>
                @endif
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar text-green-500 text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Posted</p>
                        <p class="font-semibold text-gray-800">{{ $listing->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            @if($listing->description)
            <div class="mb-8">
                <h3 class="font-bold text-gray-800 mb-3">Description</h3>
                <p class="text-gray-600 leading-relaxed">{{ $listing->description }}</p>
            </div>
            @endif

            @if($listing->contact_email || $listing->contact_phone)
            <div class="bg-gray-50 rounded-2xl p-5">
                <h3 class="font-bold text-gray-800 mb-4">Contact Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($listing->contact_email)
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-envelope text-blue-500 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Email</p>
                            <a href="mailto:{{ $listing->contact_email }}" class="text-blue-600 hover:underline text-sm font-medium">{{ $listing->contact_email }}</a>
                        </div>
                    </div>
                    @endif
                    @if($listing->contact_phone)
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-phone text-green-500 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Phone</p>
                            <a href="tel:{{ $listing->contact_phone }}" class="text-green-600 hover:underline text-sm font-medium">{{ $listing->contact_phone }}</a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('admin.listings.index') }}" class="text-indigo-600 hover:underline text-sm">
            &larr; Back to all listings
        </a>
    </div>
</div>
@endsection
