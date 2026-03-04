@extends('layouts.app')

@section('title', 'Enroll Student')
@section('sidebar-color', 'bg-slate-800')
@section('avatar-color', 'bg-blue-500')
@section('page-title', 'Enroll New Student')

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

@section('content')
<div class="max-w-4xl">
<form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data">
@csrf

{{-- Section: Photo & Basic --}}
<div class="bg-white rounded-2xl shadow-sm p-7 mb-5">
    <h3 class="font-bold text-gray-800 mb-5 flex items-center space-x-2">
        <span class="w-7 h-7 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 text-xs"><i class="fas fa-user"></i></span>
        <span>Personal Information</span>
    </h3>
    <div class="flex flex-col md:flex-row gap-6">
        {{-- Photo upload --}}
        <div class="flex-shrink-0">
            <label class="block text-xs font-medium text-gray-500 mb-2">Student Photo</label>
            <div id="photo-zone" onclick="document.getElementById('photo-input').click()"
                 class="w-32 h-32 border-2 border-dashed border-gray-300 rounded-2xl flex flex-col items-center justify-center cursor-pointer hover:border-indigo-400 hover:bg-indigo-50 transition-all overflow-hidden">
                <img id="photo-preview" src="" class="hidden w-full h-full object-cover">
                <div id="photo-placeholder" class="flex flex-col items-center text-gray-400">
                    <i class="fas fa-camera text-2xl mb-1"></i>
                    <span class="text-xs text-center px-2">Upload Photo</span>
                </div>
                <input type="file" id="photo-input" name="photo" accept="image/*" class="hidden">
            </div>
            @error('photo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Basic fields --}}
        <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Student ID <span class="text-red-500">*</span></label>
                <input type="text" name="student_id" value="{{ old('student_id', $studentId) }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 font-mono @error('student_id') border-red-400 @enderror">
                @error('student_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Enrollment Date</label>
                <input type="date" name="enrollment_date" value="{{ old('enrollment_date', date('Y-m-d')) }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">First Name <span class="text-red-500">*</span></label>
                <input type="text" name="first_name" value="{{ old('first_name') }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('first_name') border-red-400 @enderror"
                       placeholder="John">
                @error('first_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Last Name <span class="text-red-500">*</span></label>
                <input type="text" name="last_name" value="{{ old('last_name') }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('last_name') border-red-400 @enderror"
                       placeholder="Smith">
                @error('last_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Gender</label>
                <select name="gender" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <option value="">Select gender</option>
                    <option value="male"   {{ old('gender')==='male'   ? 'selected':'' }}>Male</option>
                    <option value="female" {{ old('gender')==='female' ? 'selected':'' }}>Female</option>
                    <option value="other"  {{ old('gender')==='other'  ? 'selected':'' }}>Other</option>
                </select>
            </div>
        </div>
    </div>
</div>

{{-- Section: Contact --}}
<div class="bg-white rounded-2xl shadow-sm p-7 mb-5">
    <h3 class="font-bold text-gray-800 mb-5 flex items-center space-x-2">
        <span class="w-7 h-7 bg-green-100 rounded-lg flex items-center justify-center text-green-600 text-xs"><i class="fas fa-address-book"></i></span>
        <span>Contact Information</span>
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Email Address <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('email') border-red-400 @enderror"
                   placeholder="student@university.edu">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Phone</label>
            <input type="text" name="phone" value="{{ old('phone') }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="+1-555-0000">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Address</label>
            <input type="text" name="address" value="{{ old('address') }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="123 Main St, City, State">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Guardian Name</label>
            <input type="text" name="guardian_name" value="{{ old('guardian_name') }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Parent / Guardian">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Guardian Phone</label>
            <input type="text" name="guardian_phone" value="{{ old('guardian_phone') }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="+1-555-0000">
        </div>
    </div>
</div>

{{-- Section: Academic --}}
<div class="bg-white rounded-2xl shadow-sm p-7 mb-5">
    <h3 class="font-bold text-gray-800 mb-5 flex items-center space-x-2">
        <span class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-xs"><i class="fas fa-graduation-cap"></i></span>
        <span>Academic Information</span>
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Course <span class="text-red-500">*</span></label>
            <select name="course" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('course') border-red-400 @enderror">
                <option value="">Select course</option>
                @foreach($courses as $c)
                <option value="{{ $c }}" {{ old('course')===$c ? 'selected':'' }}>{{ $c }}</option>
                @endforeach
            </select>
            @error('course') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Department <span class="text-red-500">*</span></label>
            <select name="department" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('department') border-red-400 @enderror">
                <option value="">Select department</option>
                @foreach($departments as $d)
                <option value="{{ $d }}" {{ old('department')===$d ? 'selected':'' }}>{{ $d }}</option>
                @endforeach
            </select>
            @error('department') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Status <span class="text-red-500">*</span></label>
            <select name="status" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="active"    {{ old('status')==='active'    ? 'selected':'' }}>Active</option>
                <option value="inactive"  {{ old('status')==='inactive'  ? 'selected':'' }}>Inactive</option>
                <option value="graduated" {{ old('status')==='graduated' ? 'selected':'' }}>Graduated</option>
                <option value="suspended" {{ old('status')==='suspended' ? 'selected':'' }}>Suspended</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Year Level <span class="text-red-500">*</span></label>
            <select name="year_level" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                @foreach([1=>'1st Year',2=>'2nd Year',3=>'3rd Year',4=>'4th Year',5=>'5th Year'] as $v=>$l)
                <option value="{{ $v }}" {{ old('year_level')==$v ? 'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Section</label>
            <select name="section" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="">— None —</option>
                @foreach(['A','B','C','D','E'] as $sec)
                <option value="{{ $sec }}" {{ old('section')===$sec ? 'selected':'' }}>Section {{ $sec }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">GPA <span class="text-gray-400 font-normal">(0.00 – 4.00)</span></label>
            <input type="number" name="gpa" value="{{ old('gpa') }}" step="0.01" min="0" max="4"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('gpa') border-red-400 @enderror" placeholder="3.75">
            @error('gpa') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>
</div>

{{-- Actions --}}
<div class="flex items-center space-x-3">
    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-7 py-2.5 rounded-xl text-sm font-medium transition-all shadow">
        <i class="fas fa-user-plus mr-2"></i>Enroll Student
    </button>
    <a href="{{ route('admin.students.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-2.5 rounded-xl text-sm font-medium transition-all">Cancel</a>
</div>

</form>
</div>

@push('scripts')
<script>
    const photoInput   = document.getElementById('photo-input');
    const photoPreview = document.getElementById('photo-preview');
    const photoPlaceholder = document.getElementById('photo-placeholder');
    photoInput.addEventListener('change', function () {
        if (!this.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => {
            photoPreview.src = e.target.result;
            photoPreview.classList.remove('hidden');
            photoPlaceholder.classList.add('hidden');
        };
        reader.readAsDataURL(this.files[0]);
    });
</script>
@endpush
@endsection
