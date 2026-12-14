<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Support\FormatsEtb;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderLineResource extends JsonResource
{
    use FormatsEtb;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'dish_id'           => $this->dish_id,
            'dish_name'         => $this->dish_name,
            'unit_price_santim' => (int) $this->unit_price_santim,
            'unit_price_etb'    => $this->toEtb((int) $this->unit_price_santim),
            'quantity'          => (int) $this->quantity,
            'line_total_santim' => (int) $this->line_total_santim,
            'line_total_etb'    => $this->toEtb((int) $this->line_total_santim),
        ];
    }
}
