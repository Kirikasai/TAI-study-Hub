<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    protected $fillable = [
        'title',
        'description',
        'question_count',
        'time_limit',
        'wrong_answer_penalty',
        'is_official_style',
    ];

    protected $casts = [
        'wrong_answer_penalty' => 'decimal:2',
        'is_official_style' => 'boolean',
    ];

    public function examQuestions(): HasMany
    {
        return $this->hasMany(ExamQuestion::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(ExamResult::class);
    }
}
