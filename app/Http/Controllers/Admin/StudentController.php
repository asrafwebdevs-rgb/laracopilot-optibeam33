<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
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

    private function courses(): array
    {
        return [
            'Bachelor of Science in Computer Science',
            'Bachelor of Science in Information Technology',
            'Bachelor of Science in Business Administration',
            'Bachelor of Science in Nursing',
            'Bachelor of Science in Engineering',
            'Bachelor of Arts in Communication',
            'Bachelor of Science in Accountancy',
            'Bachelor of Science in Education',
        ];
    }

    public function index(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $query = Student::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('first_name',  'like', "%{$s}%")
                  ->orWhere('last_name',  'like', "%{$s}%")
                  ->orWhere('student_id', 'like', "%{$s}%")
                  ->orWhere('email',      'like', "%{$s}%")
                  ->orWhere('course',     'like', "%{$s}%")
                  ->orWhere('department', 'like', "%{$s}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('year_level')) {
            $query->where('year_level', $request->year_level);
        }

        $students    = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $departments = $this->departments();

        // Stats for header
        $totalStudents   = Student::count();
        $activeStudents  = Student::where('status', 'active')->count();
        $graduatedCount  = Student::where('status', 'graduated')->count();

        return view('admin.students.index', compact('students', 'departments', 'totalStudents', 'activeStudents', 'graduatedCount'));
    }

    public function create()
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        $departments = $this->departments();
        $courses     = $this->courses();
        $studentId   = Student::generateStudentId();
        return view('admin.students.create', compact('departments', 'courses', 'studentId'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $validated = $request->validate([
            'student_id'     => 'required|string|unique:students,student_id',
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'email'          => 'required|email|unique:students,email',
            'phone'          => 'nullable|string|max:30',
            'date_of_birth'  => 'nullable|date',
            'gender'         => 'nullable|in:male,female,other',
            'course'         => 'required|string|max:255',
            'department'     => 'required|string|max:255',
            'year_level'     => 'required|integer|min:1|max:6',
            'section'        => 'nullable|string|max:10',
            'gpa'            => 'nullable|numeric|min:0|max:4',
            'status'         => 'required|in:active,inactive,graduated,suspended',
            'address'        => 'nullable|string|max:500',
            'guardian_name'  => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:30',
            'enrollment_date'=> 'nullable|date',
            'photo'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $file              = $request->file('photo');
            $filename          = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $validated['photo'] = $file->storeAs('students', $filename, 'public');
        }

        Student::create($validated);

        return redirect()->route('admin.students.index')->with('success', 'Student enrolled successfully.');
    }

    public function show($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        $student = Student::findOrFail($id);
        return view('admin.students.show', compact('student'));
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        $student     = Student::findOrFail($id);
        $departments = $this->departments();
        $courses     = $this->courses();
        return view('admin.students.edit', compact('student', 'departments', 'courses'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'student_id'     => 'required|string|unique:students,student_id,' . $id,
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'email'          => 'required|email|unique:students,email,' . $id,
            'phone'          => 'nullable|string|max:30',
            'date_of_birth'  => 'nullable|date',
            'gender'         => 'nullable|in:male,female,other',
            'course'         => 'required|string|max:255',
            'department'     => 'required|string|max:255',
            'year_level'     => 'required|integer|min:1|max:6',
            'section'        => 'nullable|string|max:10',
            'gpa'            => 'nullable|numeric|min:0|max:4',
            'status'         => 'required|in:active,inactive,graduated,suspended',
            'address'        => 'nullable|string|max:500',
            'guardian_name'  => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:30',
            'enrollment_date'=> 'nullable|date',
            'photo'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                Storage::disk('public')->delete($student->photo);
            }
            $file              = $request->file('photo');
            $filename          = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $validated['photo'] = $file->storeAs('students', $filename, 'public');
        } else {
            if ($request->boolean('remove_photo')) {
                if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                    Storage::disk('public')->delete($student->photo);
                }
                $validated['photo'] = null;
            } else {
                unset($validated['photo']);
            }
        }

        $student->update($validated);

        return redirect()->route('admin.students.index')->with('success', 'Student record updated successfully.');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $student = Student::findOrFail($id);

        if ($student->photo && Storage::disk('public')->exists($student->photo)) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete();

        return redirect()->route('admin.students.index')->with('success', 'Student record deleted.');
    }
}