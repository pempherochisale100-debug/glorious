<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'academic_year', 'status'];

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}