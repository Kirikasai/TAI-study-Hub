<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Block extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Un bloque tiene muchos temas.
     */
    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }
}
