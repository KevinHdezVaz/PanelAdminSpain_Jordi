<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'avatar',
        'bio',
        'address',
        'city',
        'country',
        'postal_code',
        'date_of_birth',
        'gender',
        'occupation',
        'onesignal_player_id',
        'affiliate_code',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Relación inversa con el usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}