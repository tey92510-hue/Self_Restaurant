<?php

namespace App\Services;

class CartCalculator
{
    /**
     * Calculate the total amount of cart items.
     */
    public function calculateTotal(array $items): float
    {
        $total = 0;

        foreach ($items as $item) {
            $total += $item['unit_price'] * $item['quantity'];
        }

        return (float) $total;
    }
}
