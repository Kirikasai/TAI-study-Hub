<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Test extends Model
{
    protected $fillable = [
        'user_id',
        'topic_id',
        'title',
        'question_count',
        'time_limit',
        'type',
    ];

    /**
     * El test puede pertenecer a un usuario.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * El test puede estar asociado a un tema.
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    /**
     * Preguntas incluidas en el test.
     */
    public function testQuestions(): HasMany
    {
        return $this->hasMany(TestQuestion::class);
    }

    /**
     * Resultados del test.
     */
    public function results(): HasMany
    {
        return $this->hasMany(TestResult::class);
    }
}
