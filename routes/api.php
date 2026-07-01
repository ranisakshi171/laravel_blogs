<?php

use App\Http\Controllers\Api\BlogApiController;
use Illuminate\Support\Facades\Route;

Route::get('/blogs', [BlogApiController::class, 'index']);
Route::get('/blogs/{slug}', [BlogApiController::class, 'show']);
Route::get('/categories', [BlogApiController::class, 'categories']);
Route::get('/tags', [BlogApiController::class, 'tags']);
