<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    private function checkAuth()
    {
        if (!session('auth_user_id') || !in_array(session('auth_role'), ['admin', 'superadmin'])) {
            return redirect()->route('login')->with('error', 'Access denied.');
        }
        return null;
    }

    private function departments(): array
    {
        return [
            'College of Computing',
            'College of Business',
            'College of Health Sciences',
            'College of Engineering',
            'College of Arts and Sciences',
            'College of Education',
        ];
    }

    private function designations(): array
    {
        return [
            'Professor',
            'Associate Professor',
            'Assistant Professor',
            'Senior Lecturer',
            'Lecturer',
            'Visiting Faculty',
            'Adjunct Professor',
        ];
    }

    private function qualifications(): array
    {
        return ['Ph.D.', 'Ed.D.', 'M.Sc.', 'M.A.', 'MBA', 'M.Eng.', 'B.Sc.', 'B.A.'];
    }

    public function index(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $query = Teacher::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('first_name',    'like', "%{$s}%")
                  ->orWhere('last_name',   'like', "%{$s}%")
                  ->orWhere('employee_id', 'like', "%{$s}%")
                  ->orWhere('email',       'like', "%{$s}%")
                  ->orWhere('designation', 'like', "%{$s}%")
                  ->orWhere('department',  'like', "%{$s}%")
                  ->orWhere('specialization', 'like', "%{$s}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('designation')) {
            $query->where('designation', $request->designation);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $teachers     = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $departments  = $this->departments();
        $designations = $this->designations();

        $totalTeachers  = Teacher::count();
        $activeTeachers = Teacher::where('status', 'active')->count();
        $onLeaveCount   = Teacher::where('status', 'on_leave')->count();
        $deptCount      = Teacher::distinct('department')->count('department');

        return view('admin.teachers.index', compact(
            'teachers', 'departments', 'designations',
            'totalTeachers', 'activeTeachers', 'onLeaveCount', 'deptCount'
        ));
    }

    public function create()
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        return view('admin.teachers.create', [
            'departments'  => $this->departments(),
            'designations' => $this->designations(),
            'qualifications'=> $this->qualifications(),
            'employeeId'   => Teacher::generateEmployeeId(),
        ]);
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $validated = $request->validate([
            'employee_id'            => 'required|string|unique:teachers,employee_id',
            'first_name'             => 'required|string|max:100',
            'last_name'              => 'required|string|max:100',
            'email'                  => 'required|email|unique:teachers,email',
            'phone'                  => 'nullable|string|max:30',
            'date_of_birth'          => 'nullable|date',
            'gender'                 => 'nullable|in:male,female,other',
            'department'             => 'required|string|max:255',
            'designation'            => 'required|string|max:255',
            'specialization'         => 'nullable|string|max:255',
            'qualification'          => 'nullable|string|max:100',
            'experience_years'       => 'nullable|integer|min:0|max:60',
            'salary'                 => 'nullable|numeric|min:0',
            'status'                 => 'required|in:active,inactive,on_leave,retired',
            'address'                => 'nullable|string|max:500',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone'=> 'nullable|string|max:30',
            'joining_date'           => 'nullable|date',
            'bio'                    => 'nullable|string|max:1000',
            'photo'                  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $file               = $request->file('photo');
            $filename           = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $validated['photo'] = $file->storeAs('teachers', $filename, 'public');
        }

        Teacher::create($validated);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher added successfully.');
    }

    public function show($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        $teacher = Teacher::findOrFail($id);
        return view('admin.teachers.show', compact('teacher'));
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        $teacher = Teacher::findOrFail($id);
        return view('admin.teachers.edit', [
            'teacher'       => $teacher,
            'departments'   => $this->departments(),
            'designations'  => $this->designations(),
            'qualifications'=> $this->qualifications(),
        ]);
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $teacher = Teacher::findOrFail($id);

        $validated = $request->validate([
            'employee_id'            => 'required|string|unique:teachers,employee_id,' . $id,
            'first_name'             => 'required|string|max:100',
            'last_name'              => 'required|string|max:100',
            'email'                  => 'required|email|unique:teachers,email,' . $id,
            'phone'                  => 'nullable|string|max:30',
            'date_of_birth'          => 'nullable|date',
            'gender'                 => 'nullable|in:male,female,other',
            'department'             => 'required|string|max:255',
            'designation'            => 'required|string|max:255',
            'specialization'         => 'nullable|string|max:255',
            'qualification'          => 'nullable|string|max:100',
            'experience_years'       => 'nullable|integer|min:0|max:60',
            'salary'                 => 'nullable|numeric|min:0',
            'status'                 => 'required|in:active,inactive,on_leave,retired',
            'address'                => 'nullable|string|max:500',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone'=> 'nullable|string|max:30',
            'joining_date'           => 'nullable|date',
            'bio'                    => 'nullable|string|max:1000',
            'photo'                  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($teacher->photo && Storage::disk('public')->exists($teacher->photo)) {
                Storage::disk('public')->delete($teacher->photo);
            }
            $file               = $request->file('photo');
            $filename           = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $validated['photo'] = $file->storeAs('teachers', $filename, 'public');
        } else {
            if ($request->boolean('remove_photo')) {
                if ($teacher->photo && Storage::disk('public')->exists($teacher->photo)) {
                    Storage::disk('public')->delete($teacher->photo);
                }
                $validated['photo'] = null;
            } else {
                unset($validated['photo']);
            }
        }

        $teacher->update($validated);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher record updated successfully.');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $teacher = Teacher::findOrFail($id);

        if ($teacher->photo && Storage::disk('public')->exists($teacher->photo)) {
            Storage::disk('public')->delete($teacher->photo);
        }

        $teacher->delete();

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher record deleted.');
    }
}