<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowUpLog extends Model
{
    protected $fillable = [
        'candidate_id',
        'handled_by',
        'channel',
        'outcome',
        'notes',
        'next_follow_up_date',
    ];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
}