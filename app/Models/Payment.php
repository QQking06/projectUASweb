<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'class_id',
        'amount',
        'method',
        'status',
        'notes',
    ];

    // relations
    public function student()
{
    return $this->belongsTo(User::class, 'student_id');
}


    public function class()
    {
        return $this->belongsTo(\App\Models\ClassModel::class, 'class_id');
    }


}
