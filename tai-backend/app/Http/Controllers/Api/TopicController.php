<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\Http\JsonResponse;

class TopicController extends Controller
{
    /**
     * Listar temas.
     */
    public function index(): JsonResponse
    {
        $topics = Topic::with('block')
            ->orderBy('block_id')
            ->orderBy('number')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $topics,
        ]);
    }

    /**
     * Mostrar un tema.
     */
    public function show(Topic $topic): JsonResponse
    {
        $topic->load([
            'block',
            'resources',
        ]);

        return response()->json([
            'success' => true,
            'data' => $topic,
        ]);
    }

    public function questions(Topic $topic): JsonResponse
    {
        $questions = $topic->questions()
            ->with('options')
            ->where('is_active', true)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $questions,
        ]);
    }
}
