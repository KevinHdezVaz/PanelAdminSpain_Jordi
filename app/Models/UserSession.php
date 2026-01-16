<?php
// app/Models/UserSession.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSession extends Model
{
    protected $fillable = [
        'user_id',
        'session_start',
        'session_end',
        'duration_seconds',
        'platform',
        'app_version',
        'device_model',
        'ip_address',
    ];

    protected $casts = [
        'session_start' => 'datetime',
        'session_end' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getDurationMinutesAttribute()
    {
        return $this->duration_seconds ? round($this->duration_seconds / 60, 2) : 0;
    }
}
