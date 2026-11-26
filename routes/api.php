<?php

declare(strict_types=1);

use App\Http\Controllers\Api\ItemController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'running']));

Route::get('/items', [ItemController::class, 'index']);
Route::post('/items', [ItemController::class, 'store']);