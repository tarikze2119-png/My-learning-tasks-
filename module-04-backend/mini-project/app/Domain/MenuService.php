<?php

declare(strict_types=1);

namespace App\Domain;

use App\Exceptions\OutsideZoneException;
use App\Models\Dish as DishModel;
use Illuminate\Support\Collection;

class MenuService
{
    /**
     * Return dishes for an area within a budget, sorted by price.
     *
     * @param string $area
     * @param int|null $budget Max price in santim
     * @return Collection
     * @throws OutsideZoneException
     */
    public function affordableDishesFor(string $area, ?int $budget = null): Collection
    {
        $validZones = config('addiseats.zones', ['Bole', 'Kazanchis', 'Piassa', 'Arat Kilo', 'CMC', 'Ayat']);
        $matched = false;
        foreach ($validZones as $zone) {
            if (strcasecmp($zone, $area) === 0) {
                $matched = true;
                break;
            }
        }

        if (!$matched) {
            throw new OutsideZoneException($area);
        }

        $query = DishModel::query()->inArea($area);

        if ($budget !== null && $budget > 0) {
            $query->under($budget);
        }

        return $query->orderBy('price', 'asc')->get();
    }
}
