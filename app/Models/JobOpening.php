<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobOpening extends Model
{
    protected $fillable = [
        'title',
        'department',
        'employment_type',
        'is_open',
    ];

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }
}