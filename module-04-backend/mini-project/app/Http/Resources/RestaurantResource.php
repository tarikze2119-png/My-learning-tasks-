<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'slug'       => $this->slug,
            'area'       => $this->area,
            'phone'      => $this->phone,
            'dish_count' => $this->dishes_count ?? $this->dishes()->count(),
            'dishes'     => DishResource::collection($this->whenLoaded('dishes')),
        ];
    }
}
