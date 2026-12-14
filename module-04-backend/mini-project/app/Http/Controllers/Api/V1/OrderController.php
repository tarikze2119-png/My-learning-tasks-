<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Domain\OrderStatus;
use App\Domain\PricingRule;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderLine;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(private readonly PricingRule $pricingRule) {}

    /**
     * Display a paginated listing of orders.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 15);
        if ($perPage <= 0) {
            $perPage = 15;
        }
        $perPage = min($perPage, 100);

        $paginated = Order::with('lines')
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return response()->json(OrderResource::collection($paginated)->response()->getData(true), 200);
    }

    /**
     * Store a newly created order.
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $area = $validated['area'];
        $phone = $validated['phone'];
        $requestedLines = $validated['lines'];

        $dishIds = array_column($requestedLines, 'dish_id');
        $dishes = Dish::whereIn('id', $dishIds)->get()->keyBy('id');

        $order = DB::transaction(function () use ($area, $phone, $requestedLines, $dishes) {
            $subtotal = 0;
            $lineData = [];

            foreach ($requestedLines as $item) {
                $dish = $dishes->get($item['dish_id']);
                $unitPrice = (int) $dish->price;
                $qty = (int) $item['qty'];
                $lineTotal = $unitPrice * $qty;
                $subtotal += $lineTotal;

                $lineData[] = [
                    'dish_id'           => $dish->id,
                    'dish_name'         => $dish->name,
                    'unit_price_santim' => $unitPrice,
                    'quantity'          => $qty,
                    'line_total_santim' => $lineTotal,
                ];
            }

            $deliveryFee = $this->pricingRule->feeFor($area, $subtotal);
            $total = $subtotal + $deliveryFee;

            $newOrder = Order::create([
                'customer_phone'      => $phone,
                'area'                => $area,
                'subtotal_santim'     => $subtotal,
                'delivery_fee_santim' => $deliveryFee,
                'total_santim'        => $total,
                'status'              => OrderStatus::Placed,
            ]);

            foreach ($lineData as $line) {
                $newOrder->lines()->create($line);
            }

            return $newOrder;
        });

        $order->load('lines');

        return ApiResponse::created(
            new OrderResource($order),
            url("/api/v1/orders/{$order->id}")
        );
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order): JsonResponse
    {
        $order->load('lines');

        return ApiResponse::ok(new OrderResource($order));
    }
}
