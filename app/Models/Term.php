<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Term extends Model
{
    protected $fillable = [
        'name',
        'generation_id',
    ];

    public function generation(): BelongsTo
    {
        return $this->belongsTo(Generation::class, 'generation_id');
    }

    // If you want the inverse of AddClassToTerm, uncomment after you confirm naming:
    // public function addClasses()
    // {
    //     return $this->hasMany(AddClassToTerm::class, 'term_id');
    // }
}

