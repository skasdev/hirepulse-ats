<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = [
        'job_opening_id',
        'full_name',
        'email',
        'phone',
        'source',
        'stage',
        'resume_path',
        'assigned_to',
        'next_follow_up',
        'summary_notes',
    ];

    public function jobOpening()
    {
        return $this->belongsTo(JobOpening::class);
    }

    public function followUpLogs()
    {
        return $this->hasMany(FollowUpLog::class)->latest();
    }
}