<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

   protected $fillable = [
    'name',
    'code',
    'department',
    'is_key_subject',
];

protected $casts = [
    'is_key_subject' => 'boolean',
];

public function teachers()
{
    return $this->belongsToMany(User::class, 'subject_teacher', 'subject_id', 'user_id');
}
}