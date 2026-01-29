<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendingStory extends Model
{

    protected $table = 'pending_stories'; // ← importante si la tabla no se infiere bien
    
    protected $fillable = [
        'title', 'excerpt', 'content', 'category',
        'author_name', 'author_email', 'image_path',
        'status', 'admin_notes',
    ];

    // Opcional: mutator para asegurar que status siempre tenga valor
    public function setStatusAttribute($value)
    {
        $this->attributes['status'] = $value ?? 'pending';
    }
}