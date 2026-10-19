<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FailedQuestion extends Model
{
    protected $fillable = [
        'user_id',
        'question_id',
        'failure_count',
        'last_failed_at',
        'last_correct_at',
    ];

    protected $casts = [
        'last_failed_at' => 'datetime',
        'last_correct_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
