<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\Api\BlockController;
use App\Http\Controllers\Api\TopicController;
use App\Http\Controllers\Api\QuestionController;

Route::get('/blocks', [BlockController::class, 'index']);
Route::get('/blocks/{block}', [BlockController::class, 'show']);

Route::get('/topics', [TopicController::class, 'index']);
Route::get('/topics/{topic}', [TopicController::class, 'show']);
Route::get('/topics/{topic}/questions', [TopicController::class, 'questions']);

Route::get('/questions', [QuestionController::class, 'index']);
Route::get('/questions/{question}', [QuestionController::class, 'show']);
