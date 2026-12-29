<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Student;
use App\Models\User;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Exam;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalStudents = Student::count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses  = Classroom::count();
        $totalSubjects = Subject::count();

        $submittedGrades = Grade::where('status', 'submitted')->count();
        $draftGrades     = Grade::where('status', 'draft')->count();

        $recentStudents = Student::with(['user', 'classroom'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalStudents', 'totalTeachers', 'totalClasses', 'totalSubjects',
            'submittedGrades', 'draftGrades', 'recentStudents'
        ));
    }

    // 1. Manage Students List
public function students(Request $request)
{
    $classrooms      = Classroom::all();
    $subjects        = Subject::all();
    $selectedClassId = $request->query('class_id');

    $students = Student::with(['user', 'classroom', 'subjects'])
        ->when($selectedClassId, function ($query) use ($selectedClassId) {
            $query->where('class_id', $selectedClassId);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.students', compact('students', 'classrooms', 'subjects', 'selectedClassId'));
}

public function storeStudent(Request $request)
{
    $request->validate([
        'name'                  => 'required|string|max:255',
        'admission_number'      => 'required|string|unique:students,admission_number',
        'class_id'              => 'required|exists:classes,id',
        'date_of_birth'         => 'nullable|date',
        'gender'                => 'nullable|string|max:20',
        'fee_balance'           => 'nullable|numeric|min:0',
        'photo'                 => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'guardian_name'         => 'required|string|max:255',
        'guardian_phone'        => 'required|string|max:30',
        'guardian_relationship' => 'required|string|max:50',
        'guardian_email'        => 'nullable|email|max:255',
        'pslc_number'           => 'nullable|string|max:100',
        'national_id'           => 'nullable|string|max:100',
        'academic_year'         => 'nullable|string|max:20',
        'subjects'              => 'nullable|array',
        'subjects.*'            => 'exists:subjects,id',
    ]);

    DB::transaction(function () use ($request) {
        $slug  = Str::slug($request->admission_number, '.');
        $email = $slug . '@school.com';

        $user = User::create([
            'name'                 => $request->name,
            'email'                => $email,
            'password'             => Hash::make('password'),
            'role'                 => 'student',
            'must_change_password' => true,
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('profile_pictures', 'public');
        }

        $student = Student::create([
            'user_id'               => $user->id,
            'admission_number'      => $request->admission_number,
            'class_id'              => $request->class_id,
            'parent_name'           => $request->guardian_name,
            'parent_phone'          => $request->guardian_phone,
            'date_of_birth'         => $request->date_of_birth,
            'gender'                => $request->gender,
            'fee_balance'           => $request->fee_balance ?? 50000,
            'photo_path'            => $photoPath,
            'guardian_name'         => $request->guardian_name,
            'guardian_phone'        => $request->guardian_phone,
            'guardian_relationship' => $request->guardian_relationship,
            'guardian_email'        => $request->guardian_email,
            'pslc_number'           => $request->pslc_number,
            'national_id'           => $request->national_id,
            'academic_year'         => $request->academic_year ?? date('Y'),
        ]);

        if ($request->filled('subjects')) {
            $student->subjects()->sync($request->subjects);
        }
        
    });

    return redirect()->route('admin.students')
        ->with('success', 'Student registered successfully. Initial login password: password');
}

    // 3. Update Student Details
public function updateStudent(Request $request, Student $student)
{
    $request->validate([
        'name'                  => 'required|string|max:255',
        'class_id'              => 'required|exists:classes,id',
        'date_of_birth'         => 'nullable|date',
        'gender'                => 'nullable|string|max:20',
        'fee_balance'           => 'nullable|numeric|min:0',
        'photo'                 => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'guardian_name'         => 'required|string|max:255',
        'guardian_phone'        => 'required|string|max:30',
        'guardian_relationship' => 'required|string|max:50',
        'guardian_email'        => 'nullable|email|max:255',
        'pslc_number'           => 'nullable|string|max:100',
        'national_id'           => 'nullable|string|max:100',
        'academic_year'         => 'nullable|string|max:20',
        'subjects'              => 'nullable|array',
        'subjects.*'            => 'exists:subjects,id',
    ]);

    DB::transaction(function () use ($request, $student) {
        // Update linked user name
        if ($student->user) {
            $student->user->update(['name' => $request->name]);
        }

        $student->class_id              = $request->class_id;
        $student->date_of_birth         = $request->date_of_birth;
        $student->gender                = $request->gender;
        $student->fee_balance           = $request->fee_balance ?? $student->fee_balance;
        $student->guardian_name         = $request->guardian_name;
        $student->guardian_phone        = $request->guardian_phone;
        $student->guardian_relationship = $request->guardian_relationship;
        $student->guardian_email        = $request->guardian_email;
        $student->pslc_number           = $request->pslc_number;
        $student->national_id           = $request->national_id;
        $student->academic_year         = $request->academic_year;

        // Keep legacy NOT NULL parent columns in sync
        $student->parent_name  = $request->guardian_name;
        $student->parent_phone = $request->guardian_phone;

        if ($request->hasFile('photo')) {
            if ($student->photo_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($student->photo_path);
            }
            $student->photo_path = $request->file('photo')->store('profile_pictures', 'public');
        }

        $student->save();

        $student->subjects()->sync($request->subjects ?? []);
    });

    return back()->with('success', 'Student details updated successfully.');
}

    // 4. Delete Student
    public function destroyStudent(Student $student)
    {
        $student->user->delete(); // cascade deletes student record
        return back()->with('success', 'Student removed.');
    }

    // 5. Results Review Queue for Admin/HoD
public function results()
{
    $exams = Exam::all();

    $submittedGrades = Grade::with(['exam', 'student.user', 'subject', 'teacher'])
        ->where('status', 'submitted')
        ->get();

    $submittedByExam = $submittedGrades->groupBy('exam_id');

    return view('admin.results', compact('exams', 'submittedByExam'));
}

public function approveResults($exam_id)
{
    $updated = Grade::where('exam_id', $exam_id)
        ->where('status', 'submitted')
        ->update([
            'status' => 'approved',
            'submitted_at' => now(),
        ]);

    if ($updated === 0) {
        return back()->with('error', 'No submitted grades found for this exam.');
    }

    return back()->with('success', "Approved {$updated} grades for this exam.");
}
    public function storeTeacher(Request $request)
{
    $request->validate([
        'name'              => 'required|string|max:255',
        'employment_number' => 'required|string|max:100|unique:users,employment_number',
        'department' => 'required|string|in:Sciences, Humanities,Languages',
        'subjects'          => 'nullable|array',
        'subjects.*'        => 'exists:subjects,id',
    ]);

    DB::transaction(function () use ($request) {
        // Build the login email: {employment_number}{FirstInitial}{Lastname}@school.com
        // Example: TCH001 + John Phiri -> TCH001JPhiri@school.com
        $parts       = preg_split('/\s+/', trim($request->name));
        $firstName   = $parts[0] ?? '';
        $lastName    = count($parts) > 1 ? end($parts) : '';
        $firstInitial = strtoupper(substr($firstName, 0, 1));
        $lastName    = preg_replace('/[^A-Za-z]/', '', $lastName);
        $empClean    = preg_replace('/[^A-Za-z0-9]/', '', $request->employment_number);

        $email = $empClean . $firstInitial . $lastName . '@school.com';

        // Ensure unique email just in case
        $baseEmail = $email;
        $counter = 1;
        while (User::where('email', $email)->exists()) {
            $email = $empClean . $firstInitial . $lastName . $counter . '@school.com';
            $counter++;
        }

        $teacher = User::create([
            'name'                 => $request->name,
            'employment_number'    => $request->employment_number,
            'email'                => $email,
            'password'             => Hash::make('password'),
            'role'                 => 'teacher',
            'department'           => $request->department,
            'must_change_password' => true,
        ]);

        if ($request->filled('subjects')) {
            $teacher->teachingSubjects()->sync($request->subjects);
        }
    });

    return back()->with('success', 'Teacher registered. Login username is shown in the table. Initial password: password');
}
    // ===================== TEACHERS =====================

    public function teachers()
    {
        $teachers = User::where('role', 'teacher')
            ->with('teachingSubjects')
            ->latest()
            ->paginate(10);

        $subjects = Subject::all();

        return view('admin.teachers', compact('teachers', 'subjects'));
    }

    public function destroyTeacher(User $teacher)
    {
        abort_if($teacher->role !== 'teacher', 404);
        $teacher->delete();
        return back()->with('success', 'Teacher removed.');
    }

    // ===================== SUBJECTS =====================

    public function subjects()
    {
        $subjects   = Subject::with(['teachers'])->latest()->paginate(10);
        $classrooms = Classroom::all();
        $teachers   = User::where('role', 'teacher')->get();

        return view('admin.subjects', compact('subjects', 'classrooms', 'teachers'));
    }

        public function storeSubject(Request $request)
{
    $request->validate([
        'name'           => 'required|string|max:255|unique:subjects,name',
        'code'           => 'nullable|string|max:50',
        'department'     => 'required|string|in:Sciences,Humanities,Languages',
        'is_key_subject' => 'nullable|boolean',
        'teacher_id'     => 'nullable|exists:users,id',
    ]);

    $subject = Subject::create([
        'name'           => $request->name,
        'code'           => $request->code,
        'department'     => $request->department,
        'is_key_subject' => $request->boolean('is_key_subject'),
    ]);

    if ($request->filled('teacher_id')) {
        $subject->teachers()->syncWithoutDetaching([$request->teacher_id]);
    }

    return back()->with('success', 'Subject created successfully.');
}

    public function destroySubject(Subject $subject)
    {
        $subject->delete();
        return back()->with('success', 'Subject removed.');
    }

    public function updateTeacher(Request $request, User $teacher)
{
    abort_if($teacher->role !== 'teacher', 404);

    $request->validate([
        'name'              => 'required|string|max:255',
        'employment_number' => 'required|string|max:100|unique:users,employment_number,' . $teacher->id,
        'department'        => 'required|string|max:100',
        'photo'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'subjects'          => 'nullable|array',
        'subjects.*'        => 'exists:subjects,id',
    ]);

    DB::transaction(function () use ($request, $teacher) {
        $teacher->name              = $request->name;
        $teacher->employment_number = $request->employment_number;
        $teacher->department        = $request->department;

        if ($request->hasFile('photo')) {
            // delete old photo if it exists
            if ($teacher->photo_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($teacher->photo_path);
            }
            $teacher->photo_path = $request->file('photo')->store('profile_pictures', 'public');
        }

        $teacher->save();

        // Sync subjects taught
        $teacher->teachingSubjects()->sync($request->subjects ?? []);
    });

    return back()->with('success', 'Teacher details updated successfully.');
}


// the following public function will perform the data analytics in the system
public function analytics(Request $request)
{
    $classrooms      = Classroom::orderBy('name')->get();
    $selectedClassId = $request->query('class_id');

    $charts = [
        'subjectAverages' => [], // ['Mathematics' => 72.5, ...]
        'gradeDistribution' => [
            'Distinction' => 0,
            'Credit' => 0,
            'Pass' => 0,
            'Fail' => 0,
        ],
        'studentAverages' => [], // ['Pemphero Chisale' => 65.2, ...]
        'totalGrades' => 0,
        'classAverage' => 0,
    ];

    if ($selectedClassId) {
        // Only APPROVED grades for students in this class
        $grades = Grade::with(['student.user', 'subject'])
            ->where('status', 'approved')
            ->whereHas('student', function ($q) use ($selectedClassId) {
                $q->where('class_id', $selectedClassId);
            })
            ->get();

        $charts['totalGrades'] = $grades->count();

        if ($grades->count() > 0) {
            $charts['classAverage'] = round($grades->avg('marks'), 1);

            // Average marks per subject
            $bySubject = $grades->groupBy(fn ($g) => $g->subject->name ?? 'Unknown');
            foreach ($bySubject as $subjectName => $subjectGrades) {
                $charts['subjectAverages'][$subjectName] = round($subjectGrades->avg('marks'), 1);
            }

            // Grade letter distribution
            foreach ($grades as $g) {
                $letter = strtolower($g->grade_letter ?? 'fail');
                if (str_contains($letter, 'distinction')) {
                    $charts['gradeDistribution']['Distinction']++;
                } elseif (str_contains($letter, 'credit')) {
                    $charts['gradeDistribution']['Credit']++;
                } elseif (str_contains($letter, 'pass')) {
                    $charts['gradeDistribution']['Pass']++;
                } else {
                    $charts['gradeDistribution']['Fail']++;
                }
            }

            // Average per student
            $byStudent = $grades->groupBy(fn ($g) => $g->student->user->name ?? 'Unknown');
            foreach ($byStudent as $studentName => $studentGrades) {
                $charts['studentAverages'][$studentName] = round($studentGrades->avg('marks'), 1);
            }
        }
    }

    return view('admin.analytics', compact('classrooms', 'selectedClassId', 'charts'));
}
}