<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyProgress extends Model
{
    protected $fillable = [
        'user_id',
        'topic_id',
        'progress',
        'questions_answered',
        'correct_answers',
        'wrong_answers',
        'last_studied_at',
    ];

    protected $casts = [
        'progress' => 'decimal:2',
        'last_studied_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }
}
