<?php

declare(strict_types=1);

namespace App\Models;

use App\Domain\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_phone',
        'area',
        'subtotal_santim',
        'delivery_fee_santim',
        'total_santim',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'subtotal_santim' => 'integer',
            'delivery_fee_santim' => 'integer',
            'total_santim' => 'integer',
        ];
    }

    /**
     * The order lines belonging to this order.
     */
    public function lines(): HasMany
    {
        return $this->hasMany(OrderLine::class);
    }
}
