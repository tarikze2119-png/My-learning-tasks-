<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRestaurantRequest;
use App\Http\Requests\UpdateRestaurantRequest;
use App\Http\Resources\RestaurantResource;
use App\Models\Restaurant;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RestaurantController extends Controller
{
    /**
     * Display a listing of restaurants.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Restaurant::query()->withCount('dishes');

        // Eager load dishes if ?include=dishes is requested to prevent N+1 queries
        if ($request->query('include') === 'dishes') {
            $query->with('dishes');
        }

        // Optional filtering by area
        $query->when($request->filled('area'), function ($q) use ($request) {
            $q->inArea($request->query('area'));
        });

        // Optional search query on restaurant name
        $query->when($request->filled('q'), function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->query('q') . '%');
        });

        $perPage = (int) $request->query('per_page', 15);
        if ($perPage <= 0) {
            $perPage = 15;
        }
        $perPage = min($perPage, 100);

        $paginated = $query->paginate($perPage)->withQueryString();

        return response()->json(RestaurantResource::collection($paginated)->response()->getData(true), 200);
    }

    /**
     * Store a newly created restaurant.
     */
    public function store(StoreRestaurantRequest $request): JsonResponse
    {
        $restaurant = Restaurant::create($request->validated());

        return ApiResponse::created(
            new RestaurantResource($restaurant),
            url("/api/v1/restaurants/{$restaurant->slug}")
        );
    }

    /**
     * Display the specified restaurant.
     */
    public function show(Request $request, Restaurant $restaurant): JsonResponse
    {
        $restaurant->loadCount('dishes');

        if ($request->query('include') === 'dishes') {
            $restaurant->load('dishes');
        }

        return ApiResponse::ok(new RestaurantResource($restaurant));
    }

    /**
     * Update the specified restaurant.
     */
    public function update(UpdateRestaurantRequest $request, Restaurant $restaurant): JsonResponse
    {
        $restaurant->update($request->validated());
        $restaurant->loadCount('dishes');

        return ApiResponse::ok(new RestaurantResource($restaurant));
    }

    /**
     * Remove the specified restaurant.
     */
    public function destroy(Restaurant $restaurant): Response
    {
        $restaurant->delete();

        return ApiResponse::noContent();
    }
}
