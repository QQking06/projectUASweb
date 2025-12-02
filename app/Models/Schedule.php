<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'instructor_id',
        'day',
        'time',
        'course',
        'room',
        'student_count',
    ];
}
