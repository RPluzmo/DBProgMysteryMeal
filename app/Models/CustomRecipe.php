<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class CustomRecipe extends Model
{
    protected $fillable = [
        'user_id',
        'created_by_session_id',
        'title',
        'description',
        'cook_minutes',
        'difficulty',
        'image_url',
        'ingredients',
        'steps',
        'tips',
    ];

    protected $casts = [
        'ingredients' => 'array',
        'steps' => 'array',
        'tips' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
