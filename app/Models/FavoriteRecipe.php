<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class FavoriteRecipe extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'recipe_key',
        'source',
        'title',
        'image_url',
        'cook_minutes',
        'payload',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
