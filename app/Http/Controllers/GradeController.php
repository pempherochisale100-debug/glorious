<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Exam;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    /**
     * Show the list of students who have NOT been fully graded for the selected exam.
     */
     public function index(Request $request)
{
    $exams = Exam::all();
    $selectedExamId = $request->query('exam_id');
    $students = collect();

    if ($selectedExamId) {
        // Subjects this teacher is allowed to teach
        $teacherSubjectIds = Auth::user()->teachingSubjects->pluck('id');

        $allStudents = Student::with(['user', 'subjects'])->get();

        $students = $allStudents->filter(function ($student) use ($selectedExamId, $teacherSubjectIds) {
            // Subjects this student takes that belong to this teacher
            $relevant = $student->subjects->whereIn('id', $teacherSubjectIds);

            if ($relevant->isEmpty()) {
                return false; // teacher teaches none of this student's subjects
            }

            $gradedSubjectIds = Grade::where('student_id', $student->id)
                                     ->where('exam_id', $selectedExamId)
                                     ->pluck('subject_id');

            // Keep student only if at least one of the teacher's relevant subjects is ungraded
            return $relevant->pluck('id')->diff($gradedSubjectIds)->isNotEmpty();
        });
    }

    return view('teacher.upload_marks', compact('exams', 'students', 'selectedExamId'));
}

    /**
     * Show the form to enter marks for a specific student.
     */
        public function edit($student_id, $exam_id)
    {
        $student = Student::with('user', 'subjects')->findOrFail($student_id);
        $exam = Exam::findOrFail($exam_id);
        
        // 1. Get the IDs of subjects this teacher is allowed to teach
        $teacherSubjectIds = Auth::user()->teachingSubjects->pluck('id');

        // 2. Get subjects this student takes that HAVEN'T been graded yet
        $gradedSubjectIds = Grade::where('student_id', $student_id)
                                 ->where('exam_id', $exam_id)
                                 ->pluck('subject_id');

        // 3. Filter: Student takes it AND Teacher teaches it AND it's not graded yet
        $subjectsToGrade = $student->subjects
            ->whereIn('id', $teacherSubjectIds)
            ->whereNotIn('id', $gradedSubjectIds);

        return view('teacher.enter_marks', compact('student', 'exam', 'subjectsToGrade'));
    }

    /**
     * Save the marks for the student.
     */
    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'student_id' => 'required|exists:students,id',
            'marks' => 'required|array',
        ]);

        foreach ($request->marks as $subject_id => $mark) {
            if ($mark === null || $mark === '') continue;

            // MSCE Grading Logic
            $points = 9; 
            $grade_letter = 'F';

            if ($mark >= 80) { $points = 1; $grade_letter = 'Distinction'; }
            elseif ($mark >= 75) { $points = 2; $grade_letter = 'Distinction'; }
            elseif ($mark >= 70) { $points = 3; $grade_letter = 'Credit'; }
            elseif ($mark >= 65) { $points = 4; $grade_letter = 'Credit'; }
            elseif ($mark >= 60) { $points = 5; $grade_letter = 'Credit'; }
            elseif ($mark >= 55) { $points = 6; $grade_letter = 'Credit'; }
            elseif ($mark >= 50) { $points = 7; $grade_letter = 'Pass'; }
            elseif ($mark >= 40) { $points = 8; $grade_letter = 'Pass'; }

            Grade::updateOrCreate(
                [
                    'student_id' => $request->student_id,
                    'subject_id' => $subject_id,
                    'exam_id' => $request->exam_id,
                ],
                [
                    'teacher_id' => Auth::id(),
                    'marks' => $mark,
                    'grade_letter' => $grade_letter,
                    'points' => $points,
                ]
            );
        }

        // Audit Trail
        $logMessage = "[" . now() . "] Teacher: " . Auth::user()->name . " entered marks for Student ID: " . $request->student_id . " for Exam ID: " . $request->exam_id . "\n";
        file_put_contents(storage_path('logs/audit.txt'), $logMessage, FILE_APPEND);

        return redirect()->route('grades.create', ['exam_id' => $request->exam_id])
                         ->with('success', 'Marks captured successfully!');
    }
    public function update(Request $request, Grade $grade)
{
    // Locked once submitted
    if ($grade->status === 'submitted') {
        return back()->with('error', 'This mark has already been submitted to the HoD and cannot be changed.');
    }

    $request->validate([
        'marks' => 'required|numeric|min:0|max:100',
    ]);

    $mark = $request->marks;

    $points = 9;
    $grade_letter = 'F';
    if ($mark >= 80) { $points = 1; $grade_letter = 'Distinction'; }
    elseif ($mark >= 75) { $points = 2; $grade_letter = 'Distinction'; }
    elseif ($mark >= 70) { $points = 3; $grade_letter = 'Credit'; }
    elseif ($mark >= 65) { $points = 4; $grade_letter = 'Credit'; }
    elseif ($mark >= 60) { $points = 5; $grade_letter = 'Credit'; }
    elseif ($mark >= 55) { $points = 6; $grade_letter = 'Credit'; }
    elseif ($mark >= 50) { $points = 7; $grade_letter = 'Pass'; }
    elseif ($mark >= 40) { $points = 8; $grade_letter = 'Pass'; }

    $grade->update([
        'marks' => $mark,
        'grade_letter' => $grade_letter,
        'points' => $points,
        'was_corrected' => true,
    ]);

    file_put_contents(storage_path('logs/audit.txt'),
        "[" . now() . "] Teacher: " . Auth::user()->name . " corrected Grade ID: {$grade->id} to {$mark}\n",
        FILE_APPEND);

    return back()->with('success', 'Mark corrected.');
}
}