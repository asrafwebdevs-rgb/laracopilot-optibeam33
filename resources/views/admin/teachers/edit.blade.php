@extends('layouts.app')

@section('title', 'Edit Teacher')
@section('sidebar-color', 'bg-slate-800')
@section('avatar-color', 'bg-blue-500')
@section('page-title', 'Edit Teacher Record')

@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-tachometer-alt w-5"></i><span>Dashboard</span></a>
<a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-users w-5"></i><span>Manage Users</span></a>
<a href="{{ route('admin.listings.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-th-list w-5"></i><span>Listings</span></a>
<a href="{{ route('admin.students.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-white hover:bg-opacity-10 text-sm"><i class="fas fa-user-graduate w-5"></i><span>Students</span></a>
<a href="{{ route('admin.teachers.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg bg-white bg-opacity-10 text-white text-sm"><i class="fas fa-chalkboard-teacher w-5"></i><span>Teachers</span></a>
@endsection

@section('content')
<div class="max-w-4xl">
<form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

{{-- Personal --}}
<div class="bg-white rounded-2xl shadow-sm p-7 mb-5">
    <h3 class="font-bold text-gray-800 mb-5 flex items-center space-x-2">
        <span class="w-7 h-7 bg-violet-100 rounded-lg flex items-center justify-center text-violet-600 text-xs"><i class="fas fa-user"></i></span>
        <span>Personal Information</span>
    </h3>
    <div class="flex flex-col md:flex-row gap-6">
        <div class="flex-shrink-0">
            <label class="block text-xs font-medium text-gray-500 mb-2">Profile Photo</label>
            <div id="photo-zone" onclick="document.getElementById('photo-input').click()"
                 class="w-32 h-32 border-2 border-dashed border-gray-300 rounded-2xl flex items-center justify-center cursor-pointer hover:border-violet-400 transition-all overflow-hidden relative">
                <img id="photo-preview" src="{{ $teacher->photo_url }}" alt="Photo" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-30 flex items-center justify-center transition-all">
                    <i class="fas fa-camera text-white text-xl opacity-0 hover:opacity-100"></i>
                </div>
                <input type="file" id="photo-input" name="photo" accept="image/*" class="hidden">
            </div>
            <label class="flex items-center space-x-1 mt-2 text-xs text-red-500 cursor-pointer">
                <input type="checkbox" name="remove_photo" value="1" id="remove_photo" class="w-3 h-3">
                <span>Remove photo</span>
            </label>
            @error('photo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Employee ID <span class="text-red-500">*</span></label>
                <input type="text" name="employee_id" value="{{ old('employee_id', $teacher->employee_id) }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 font-mono @error('employee_id') border-red-400 @enderror">
                @error('employee_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Joining Date</label>
                <input type="date" name="joining_date" value="{{ old('joining_date', optional($teacher->joining_date)->format('Y-m-d')) }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">First Name <span class="text-red-500">*</span></label>
                <input type="text" name="first_name" value="{{ old('first_name', $teacher->first_name) }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('first_name') border-red-400 @enderror">
                @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Last Name <span class="text-red-500">*</span></label>
                <input type="text" name="last_name" value="{{ old('last_name', $teacher->last_name) }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('last_name') border-red-400 @enderror">
                @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($teacher->date_of_birth)->format('Y-m-d')) }}"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Gender</label>
                <select name="gender" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    <option value="">Select gender</option>
                    <option value="male"   {{ old('gender',$teacher->gender)==='male'   ? 'selected':'' }}>Male</option>
                    <option value="female" {{ old('gender',$teacher->gender)==='female' ? 'selected':'' }}>Female</option>
                    <option value="other"  {{ old('gender',$teacher->gender)==='other'  ? 'selected':'' }}>Other</option>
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
            <input type="email" name="email" value="{{ old('email', $teacher->email) }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('email') border-red-400 @enderror">
            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $teacher->phone) }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Address</label>
            <input type="text" name="address" value="{{ old('address', $teacher->address) }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Emergency Contact Name</label>
            <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $teacher->emergency_contact_name) }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Emergency Contact Phone</label>
            <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $teacher->emergency_contact_phone) }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
        </div>
    </div>
</div>

{{-- Professional --}}
<div class="bg-white rounded-2xl shadow-sm p-7 mb-5">
    <h3 class="font-bold text-gray-800 mb-5 flex items-center space-x-2">
        <span class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-xs"><i class="fas fa-briefcase"></i></span>
        <span>Professional Information</span>
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Department <span class="text-red-500">*</span></label>
            <select name="department" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                @foreach($departments as $d)
                <option value="{{ $d }}" {{ old('department',$teacher->department)===$d ? 'selected':'' }}>{{ $d }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Designation <span class="text-red-500">*</span></label>
            <select name="designation" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                @foreach($designations as $desig)
                <option value="{{ $desig }}" {{ old('designation',$teacher->designation)===$desig ? 'selected':'' }}>{{ $desig }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Qualification</label>
            <select name="qualification" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                <option value="">Select qualification</option>
                @foreach($qualifications as $q)
                <option value="{{ $q }}" {{ old('qualification',$teacher->qualification)===$q ? 'selected':'' }}>{{ $q }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Status <span class="text-red-500">*</span></label>
            <select name="status" class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                <option value="active"   {{ old('status',$teacher->status)==='active'   ? 'selected':'' }}>Active</option>
                <option value="inactive" {{ old('status',$teacher->status)==='inactive' ? 'selected':'' }}>Inactive</option>
                <option value="on_leave" {{ old('status',$teacher->status)==='on_leave' ? 'selected':'' }}>On Leave</option>
                <option value="retired"  {{ old('status',$teacher->status)==='retired'  ? 'selected':'' }}>Retired</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Specialization</label>
            <input type="text" name="specialization" value="{{ old('specialization', $teacher->specialization) }}"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Years of Experience</label>
            <input type="number" name="experience_years" value="{{ old('experience_years', $teacher->experience_years) }}" min="0" max="60"
                   class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Monthly Salary ($)</label>
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-gray-400 text-sm">$</span>
                <input type="number" name="salary" value="{{ old('salary', $teacher->salary) }}" step="0.01" min="0"
                       class="w-full border rounded-xl pl-7 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
            </div>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-gray-600 mb-1">Bio / About</label>
            <textarea name="bio" rows="3"
                      class="w-full border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('bio', $teacher->bio) }}</textarea>
        </div>
    </div>
</div>

<div class="flex items-center space-x-3">
    <button type="submit" class="bg-violet-600 hover:bg-violet-700 text-white px-7 py-2.5 rounded-xl text-sm font-medium transition-all shadow">
        <i class="fas fa-save mr-2"></i>Update Teacher
    </button>
    <a href="{{ route('admin.teachers.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-2.5 rounded-xl text-sm font-medium transition-all">Cancel</a>
</div>

</form>
</div>

@push('scripts')
<script>
    const photoInput = document.getElementById('photo-input');
    const photoPreview = document.getElementById('photo-preview');
    photoInput.addEventListener('change', function () {
        if (!this.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => { photoPreview.src = e.target.result; };
        reader.readAsDataURL(this.files[0]);
    });
    document.getElementById('remove_photo').addEventListener('change', function () {
        photoPreview.style.opacity = this.checked ? '0.3' : '1';
    });
</script>
@endpush
@endsection
