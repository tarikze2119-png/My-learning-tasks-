<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDishRequest;
use App\Http\Resources\DishResource;
use App\Models\Dish;
use App\Models\Restaurant;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RestaurantDishController extends Controller
{
    private const SORTABLE = ['price', 'name', 'created_at', 'id'];

    /**
     * Display a listing of dishes for a specific restaurant.
     */
    public function index(Request $request, Restaurant $restaurant): JsonResponse
    {
        $query = $restaurant->dishes();

        // Optional filtering by fasting
        $query->when($request->has('fasting'), function ($q) use ($request) {
            $q->where('is_fasting', $request->boolean('fasting'));
        });

        // Whitelisted sorting: ?sort=price, ?sort=-price
        if ($request->filled('sort')) {
            $sort = (string) $request->query('sort');
            $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
            $column = ltrim($sort, '-');

            if (in_array($column, self::SORTABLE, true)) {
                $query->orderBy($column, $direction);
            }
        } else {
            $query->orderBy('id', 'asc');
        }

        $perPage = (int) $request->query('per_page', 15);
        if ($perPage <= 0) {
            $perPage = 15;
        }
        $perPage = min($perPage, 100);

        $paginated = $query->paginate($perPage)->withQueryString();

        return response()->json(DishResource::collection($paginated)->response()->getData(true), 200);
    }

    /**
     * Store a newly created dish for a specific restaurant.
     */
    public function store(StoreDishRequest $request, Restaurant $restaurant): JsonResponse
    {
        $data = $request->validated();
        $data['restaurant_id'] = $restaurant->id;
        $data['restaurant'] = $restaurant->name;
        $data['area'] = $restaurant->area;

        $dish = $restaurant->dishes()->create($data);

        return ApiResponse::created(
            new DishResource($dish),
            url("/api/v1/dishes/{$dish->id}")
        );
    }
}
