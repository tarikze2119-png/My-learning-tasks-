<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Domain\OrderStatus;
use App\Exceptions\IllegalTransitionException;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class OrderStatusController extends Controller
{
    /**
     * Update order status via PATCH /api/v1/orders/{order}/status.
     *
     * @throws IllegalTransitionException
     */
    public function update(UpdateOrderStatusRequest $request, Order $order): JsonResponse
    {
        $currentStatus = $order->status instanceof OrderStatus
            ? $order->status
            : OrderStatus::from((string) $order->status);

        $targetStatus = OrderStatus::from($request->input('status'));

        if (!$currentStatus->canTransitionTo($targetStatus)) {
            throw new IllegalTransitionException($currentStatus->value, $targetStatus->value);
        }

        $order->status = $targetStatus;
        $order->save();
        $order->load('lines');

        return ApiResponse::ok(new OrderResource($order));
    }

    /**
     * Cancel an order via DELETE /api/v1/orders/{order}.
     * Returns 204 No Content.
     *
     * @throws IllegalTransitionException
     */
    public function destroy(Order $order): Response
    {
        $currentStatus = $order->status instanceof OrderStatus
            ? $order->status
            : OrderStatus::from((string) $order->status);

        if ($currentStatus === OrderStatus::Cancelled) {
            // Idempotent DELETE: cancelling an already cancelled order succeeds
            return ApiResponse::noContent();
        }

        if (!$currentStatus->canTransitionTo(OrderStatus::Cancelled)) {
            throw new IllegalTransitionException($currentStatus->value, OrderStatus::Cancelled->value);
        }

        $order->status = OrderStatus::Cancelled;
        $order->save();

        return ApiResponse::noContent();
    }
}
