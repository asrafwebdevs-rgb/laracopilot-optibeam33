@extends('layouts.app')

@section('title', 'Listings')
@section('sidebar-color', 'bg-slate-800')
@section('avatar-color', 'bg-blue-500')
@section('page-title', 'Listings')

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
<a href="{{ route('admin.listings.create') }}"
   class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-all shadow">
    <i class="fas fa-plus"></i><span>Add Listing</span>
</a>
@endsection

@section('content')
{{-- Search & Filter Bar --}}
<div class="bg-white rounded-2xl shadow-sm p-5 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-56">
            <label class="block text-xs font-medium text-gray-500 mb-1">Search</label>
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-gray-400"><i class="fas fa-search text-sm"></i></span>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="w-full border rounded-xl py-2.5 pl-9 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"
                       placeholder="Search title, description, location...">
            </div>
        </div>
        <div class="w-44">
            <label class="block text-xs font-medium text-gray-500 mb-1">Category</label>
            <select name="category" class="w-full border rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-36">
            <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
            <select name="status" class="w-full border rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="">All Status</option>
                <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="featured" {{ request('status') === 'featured' ? 'selected' : '' }}>Featured</option>
            </select>
        </div>
        <button type="submit"
                class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-indigo-700 transition-all">
            <i class="fas fa-filter mr-1"></i>Filter
        </button>
        @if(request()->hasAny(['search','category','status']))
        <a href="{{ route('admin.listings.index') }}"
           class="bg-gray-100 text-gray-600 px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-200 transition-all">
            <i class="fas fa-times mr-1"></i>Clear
        </a>
        @endif
    </form>
</div>

{{-- Results count --}}
<div class="flex items-center justify-between mb-4">
    <p class="text-sm text-gray-500">
        Showing <span class="font-semibold text-gray-700">{{ $listings->firstItem() ?? 0 }}</span>–<span class="font-semibold text-gray-700">{{ $listings->lastItem() ?? 0 }}</span>
        of <span class="font-semibold text-gray-700">{{ $listings->total() }}</span> listings
    </p>
    <div class="flex items-center space-x-2 text-xs text-gray-400">
        <i class="fas fa-th-large"></i><span>Grid View</span>
    </div>
</div>

{{-- Cards Grid --}}
@forelse($listings as $listing)
@if($loop->first)<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">@endif
<div class="bg-white rounded-2xl shadow-sm overflow-hidden group hover:shadow-md transition-all duration-300">
    {{-- Image --}}
    <div class="relative h-48 overflow-hidden bg-gray-100">
        <img src="{{ $listing->image_url }}"
             alt="{{ $listing->title }}"
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        {{-- Status Badge --}}
        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold {{ $listing->status_badge }} shadow-sm">
            @if($listing->status === 'featured') <i class="fas fa-star mr-1"></i> @endif
            {{ ucfirst($listing->status) }}
        </span>
        {{-- Actions overlay --}}
        <div class="absolute top-3 right-3 flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
            <a href="{{ route('admin.listings.show', $listing->id) }}"
               class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-indigo-600 hover:bg-indigo-50 shadow text-xs" title="View">
                <i class="fas fa-eye"></i>
            </a>
            <a href="{{ route('admin.listings.edit', $listing->id) }}"
               class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-blue-600 hover:bg-blue-50 shadow text-xs" title="Edit">
                <i class="fas fa-edit"></i>
            </a>
            <form action="{{ route('admin.listings.destroy', $listing->id) }}" method="POST"
                  onsubmit="return confirm('Delete &quot;{{ addslashes($listing->title) }}&quot;?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-red-600 hover:bg-red-50 shadow text-xs" title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- Card Body --}}
    <div class="p-5">
        <div class="flex items-start justify-between mb-2">
            <span class="text-xs text-indigo-600 font-semibold bg-indigo-50 px-2 py-0.5 rounded-full">{{ $listing->category }}</span>
            @if($listing->price)
            <span class="text-lg font-bold text-gray-800">${{ number_format($listing->price, 2) }}</span>
            @endif
        </div>
        <h3 class="font-bold text-gray-800 text-base leading-snug mb-2 line-clamp-2">{{ $listing->title }}</h3>
        <p class="text-gray-500 text-sm line-clamp-2 mb-3">{{ $listing->description ?: 'No description provided.' }}</p>

        @if($listing->location)
        <div class="flex items-center text-xs text-gray-400 mb-4">
            <i class="fas fa-map-marker-alt mr-1 text-red-400"></i>
            {{ $listing->location }}
        </div>
        @endif

        <div class="flex items-center justify-between border-t pt-3">
            <span class="text-xs text-gray-400">{{ $listing->created_at->format('M d, Y') }}</span>
            <div class="flex space-x-1">
                <a href="{{ route('admin.listings.edit', $listing->id) }}"
                   class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-medium hover:bg-blue-100 transition-all">
                    <i class="fas fa-edit mr-1"></i>Edit
                </a>
                <form action="{{ route('admin.listings.destroy', $listing->id) }}" method="POST"
                      onsubmit="return confirm('Delete this listing?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-medium hover:bg-red-100 transition-all">
                        <i class="fas fa-trash mr-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@if($loop->last)</div>@endif
@empty
<div class="bg-white rounded-2xl shadow-sm p-16 text-center">
    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <i class="fas fa-box-open text-gray-400 text-3xl"></i>
    </div>
    <h3 class="text-lg font-semibold text-gray-700 mb-2">No listings found</h3>
    <p class="text-gray-400 mb-6">Try adjusting your search or filters, or create a new listing.</p>
    <a href="{{ route('admin.listings.create') }}"
       class="inline-flex items-center space-x-2 bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-indigo-700 transition-all">
        <i class="fas fa-plus"></i><span>Add First Listing</span>
    </a>
</div>
@endforelse

{{-- Pagination --}}
@if($listings->hasPages())
<div class="mt-6">{{ $listings->links() }}</div>
@endif
@endsection
