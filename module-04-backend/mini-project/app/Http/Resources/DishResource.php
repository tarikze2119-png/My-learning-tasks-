<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Support\FormatsEtb;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DishResource extends JsonResource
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
            'id'           => $this->id,
            'name'         => $this->name,
            'restaurant'   => $this->restaurant,
            'restaurant_id'=> $this->restaurant_id,
            'price_etb'    => $this->toEtb((int) $this->price),
            'price_santim' => (int) $this->price,
            'fasting'      => (bool) $this->is_fasting,
            'area'         => $this->area,
        ];
    }
}
