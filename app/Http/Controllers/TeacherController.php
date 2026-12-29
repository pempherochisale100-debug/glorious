<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Exam;
use App\Models\Classroom;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    // Show students in the teacher's class (with search)
public function myStudents(Request $request)
{
    $search          = $request->query('search');
    $selectedClassId = $request->query('class_id');

    // Subjects this teacher teaches
    $teacherSubjectIds = Auth::user()->teachingSubjects->pluck('id');

    // Only classes that have students taking this teacher's subjects
    $classrooms = \App\Models\Classroom::whereHas('students', function ($q) use ($teacherSubjectIds) {
        $q->whereHas('subjects', fn ($s) => $s->whereIn('subjects.id', $teacherSubjectIds));
    })->get();

    $students = collect();

    if ($selectedClassId) {
        $students = Student::with(['user', 'classroom'])
            ->where('class_id', $selectedClassId)
            ->whereHas('subjects', fn ($q) => $q->whereIn('subjects.id', $teacherSubjectIds))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                       ->orWhere('admission_number', 'like', "%{$search}%");
                });
            })
            ->paginate(10)
            ->withQueryString();
    }

    return view('teacher.students', compact('students', 'classrooms', 'selectedClassId', 'search'));
}
    // Show results for submission to HoD
    public function classResults()
    {
        $exams = Exam::all();
        $teacherSubjects = Auth::user()->teachingSubjects;
        
        return view('teacher.results', compact('exams', 'teacherSubjects'));
    }
    // List students whose marks have been captured (fully graded) for a selected exam
public function reviewGrades(Request $request)
{
    $exams = Exam::all();
    $selectedExamId = $request->query('exam_id');
    $students = collect();

    if ($selectedExamId) {
        $teacherSubjectIds = Auth::user()->teachingSubjects->pluck('id');

        $allStudents = Student::with(['user', 'classroom', 'subjects'])->get();

        $students = $allStudents->filter(function ($student) use ($selectedExamId, $teacherSubjectIds) {
            $relevant = $student->subjects->whereIn('id', $teacherSubjectIds);
            if ($relevant->isEmpty()) return false;

            $graded = Grade::where('student_id', $student->id)
                           ->where('exam_id', $selectedExamId)
                           ->whereIn('subject_id', $relevant->pluck('id'))
                           ->count();

            // Fully graded = every relevant subject has a mark
            return $graded === $relevant->count();
        });
    }

    return view('teacher.review_grades', compact('exams', 'students', 'selectedExamId'));
}

// View a single graded student's profile + marks
public function reviewStudent($student_id, $exam_id)
{
    $student = Student::with(['user', 'classroom', 'subjects'])->findOrFail($student_id);
    $exam = Exam::findOrFail($exam_id);

    $teacherSubjectIds = Auth::user()->teachingSubjects->pluck('id');

    $grades = Grade::with('subject')
        ->where('student_id', $student_id)
        ->where('exam_id', $exam_id)
        ->whereIn('subject_id', $teacherSubjectIds)
        ->get();

    $alreadySubmitted = $grades->every(fn ($g) => $g->status === 'submitted');

    return view('teacher.review_student', compact('student', 'exam', 'grades', 'alreadySubmitted'));
}

// Submit all draft marks for this exam to the HoD
public function submitResults($exam_id)
{
    $teacherSubjectIds = Auth::user()->teachingSubjects->pluck('id');

    $updated = Grade::where('exam_id', $exam_id)
        ->where('teacher_id', Auth::id())
        ->whereIn('subject_id', $teacherSubjectIds)
        ->where('status', 'draft')
        ->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

    return back()->with('success', "Submitted {$updated} grades to the HoD.");
}

public function profile()
{
    return view('teacher.profile', ['teacher' => Auth::user()]);
}

public function updateCredentials(Request $request)
{
    $user = Auth::user();
    $data = $request->validate([
        'name'              => ['required', 'string', 'max:255'],
        'email'             => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        'current_password'  => ['nullable', 'required_with:password', 'current_password'],
        'password'          => ['nullable', 'confirmed', 'min:8'],
    ]);

    $user->name  = $data['name'];
    $user->email = $data['email'];

    if (!empty($data['password'])) {
        $user->password             = bcrypt($data['password']);
        $user->must_change_password = false;
    }

    $user->save();

    return back()->with('success', 'Credentials updated.');
}
}