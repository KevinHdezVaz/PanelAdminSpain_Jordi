<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    // ← AÑADE ESTO
    protected $fillable = [
        'name',
        'email',
        'phone',
        'people',
        'package',
        'dates',
        'message',
        'status', // opcional, para poder cambiarlo desde admin
    ];
}