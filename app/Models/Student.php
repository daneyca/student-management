<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Table name (optional, but good practice)
    protected $table = 'students';

    // Allow mass assignment (VERY IMPORTANT for CRUD)
    protected $fillable = [
        'student_id',
        'full_name',
        'course',
        'year_level',
        'email'
    ];
}