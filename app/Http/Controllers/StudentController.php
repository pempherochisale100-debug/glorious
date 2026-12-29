<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Exam;
use App\Models\Grade;

class StudentController extends Controller
{
    private function currentStudent()
    {
        return Student::with(['user', 'classroom', 'subjects'])
            ->where('user_id', Auth::id())
            ->firstOrFail();
    }

    // 1. Home / Dashboard
    public function dashboard()
    {
        $student = $this->currentStudent();

        $latestGrade = Grade::where('student_id', $student->id)
            ->latest('exam_id')
            ->first();

        $latestExam = $latestGrade ? Exam::find($latestGrade->exam_id) : null;

        return view('student.dashboard', compact('student', 'latestExam'));
    }

    // 2. School Fees
    public function fees()
    {
        $student = $this->currentStudent();
        return view('student.fees', compact('student'));
    }

    // 3. Assessments & Marks
    public function assessments(Request $request)
    {
        $student = $this->currentStudent();
        $exams = Exam::all();
        $selectedExamId = $request->query('exam_id') ?? optional($exams->last())->id;
        $selectedExam = Exam::find($selectedExamId);

        $grades = Grade::with('subject')
            ->where('student_id', $student->id)
            ->when($selectedExamId, fn ($q) => $q->where('exam_id', $selectedExamId))
            ->get();

        $totalSubjects = $grades->count();
        $totalPoints = $grades->sum('points');
        $averageMarks = $totalSubjects > 0 ? round($grades->avg('marks'), 1) : 0;

        return view('student.assessments', compact(
            'student', 'exams', 'selectedExamId', 'selectedExam',
            'grades', 'totalSubjects', 'totalPoints', 'averageMarks'
        ));
    }

    // 4. Exam Results Summary
    public function results()
    {
        $student = $this->currentStudent();
        $resultsByExam = Grade::with('subject', 'exam')
            ->where('student_id', $student->id)
            ->get()
            ->groupBy('exam_id');

        return view('student.results', compact('student', 'resultsByExam'));
    }

    // 5. Printable Result Slip
    public function slip(Request $request)
    {
        $student = $this->currentStudent();
        $exams = Exam::all();
        $selectedExamId = $request->query('exam_id') ?? optional($exams->last())->id;
        $selectedExam = Exam::find($selectedExamId);

        $grades = Grade::with('subject')
            ->where('student_id', $student->id)
            ->where('exam_id', $selectedExamId)
            ->get();

        $totalPoints = $grades->sum('points');
        $averageMarks = $grades->count() > 0 ? round($grades->avg('marks'), 1) : 0;

        return view('student.slip', compact(
            'student', 'exams', 'selectedExamId', 'selectedExam', 'grades', 'totalPoints', 'averageMarks'
        ));
    }

    // 6. Grade Appeals
    public function appeals()
    {
        $student = $this->currentStudent();
        $grades = Grade::with('subject', 'exam')
            ->where('student_id', $student->id)
            ->get();

        return view('student.appeals', compact('student', 'grades'));
    }

    // Show the read-only student profile
public function profile()
{
    $student = $this->currentStudent(); // already loads user, classroom, subjects
    return view('student.profile', compact('student'));
}

// Update only login credentials: name (username display), email, password
public function updateCredentials(Request $request)
{
    $user = Auth::user();

    $data = $request->validate([
        'name'  => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        'current_password' => ['nullable', 'required_with:password', 'current_password'],
        'password' => ['nullable', 'confirmed', 'min:8'],
    ]);

    $user->name  = $data['name'];
    $user->email = $data['email'];

    if (!empty($data['password'])) {
        $user->password = bcrypt($data['password']);
    }

    $user->save();

    return back()->with('success', 'Login credentials updated successfully.');
}
}