<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Block;
use Illuminate\Http\JsonResponse;

class BlockController extends Controller
{
    /**
     * Listar todos los bloques.
     */
    public function index(): JsonResponse
    {
        $blocks = Block::withCount('topics')
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $blocks,
        ]);
    }

    /**
     * Mostrar un bloque concreto.
     */
    public function show(Block $block): JsonResponse
    {
        $block->load('topics');

        return response()->json([
            'success' => true,
            'data' => $block,
        ]);
    }
}
