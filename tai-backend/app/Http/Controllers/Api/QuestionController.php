<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\JsonResponse;

class QuestionController extends Controller
{
    /**
     * Listar preguntas.
     */
    public function index(): JsonResponse
    {
        $questions = Question::with([
            'topic',
            'options',
        ])
        ->where('is_active', true)
        ->get();

        return response()->json([
            'success' => true,
            'data' => $questions,
        ]);
    }

    /**
     * Mostrar una pregunta.
     */
    public function show(Question $question): JsonResponse
    {
        $question->load([
            'topic',
            'options',
        ]);

        return response()->json([
            'success' => true,
            'data' => $question,
        ]);
    }
}
