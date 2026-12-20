<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';

    // Allow mass assignment of the student information
    protected $fillable = [
        'student_name',
        'registration_number',
        'email',
        'gender',
    ];
}
