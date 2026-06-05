<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function studentClasses(): HasMany
    {
        return $this->hasMany(StudentClass::class, 'class_id');
    }

    public function teacherClassSubjects(): HasMany
    {
        return $this->hasMany(TeacherClassSubject::class, 'class_id');
    }

    public function addClassToTerms(): HasMany
    {
        return $this->hasMany(AddClassToTerm::class, 'class_id');
    }
}

