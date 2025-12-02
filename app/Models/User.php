<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /* ============================
     *   RELASI UNTUK INSTRUKTUR
     * ============================ */

    // Semua kelas yang diajar instruktur
    public function taughtClasses()
    {
        return $this->hasMany(ClassModel::class, 'instructor_id');
    }

    // Nilai yang diberikan instruktur kepada siswa
    // (berdasarkan kolom instructor_id di tabel grades)
    public function givenGrades()
    {
        return $this->hasMany(Grade::class, 'instructor_id');
    }


    /* ============================
     *   RELASI UNTUK SISWA
     * ============================ */

    // Semua relasi siswa → class di tabel student_class
    public function studentClasses()
    {
        return $this->hasMany(StudentClass::class, 'student_id');
    }

    // Semua nilai siswa (score)
    public function grades()
    {
        return $this->hasMany(Grade::class, 'student_id');
    }

    // Semua pembayaran siswa
    public function payments()
    {
        return $this->hasMany(Payment::class, 'student_id');
    }

    public function attendances()
{
    return $this->hasMany(Attendance::class, 'student_id');
}

}
