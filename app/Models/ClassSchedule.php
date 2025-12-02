<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClassSchedule extends Model
{
    use HasFactory;

    protected $table = 'class_schedules';

    protected $fillable = [
        'instructor_id',
        'hari',
        'waktu',
        'kursus',
        'ruangan',
    ];

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    // semua siswa dalam kelas ini
    public function studentClasses()
    {
        return $this->hasMany(StudentClass::class, 'class_id');
    }

    public function students()
{
    return $this->belongsToMany(
        \App\Models\Student::class,
        'student_class',
        'class_id',
        'student_id'
    );
}

}
