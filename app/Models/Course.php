<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'courses';

    protected $fillable = [
        'name',
        'duration',
        'price',
        'instructor_id',
    ];

    public function instructor()
    {
        return $this->belongsTo(\App\Models\User::class, 'instructor_id');
    }
}
