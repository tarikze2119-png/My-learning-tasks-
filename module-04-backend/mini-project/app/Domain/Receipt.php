<?php

declare(strict_types=1);

namespace App\Domain;

use App\Support\FormatsEtb;

class Receipt
{
    use FormatsEtb;

    public function __construct(public readonly Order $order) {}

    public function render(): string
    {
        $linesOutput = [];
        foreach ($this->order->lines as $line) {
            $linesOutput[] = sprintf(
                "- %s x%d @ %s = %s",
                $line->dish->name,
                $line->quantity,
                $line->dish->priceEtb(),
                $line->lineTotalEtb()
            );
        }

        return implode("\n", [
            "========================================",
            "             ADDIS EATS RECEIPT         ",
            "========================================",
            "Customer: " . $this->order->customerPhone,
            "Area:     " . $this->order->area,
            "Status:   " . $this->order->status->label(),
            "----------------------------------------",
            "Items:",
            implode("\n", $linesOutput),
            "----------------------------------------",
            "Subtotal:     " . $this->order->subtotalEtb(),
            "Delivery Fee: " . $this->order->deliveryFeeEtb(),
            "TOTAL:        " . $this->order->totalEtb(),
            "========================================",
        ]);
    }
}
