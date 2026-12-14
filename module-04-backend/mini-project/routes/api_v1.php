<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\DishController;
use App\Http\Controllers\Api\V1\MenuController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\OrderStatusController;
use App\Http\Controllers\Api\V1\RestaurantController;
use App\Http\Controllers\Api\V1\RestaurantDishController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API V1 Routes
|--------------------------------------------------------------------------
*/

// Health & System Check (available at /api/v1/health and /api/health)
Route::get('/health', function () {
    return response()->json([
        'status'  => 'ok',
        'service' => 'addis-eats-api',
        'version' => 'v1',
        'time'    => now()->toIso8601String(),
    ]);
});

// Quote Endpoint (Day 52 in-class exercise)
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

// Menu endpoint (Day 54)
Route::get('/menu', [MenuController::class, 'index']);

// Restaurants resource
Route::apiResource('restaurants', RestaurantController::class)
    ->parameters(['restaurants' => 'restaurant:slug'])
    ->where(['restaurant' => '[a-zA-Z0-9\-_]+']);

// Shallow nested dishes under restaurant
Route::apiResource('restaurants.dishes', RestaurantDishController::class)
    ->shallow()
    ->parameters(['restaurants' => 'restaurant:slug'])
    ->where(['restaurant' => '[a-zA-Z0-9\-_]+'])
    ->whereNumber('dish');

// Dishes resource
Route::apiResource('dishes', DishController::class)
    ->whereNumber('dish');

// Orders endpoints
Route::get('/orders', [OrderController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders/{order}', [OrderController::class, 'show'])->whereNumber('order');
Route::patch('/orders/{order}/status', [OrderStatusController::class, 'update'])->whereNumber('order');
Route::delete('/orders/{order}', [OrderStatusController::class, 'destroy'])->whereNumber('order');
