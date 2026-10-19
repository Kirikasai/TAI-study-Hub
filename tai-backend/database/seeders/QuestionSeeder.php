<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $topic = Topic::where('number', 1)->first();

        $question = Question::create([
            'topic_id' => $topic->id,
            'question' => '¿Cuál es la norma suprema del ordenamiento jurídico español?',
            'explanation' => 'La Constitución Española es la norma suprema del ordenamiento jurídico español.',
            'difficulty' => 'easy',
            'is_active' => true,
        ]);

        $question->options()->createMany([
            [
                'option' => 'A',
                'text' => 'El Código Civil',
                'is_correct' => false,
            ],
            [
                'option' => 'B',
                'text' => 'La Constitución Española',
                'is_correct' => true,
            ],
            [
                'option' => 'C',
                'text' => 'El Código Penal',
                'is_correct' => false,
            ],
            [
                'option' => 'D',
                'text' => 'La Ley de Gobierno',
                'is_correct' => false,
            ],
        ]);

        $question = Question::create([
            'topic_id' => $topic->id,
            'question' => '¿Cuántos títulos tiene la Constitución Española de 1978?',
            'explanation' => 'La Constitución Española se estructura en un Título Preliminar y diez Títulos.',
            'difficulty' => 'medium',
            'is_active' => true,
        ]);

        $question->options()->createMany([
            [
                'option' => 'A',
                'text' => '8',
                'is_correct' => false,
            ],
            [
                'option' => 'B',
                'text' => '9',
                'is_correct' => false,
            ],
            [
                'option' => 'C',
                'text' => '10',
                'is_correct' => true,
            ],
            [
                'option' => 'D',
                'text' => '12',
                'is_correct' => false,
            ],
        ]);
    }
}
