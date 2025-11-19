<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'user_id',
        'job_id',
        'status',          // submitted / review / interview / rejected / hired
        'candidate_decision',   // <-- add this
        'resume',
        'passport',
        'certificates',
        'photo',
        'cover_letter',
        'applied_at',
        'created_at',
        'updated_at',
        // add any other columns from your job_applications table here
    ];

    protected $casts = [
        'applied_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /* ---------------- Relationships ---------------- */

    // Candidate who applied
    public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id');
}

    // The job post this application belongs to
   public function jobPost()
{
    return $this->belongsTo(\App\Models\JobPost::class, 'job_id');
}


}