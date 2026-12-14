<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexDishRequest;
use App\Http\Requests\StoreDishRequest;
use App\Http\Requests\UpdateDishRequest;
use App\Http\Resources\DishResource;
use App\Models\Dish;
use App\Models\Restaurant;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class DishController extends Controller
{
    /**
     * Display a listing of dishes with filtering, sorting, and pagination.
     */
    public function index(IndexDishRequest $request): JsonResponse
    {
        $paginated = Dish::query()
            ->filter($request->filters())
            ->paginate($request->perPage())
            ->withQueryString();

        return response()->json(DishResource::collection($paginated)->response()->getData(true), 200);
    }

    /**
     * Store a newly created dish.
     */
    public function store(StoreDishRequest $request): JsonResponse
    {
        $data = $request->validated();

        if (empty($data['restaurant']) && !empty($data['restaurant_id'])) {
            $restaurant = Restaurant::find($data['restaurant_id']);
            $data['restaurant'] = $restaurant?->name ?? 'Unknown';
            if (empty($data['area'])) {
                $data['area'] = $restaurant?->area ?? 'Bole';
            }
        }

        $dish = Dish::create($data);

        return ApiResponse::created(
            new DishResource($dish),
            url("/api/v1/dishes/{$dish->id}")
        );
    }

    /**
     * Display the specified dish.
     */
    public function show(Dish $dish): JsonResponse
    {
        return ApiResponse::ok(new DishResource($dish));
    }

    /**
     * Update the specified dish.
     */
    public function update(UpdateDishRequest $request, Dish $dish): JsonResponse
    {
        $dish->update($request->validated());

        return ApiResponse::ok(new DishResource($dish));
    }

    /**
     * Remove the specified dish.
     */
    public function destroy(Dish $dish): Response
    {
        $dish->delete();

        return ApiResponse::noContent();
    }
}
