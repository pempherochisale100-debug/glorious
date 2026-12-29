<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Exam;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Wrap in a transaction for data integrity
        DB::transaction(function () {
            
            // 1. Create Admin
            User::create([
                'name' => 'Director James',
                'email' => 'director@school.com',
                'password' => Hash::make('password'),
                'role' => 'head_teacher',
            ]);

            // 2. Create Classes
            $form1 = Classroom::create(['name' => 'Form 1A', 'level' => 'Junior']);
            $form2 = Classroom::create(['name' => 'Form 2A', 'level' => 'Junior']);
            $form3 = Classroom::create(['name' => 'Form 3A', 'level' => 'Senior']);
            $form4 = Classroom::create(['name' => 'Form 4A', 'level' => 'Senior']);

            // 3. Create Subjects
            $subjectData = [
                ['name' => 'English', 'department' => 'Languages', 'is_key_subject' => true],
                ['name' => 'Chichewa', 'department' => 'Languages', 'is_key_subject' => true],
                ['name' => 'Mathematics', 'department' => 'Sciences', 'is_key_subject' => true],
                ['name' => 'Biology', 'department' => 'Sciences', 'is_key_subject' => true],
                ['name' => 'Agriculture', 'department' => 'Sciences', 'is_key_subject' => true],
                ['name' => 'History', 'department' => 'Humanities', 'is_key_subject' => false],
                ['name' => 'Geography', 'department' => 'Humanities', 'is_key_subject' => false],
            ];
            foreach ($subjectData as $sub) {
                Subject::create($sub);
            }

            // Grab the subject IDs dynamically for assignments
            $coreSubjects = Subject::whereIn('name', ['English', 'Chichewa', 'Mathematics', 'Biology', 'Agriculture'])->pluck('id');

            // 4. Create Exams
            Exam::create(['name' => 'End of Term 1', 'type' => 'end_term', 'academic_year' => '2025/2026', 'status' => 'draft']);
            Exam::create(['name' => 'Mid-Term Exam', 'type' => 'mid_term', 'academic_year' => '2025/2026', 'status' => 'draft']);
            Exam::create(['name' => 'Mock Examinations', 'type' => 'mock', 'academic_year' => '2025/2026', 'status' => 'draft']);

            // 5. Create a Teacher
            $teacher = User::create([
                'name' => 'Mr. Phiri',
                'email' => 'teacher@school.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'department' => 'Sciences',
            ]);
        // Assign Mr. Phiri to Sciences subjects
        $scienceSubjects = Subject::where('department', 'Sciences')->pluck('id');
        $teacher->teachingSubjects()->attach($scienceSubjects);

            // 6. Create the primary test student (Pemphero)
            $studentUser = User::create([
                'name' => 'Pemphero Chisale',
                'email' => 'student@school.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);

            $pemphero = Student::create([
                'user_id' => $studentUser->id,
                'admission_number' => 'MUBAS/2026/001',
                'class_id' => $form4->id,
                'parent_name' => 'Mr. Chisale Sr.',
                'parent_phone' => '+265999123456',
                'fee_balance' => 50000.00, // He owes 50k
            ]);
            
            // Assign core subjects to Pemphero
            $pemphero->subjects()->attach($coreSubjects);

            // 7. Create Multiple Students for Each Class
            $classes = Classroom::all();
            $firstNames = ['John', 'Mary', 'Chisomo', 'Tadala', 'Kelvin', 'Grace', 'Mphatso', 'Alinafe'];
            $lastNames = ['Banda', 'Phiri', 'Mwale', 'Gondwe', 'Kaunda', 'Chirwa'];

            foreach ($classes as $class) {
                for ($i = 1; $i <= 5; $i++) {
                    $user = User::create([
                        'name' => $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)],
                        'email' => 'student' . $class->id . $i . '@school.com',
                        'password' => Hash::make('password'),
                        'role' => 'student',
                    ]);

                    $newStudent = Student::create([
                        'user_id' => $user->id,
                        'admission_number' => 'MUBAS/' . $class->id . '/00' . $i,
                        'class_id' => $class->id,
                        'parent_name' => 'Parent of ' . $user->name,
                        'parent_phone' => '+265999000111',
                        'fee_balance' => rand(0, 1) ? 0 : 50000, 
                    ]);

                    // Assign core subjects dynamically to every student
                    $newStudent->subjects()->attach($coreSubjects);
                }
            }
        });
    }
}