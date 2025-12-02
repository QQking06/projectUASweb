<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Instructor extends Model
{
    use SoftDeletes;

    protected $table = 'instructors';

    protected $fillable = [
        'user_id',
        'specialization',
        'phone',
        'experience',
        'status',
    ];

    /**
     * Relasi ke tabel users (akun login)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke kelas yang dia ajar
     */
    public function classes()
    {
        return $this->hasMany(ClassModel::class, 'instructor_id');
    }


}
