<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Grievance extends Model
{
    use HasFactory;

    protected $table = 'grievances';

    protected $fillable = [
        'user_id',
        'admin_id',
        'subject',
        'message',
        'status',             // open | in_progress | resolved | closed
        'priority',           // low | normal | high | urgent
        'attachments',        // JSON array of stored file paths (nullable)
        'response_message',   // admin reply (nullable)
        'responded_at',       // when admin responded (nullable)
        'resolved_at',        // when marked resolved/closed (nullable)
        'last_activity_at',   // for sorting newest activity first
    ];

    protected $casts = [
        'attachments'      => 'array',
        'responded_at'     => 'datetime',
        'resolved_at'      => 'datetime',
        'last_activity_at' => 'datetime',
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    /* ---------------- Relationships ---------------- */

    // The candidate who raised it
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    // The admin who responded/owns it (optional)
    public function admin()
    {
        return $this->belongsTo(\App\Models\User::class, 'admin_id');
    }

    /* ---------------- Scopes (handy for AdminController) ---------------- */

    public function scopeOpen($q)
    {
        return $q->where('status', 'open');
    }

    public function scopeUnresolved($q)
    {
        return $q->whereNotIn('status', ['resolved', 'closed']);
    }

    public function scopeLatestActivity($q)
    {
        // fall back to created_at if last_activity_at is null
        return $q->orderByRaw('COALESCE(last_activity_at, created_at) DESC');
    }
}
