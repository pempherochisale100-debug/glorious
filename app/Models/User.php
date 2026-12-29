<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

protected $fillable = [
    'name', 'email', 'password', 'role', 'department',
    'employment_number', 'photo_path', 'must_change_password',
];

protected $casts = [
    'email_verified_at'    => 'datetime',
    'must_change_password' => 'boolean',
    'password' => 'hashed',
];
    protected $hidden = [
        'password', 'remember_token',
    ];


    // A user might have a student profile
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    // A user might be a teacher who uploads grades
    public function gradesUploaded()
    {
        return $this->hasMany(Grade::class, 'teacher_id');
    }
        // The subjects a teacher teaches
    public function teachingSubjects()
    {
        return $this->belongsToMany(Subject::class, 'subject_teacher', 'user_id', 'subject_id');
    }
}