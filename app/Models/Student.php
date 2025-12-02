<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'tanggal_daftar',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classes()
    {
        return $this->hasMany(StudentClass::class);
    }

public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}

public function payments()
{
    return $this->hasMany(Payment::class);
}

}
