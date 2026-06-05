<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'gender',
        'email',
        'password',
        'province',
        'profile',
        'generation_id',
    ];

    protected $hidden = [
        'password',
    ];

    public function generation()
    {
        return $this->belongsTo(Generation::class, 'generation_id');
    }
}
