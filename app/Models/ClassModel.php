<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Course;

class ClassModel extends Model
{
    use SoftDeletes;

    protected $table = 'classes';

    protected $fillable = [
        'course_id',
        'instructor_id',
        'name',
        'day',
        'start_time',
        'end_time',
        'room',
    ];

    // Relasi ke Course
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    // Relasi ke User sebagai Instrukur
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    // Relasi siswa yang mengikuti kelas (student_class)
    public function studentClasses()
    {
        return $this->hasMany(\App\Models\StudentClass::class, 'class_id');
    }

    public function attendances()
{
    return $this->hasMany(Attendance::class, 'class_id');
}

}
