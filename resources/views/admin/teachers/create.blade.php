@extends('layouts.app')

@section('title', 'Add Teacher')
@section('sidebar-color', 'bg-slate-800')
@section('avatar-color', 'bg-blue-500')
@section('page-title', 'Add New Teacher')

@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-tachometer-alt w-5"></i><span>Dashboard</span></a>
<a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-users w-5"></i><span>Manage Users</span></a>
<a href="{{ route('admin.listings.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-th-list w-5"></i><span>Listings</span></a>
<a href="{{ route('admin.students.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-user-graduate w-5"></i><span>Students</span></a>
<a href="{{ route('admin.teachers.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white text-sm"><i class="fas fa-chalkboard-teacher w-5"></i><span>Teachers</span></a>
@endsection

@section('content')
<div class="max-w-4xl">
<form action="{{ route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data">
@csrf

{{-- Personal --}}
<div class="bg-white rounded-2xl shadow-sm p-7 mb-5">
    <h3 class="font-bold text-gray-800 mb-5 flex items-center space-x-2">
        <span class="w-7 h-7 bg-violet-100 rounded-lg flex items-center justify-center text-violet-600 text-xs"><i class="fas fa-user"></i></span>
        <span>Personal Information</span>
    </h3>
    <div class="flex flex-col md:flex-row gap-6">
        {{-- Photo upload --}}
        <div class="flex-shrink-0">
            <label class="block text-xs font-medium text-gray-500 mb-2">Profile Photo</label>
            <div id="photo-zone" onclick="document.getElementById('photo-input').click()"
                 class="w-32 h-32 border-2 border-dashed border-gray-300 rounded-2xl flex flex-col items-center justify-center cursor-pointer hover:border-violet-400 hover:bg-violet-50 transition-all overflow-hidden">
                <img id="photo-preview" src="" class="hidden w-full h-full object-cover">
                <div id="photo-placeholder" class="flex flex-col items-center text-gray-400">
                    <i class="fas fa-camera text-2xl mb-1"></i>
                    <span class="text-xs text-center px-2">Upload Photo</span>
                </div>
                <input type="file" id="photo-input" name="photo" accept="image/*" class="hidden">
            </div>
            @error('photo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Employee ID <span class="text-red-500">*</span></label>
                <input type="text" name="employee_id" value="{{ old('employee_id', $employeeId) }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 font-mono @error('employee_id') border-red-400 @enderror">
                @error('employee_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Joining Date</label>
                <input type="date" name="joining_date" value="{{ old('joining_date', date('Y-m-d')) }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">First Name <span class="text-red-500">*</span></label>
                <input type="text" name="first_name" value="{{ old('first_name') }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('first_name') border-red-400 @enderror" placeholder="Dr. John">
                @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Last Name <span class="text-red-500">*</span></label>
                <input type="text" name="last_name" value="{{ old('last_name') }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('last_name') border-red-400 @enderror" placeholder="Smith">
                @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Gender</label>
                <select name="gender" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    <option value="">Select gender</option>
                    <option value="male"   {{ old('gender')==='male'   ? 'selected':'' }}>Male</option>
                    <option value="female" {{ old('gender')==='female' ? 'selected':'' }}>Female</option>
                    <option value="other"  {{ old('gender')==='other'  ? 'selected':'' }}>Other</option>
                </select>
            </div>
        </div>
    </div>
</div>

{{-- Contact --}}
<div class="bg-white rounded-2xl shadow-sm p-7 mb-5">
    <h3 class="font-bold text-gray-800 mb-5 flex items-center space-x-2">
        <span class="w-7 h-7 bg-green-100 rounded-lg flex items-center justify-center text-green-600 text-xs"><i class="fas fa-address-book"></i></span>
        <span>Contact Information</span>
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('email') border-red-400 @enderror" placeholder="teacher@university.edu">
            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Phone</label>
            <input type="text" name="phone" value="{{ old('phone') }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400" placeholder="+1-555-0000">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Address</label>
            <input type="text" name="address" value="{{ old('address') }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400" placeholder="123 Faculty Row, City, State">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Emergency Contact Name</label>
            <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400" placeholder="Spouse / Family member">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Emergency Contact Phone</label>
            <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400" placeholder="+1-555-0000">
        </div>
    </div>
</div>

{{-- Academic / Professional --}}
<div class="bg-white rounded-2xl shadow-sm p-7 mb-5">
    <h3 class="font-bold text-gray-800 mb-5 flex items-center space-x-2">
        <span class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-xs"><i class="fas fa-briefcase"></i></span>
        <span>Professional Information</span>
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Department <span class="text-red-500">*</span></label>
            <select name="department" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('department') border-red-400 @enderror">
                <option value="">Select department</option>
                @foreach($departments as $d)
                <option value="{{ $d }}" {{ old('department')===$d ? 'selected':'' }}>{{ $d }}</option>
                @endforeach
            </select>
            @error('department')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Designation <span class="text-red-500">*</span></label>
            <select name="designation" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('designation') border-red-400 @enderror">
                <option value="">Select designation</option>
                @foreach($designations as $desig)
                <option value="{{ $desig }}" {{ old('designation')===$desig ? 'selected':'' }}>{{ $desig }}</option>
                @endforeach
            </select>
            @error('designation')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Qualification</label>
            <select name="qualification" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                <option value="">Select qualification</option>
                @foreach($qualifications as $q)
                <option value="{{ $q }}" {{ old('qualification')===$q ? 'selected':'' }}>{{ $q }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Status <span class="text-red-500">*</span></label>
            <select name="status" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                <option value="active"   {{ old('status')==='active'   ? 'selected':'' }}>Active</option>
                <option value="inactive" {{ old('status')==='inactive' ? 'selected':'' }}>Inactive</option>
                <option value="on_leave" {{ old('status')==='on_leave' ? 'selected':'' }}>On Leave</option>
                <option value="retired"  {{ old('status')==='retired'  ? 'selected':'' }}>Retired</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Specialization</label>
            <input type="text" name="specialization" value="{{ old('specialization') }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400" placeholder="e.g. Machine Learning, Organic Chemistry">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Years of Experience</label>
            <input type="number" name="experience_years" value="{{ old('experience_years', 0) }}" min="0" max="60"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Monthly Salary ($)</label>
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-gray-400 text-sm">$</span>
                <input type="number" name="salary" value="{{ old('salary') }}" step="0.01" min="0"
                       class="w-full border rounded-xl pl-7 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('salary') border-red-400 @enderror" placeholder="5000.00">
            </div>
            @error('salary')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Bio / About</label>
            <textarea name="bio" rows="3"
                      class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400"
                      placeholder="Brief professional bio and research interests...">{{ old('bio') }}</textarea>
        </div>
    </div>
</div>

<div class="flex items-center space-x-3">
    <button type="submit" class="bg-violet-600 hover:bg-violet-700 text-white px-7 py-2.5 rounded-xl text-sm font-medium transition-all shadow">
        <i class="fas fa-plus mr-2"></i>Add Teacher
    </button>
    <a href="{{ route('admin.teachers.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-2.5 rounded-xl text-sm font-medium transition-all">Cancel</a>
</div>

</form>
</div>

@push('scripts')
<script>
    const photoInput = document.getElementById('photo-input');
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
