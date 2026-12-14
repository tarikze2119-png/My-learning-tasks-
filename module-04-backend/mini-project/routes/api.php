<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Day 52 Base Health Check
Route::get('/health', function () {
    return response()->json([
        'status'  => 'ok',
        'service' => 'addis-eats-api',
        'time'    => now()->toIso8601String(),
    ]);
});

// Day 52 Quote Check
Route::get('/quote', function () {
    require_once app_path('Support/pricing.php');

    $lines = [
        ['dish_id' => 1, 'name' => 'Doro Wat', 'price' => 45000, 'qty' => 1],
        ['dish_id' => 2, 'name' => 'Shiro Tegabino', 'price' => 18000, 'qty' => 2],
        ['dish_id' => 3, 'name' => 'Gomen Besiga', 'price' => 25000, 'qty' => 1],
    ];

    $quote = \App\Support\orderTotal($lines, 'Bole');

    return response()->json(['data' => $quote]);
});

// Authenticated user (Sanctum)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API V1 Group
Route::prefix('v1')->group(base_path('routes/api_v1.php'));
