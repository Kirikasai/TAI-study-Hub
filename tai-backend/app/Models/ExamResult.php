<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamResult extends Model
{
    protected $fillable = [
        'user_id',
        'exam_id',
        'correct_answers',
        'wrong_answers',
        'unanswered',
        'raw_score',
        'final_score',
        'time_spent',
        'completed_at',
    ];

    protected $casts = [
        'raw_score' => 'decimal:2',
        'final_score' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }
}
