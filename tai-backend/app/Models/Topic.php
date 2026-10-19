<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topic extends Model
{
    protected $fillable = [
        'block_id',
        'number',
        'title',
        'content',
        'summary',
    ];

    /**
     * Un tema pertenece a un bloque.
     */
    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    /**
     * Un tema tiene muchas preguntas.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    /**
     * Un tema puede tener muchos recursos.
     */
    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class);
    }
}
