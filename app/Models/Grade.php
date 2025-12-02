<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'student_id',
        'instructor_id',
        'week',
        'score',
        'feedback',
        'date',
    ];

    // Relasi ke siswa
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Relasi ke instruktur
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
}
