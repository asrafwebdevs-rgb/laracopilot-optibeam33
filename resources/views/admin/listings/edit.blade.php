@extends('layouts.app')

@section('title', 'Edit Listing')
@section('sidebar-color', 'bg-slate-800')
@section('avatar-color', 'bg-blue-500')
@section('page-title', 'Edit Listing')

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

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm p-8">
        <div class="flex items-center space-x-3 mb-8">
            <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-edit text-blue-600"></i>
            </div>
            <div>
                <h2 class="font-bold text-gray-800 text-lg">Edit Listing</h2>
                <p class="text-gray-400 text-sm truncate max-w-xs">{{ $listing->title }}</p>
            </div>
        </div>

        <form action="{{ route('admin.listings.update', $listing->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Current Image + Upload --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Listing Image</label>

                {{-- Current image preview --}}
                <div class="flex items-start space-x-4 mb-4" id="current-image-block">
                    <img id="current-img"
                         src="{{ $listing->image_url }}"
                         alt="Current image"
                         class="w-32 h-32 object-cover rounded-xl border shadow-sm">
                    <div class="flex-1">
                        <p class="text-sm text-gray-600 font-medium mb-2">Current image</p>
                        <label class="flex items-center space-x-2 text-sm text-red-600 cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" id="remove_image" class="w-4 h-4">
                            <span>Remove current image</span>
                        </label>
                        <p class="text-xs text-gray-400 mt-1">Or upload a new image below to replace it.</p>
                    </div>
                </div>

                <div id="drop-zone"
                     class="border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center cursor-pointer hover:border-indigo-400 hover:bg-indigo-50 transition-all"
                     onclick="document.getElementById('image-input').click()">
                    <div id="drop-placeholder">
                        <i class="fas fa-cloud-upload-alt text-gray-300 text-3xl mb-2"></i>
                        <p class="text-gray-500 text-sm">Click or drag to upload new image</p>
                        <p class="text-gray-400 text-xs mt-1">JPEG, PNG, JPG, GIF, WebP — max 3MB</p>
                    </div>
                    <img id="image-preview" src="" alt="New preview" class="hidden mx-auto max-h-44 rounded-xl object-cover">
                    <input type="file" id="image-input" name="image" accept="image/*" class="hidden">
                </div>
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Title --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $listing->title) }}"
                       class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('title') border-red-400 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Category + Status --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                    <select name="category" class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $listing->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <option value="active"   {{ old('status', $listing->status) === 'active'   ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $listing->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="featured" {{ old('status', $listing->status) === 'featured' ? 'selected' : '' }}>Featured</option>
                    </select>
                </div>
            </div>

            {{-- Price + Location --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price ($)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-gray-400 text-sm">$</span>
                        <input type="number" name="price" value="{{ old('price', $listing->price) }}" step="0.01" min="0"
                               class="w-full border rounded-xl pl-7 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-gray-400 text-sm"><i class="fas fa-map-marker-alt"></i></span>
                        <input type="text" name="location" value="{{ old('location', $listing->location) }}"
                               class="w-full border rounded-xl pl-8 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="4"
                          class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ old('description', $listing->description) }}</textarea>
            </div>

            {{-- Contact --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $listing->contact_email) }}"
                           class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('contact_email') border-red-400 @enderror">
                    @error('contact_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Phone</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $listing->contact_phone) }}"
                           class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center space-x-3 pt-2 border-t">
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-medium transition-all shadow">
                    <i class="fas fa-save mr-2"></i>Update Listing
                </button>
                <a href="{{ route('admin.listings.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-2.5 rounded-xl text-sm font-medium transition-all">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const input    = document.getElementById('image-input');
    const preview  = document.getElementById('image-preview');
    const placeholder = document.getElementById('drop-placeholder');
    const dropZone = document.getElementById('drop-zone');
    const removeChk = document.getElementById('remove_image');
    const currentImg = document.getElementById('current-img');

    input.addEventListener('change', function () {
        showPreview(this.files[0]);
        if (removeChk) removeChk.checked = false;
    });

    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('border-indigo-500'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('border-indigo-500'));
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            showPreview(e.dataTransfer.files[0]);
        }
    });

    if (removeChk) {
        removeChk.addEventListener('change', function () {
            if (this.checked) currentImg.classList.add('opacity-30');
            else currentImg.classList.remove('opacity-30');
        });
    }

    function showPreview(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
</script>
@endpush
@endsection
