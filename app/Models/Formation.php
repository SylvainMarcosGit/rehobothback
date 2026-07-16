<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Formation extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'day', 'day_short', 'time', 'theme', 'title', 'subtitle', 'description',
        'color', 'color_dark', 'gradient', 'badge_accent', 'sort_order',
    ];

    public function levels(): HasMany
    {
        return $this->hasMany(Level::class)->orderBy('sort_order');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class)->latest('id');
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class)->latest('id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }
}
