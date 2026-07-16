<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone', 'formation_id',
        'eglise', 'date', 'badge_downloaded', 'photo',
    ];

    protected $casts = [
        'badge_downloaded' => 'boolean',
    ];

    public function formation(): BelongsTo
    {
        return $this->belongsTo(Formation::class);
    }
}
