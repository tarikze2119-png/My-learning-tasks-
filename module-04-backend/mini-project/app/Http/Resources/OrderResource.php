<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\OrderStatus;
use App\Support\FormatsEtb;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    use FormatsEtb;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $statusEnum = $this->status instanceof OrderStatus
            ? $this->status
            : OrderStatus::tryFrom((string) $this->status);

        return [
            'id'                  => $this->id,
            'customer_phone'      => $this->customer_phone,
            'area'                => $this->area,
            'status'              => $statusEnum?->value ?? (string) $this->status,
            'status_label'        => $statusEnum?->label() ?? (string) $this->status,
            'subtotal_santim'     => (int) $this->subtotal_santim,
            'subtotal_etb'        => $this->toEtb((int) $this->subtotal_santim),
            'delivery_fee_santim' => (int) $this->delivery_fee_santim,
            'delivery_fee_etb'    => $this->toEtb((int) $this->delivery_fee_santim),
            'total_santim'        => (int) $this->total_santim,
            'total_etb'           => $this->toEtb((int) $this->total_santim),
            'lines'               => OrderLineResource::collection($this->whenLoaded('lines')),
            'created_at'          => $this->created_at?->toIso8601String(),
        ];
    }
}
