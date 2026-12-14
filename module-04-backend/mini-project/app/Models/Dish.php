<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dish extends Model
{
    use HasFactory;

    private const SORTABLE = ['price', 'name', 'created_at', 'id'];

    protected $fillable = [
        'restaurant_id',
        'name',
        'restaurant',
        'price',
        'is_fasting',
        'area',
        'cost_price',
    ];

    protected function casts(): array
    {
        return [
            'is_fasting' => 'boolean',
            'price' => 'integer',
            'cost_price' => 'integer',
        ];
    }

    /**
     * The restaurant that owns this dish.
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Scope to dishes in a specific area.
     */
    public function scopeInArea(Builder $query, string $area): Builder
    {
        return $query->where('area', $area);
    }

    /**
     * Scope to dishes at or below a maximum price (in santim).
     */
    public function scopeMaxPrice(Builder $query, int $santim): Builder
    {
        return $query->where('price', '<=', $santim);
    }

    /**
     * Alias scope for dishes under or equal to a maximum price (in santim).
     */
    public function scopeUnder(Builder $query, int $maxPrice): Builder
    {
        return $this->scopeMaxPrice($query, $maxPrice);
    }

    /**
     * Scope to fasting dishes only.
     */
    public function scopeFastingOnly(Builder $query): Builder
    {
        return $query->where('is_fasting', true);
    }

    /**
     * Scope to fasting or non-fasting dishes.
     */
    public function scopeFasting(Builder $query, bool $fasting = true): Builder
    {
        return $query->where('is_fasting', $fasting);
    }

    /**
     * Scope to search dishes by name.
     */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where('name', 'like', '%' . $term . '%');
    }

    /**
     * Combined filter scope for index queries.
     *
     * @param array<string, mixed> $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (!empty($filters['area'])) {
            $query->inArea((string) $filters['area']);
        }

        if (array_key_exists('max_price', $filters) && $filters['max_price'] !== null) {
            $query->maxPrice((int) $filters['max_price']);
        }

        if (array_key_exists('fasting', $filters) && $filters['fasting'] !== null) {
            if ($filters['fasting'] === true) {
                $query->fastingOnly();
            } else {
                $query->fasting(false);
            }
        }

        if (!empty($filters['q'])) {
            $query->search((string) $filters['q']);
        }

        if (!empty($filters['sort'])) {
            $sort = (string) $filters['sort'];
            $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
            $column = ltrim($sort, '-');

            if (in_array($column, self::SORTABLE, true)) {
                $query->orderBy($column, $direction);
            }
        } else {
            $query->orderBy('id', 'asc');
        }

        return $query;
    }
}
