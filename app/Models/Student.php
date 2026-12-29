<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
protected $fillable = [
    'user_id',
    'admission_number',
    'class_id',
    'parent_name',
    'parent_phone',
    'fee_balance',
    'date_of_birth',
    'gender',
    'photo_path',
    'guardian_name',
    'guardian_phone',
    'guardian_relationship',
    'guardian_email',
    'pslc_number',
    'national_id',
    'academic_year',
];

public function classroom()
{
    return $this->belongsTo(Classroom::class, 'class_id');
}

    // A student belongs to a user (for login)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A student belongs to a class
    

    // A student has many grades
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
        /**
     * The subjects that belong to the student.
     */
    public function subjects()
    {
        return $this->belongsToMany(Subject::class);
    }
}