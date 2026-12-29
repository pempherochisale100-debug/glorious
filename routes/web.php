<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// 1. The Smart Redirect (When user logs in or visits the root URL)
Route::get('/', function () {
    if (!auth()->check()) {
        return redirect('/login');
    }

    $role = auth()->user()->role;

    if ($role === 'student') {
        return redirect()->route('student.dashboard');
    } elseif ($role === 'teacher') {
        return redirect()->route('teacher.dashboard');
    } elseif ($role === 'head_teacher' || $role === 'deputy' || $role === 'hod' || $role === 'senate') {
        return redirect()->route('admin.dashboard');
    }

    return redirect('/login');
});

// 2. Student Routes
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/student/fees', [StudentController::class, 'fees'])->name('student.fees');
    Route::get('/student/assessments', [StudentController::class, 'assessments'])->name('student.assessments');
    Route::get('/student/results', [StudentController::class, 'results'])->name('student.results');
    Route::get('/student/result-slip', [StudentController::class, 'slip'])->name('student.slip');
    Route::get('/student/grade-appeals', [StudentController::class, 'appeals'])->name('student.appeals');

    Route::get('/student/profile', [StudentController::class, 'profile'])->name('student.profile');
    Route::put('/student/credentials', [StudentController::class, 'updateCredentials'])->name('student.credentials.update');

    // Inside the 'role:student' group
    Route::get('/student/help', function () {return view('help.student');})->name('student.help');

    });

// 3. Teacher Routes
Route::middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('/teacher/dashboard', function () {
        return view('teacher.dashboard');
    })->name('teacher.dashboard');
    
    // Marks Capture Flow
    Route::get('/teacher/upload-marks', [GradeController::class, 'index'])->name('grades.create');
    Route::get('/teacher/upload-marks/{student_id}/{exam_id}', [GradeController::class, 'edit'])->name('grades.edit');
    Route::post('/teacher/upload-marks', [GradeController::class, 'store'])->name('grades.store');
    
    // Student Directory & Results
    Route::get('/teacher/my-students', [TeacherController::class, 'myStudents'])->name('teacher.students');
    Route::get('/teacher/class-results', [TeacherController::class, 'classResults'])->name('teacher.results');
    // Review captured marks
Route::get('/teacher/review-grades', [TeacherController::class, 'reviewGrades'])->name('teacher.review');
Route::get('/teacher/review-grades/{student_id}/{exam_id}', [TeacherController::class, 'reviewStudent'])->name('teacher.review.student');

// route for help menu
// Inside the 'role:teacher' group
Route::get('/teacher/help', function () {
    return view('help.teacher');
})->name('teacher.help');

// Correction (only draft)
Route::put('/teacher/grades/{grade}', [GradeController::class, 'update'])->name('grades.update');

// Submit whole class results for an exam to the HoD
Route::post('/teacher/submit-results/{exam_id}', [TeacherController::class, 'submitResults'])->name('teacher.submit');

Route::get('/teacher/profile', [TeacherController::class, 'profile'])->name('teacher.profile');
Route::put('/teacher/credentials', [TeacherController::class, 'updateCredentials'])->name('teacher.credentials.update');
});

// 4. Admin Routes (Head Teacher, Deputy, HoDs, Senate)


Route::middleware(['auth', 'role:head_teacher,deputy,hod,senate'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // route for the help menu 
    // Inside the admin group (head_teacher, deputy, hod, senate)
Route::get('/admin/help', function () {
    return view('help.admin');
})->name('admin.help');

// route for the class analytics 
Route::get('/admin/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');

    // Manage Students
    Route::get('/admin/students', [AdminController::class, 'students'])->name('admin.students');
    Route::post('/admin/students', [AdminController::class, 'storeStudent'])->name('admin.students.store');
    Route::put('/admin/students/{student}', [AdminController::class, 'updateStudent'])->name('admin.students.update');
    Route::delete('/admin/students/{student}', [AdminController::class, 'destroyStudent'])->name('admin.students.destroy');

    // Manage Teachers
    Route::get('/admin/teachers', [AdminController::class, 'teachers'])->name('admin.teachers');
    Route::post('/admin/teachers', [AdminController::class, 'storeTeacher'])->name('admin.teachers.store');
    Route::delete('/admin/teachers/{teacher}', [AdminController::class, 'destroyTeacher'])->name('admin.teachers.destroy');

    // Manage Subjects
    Route::get('/admin/subjects', [AdminController::class, 'subjects'])->name('admin.subjects');
    Route::post('/admin/subjects', [AdminController::class, 'storeSubject'])->name('admin.subjects.store');
    Route::delete('/admin/subjects/{subject}', [AdminController::class, 'destroySubject'])->name('admin.subjects.destroy');

    // Approve Results
    Route::get('/admin/results', [AdminController::class, 'results'])->name('admin.results');
    Route::post('/admin/results/{exam_id}/approve', [AdminController::class, 'approveResults'])->name('admin.results.approve');

    // route for updating the teacher details
    Route::put('/admin/teachers/{teacher}', [AdminController::class, 'updateTeacher'])->name('admin.teachers.update');

    Route::put('/admin/students/{student}', [AdminController::class, 'updateStudent'])->name('admin.students.update');

    });

// 5. Breeze Profile Routes (Keep these at the bottom)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';