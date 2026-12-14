<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Domain\MenuService;
use App\Http\Controllers\Controller;
use App\Http\Resources\DishResource;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __construct(private readonly MenuService $menuService) {}

    /**
     * Return dishes for an area within optional budget.
     */
    public function index(Request $request): JsonResponse
    {
        $area = (string) $request->query('area', 'Bole');
        $budget = $request->filled('budget') ? (int) $request->query('budget') : null;

        $dishes = $this->menuService->affordableDishesFor($area, $budget);

        return ApiResponse::ok(DishResource::collection($dishes));
    }
}
