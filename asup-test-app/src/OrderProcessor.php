<?php

namespace App;

class OrderProcessor
{
    public function process(array $items, ?string $couponCode = null): float
    {
        $total = 0;
        foreach ($items as $item) {
            if (!isset($item['price']) || !isset($item['qty'])) {
                throw new \InvalidArgumentException("Invalid item structure");
            }
            $total += $item['price'] * $item['qty'];
        }

        if ($total > 100) {
            $total = $total * 0.90; // 10% discount for orders over 100
        }

        if ($couponCode === 'WELCOME20') {
            $total -= 20;
        }

        return max($total, 0);
    }

    public function formatCurrency(float $amount): string
    {
        return '$' . number_format($amount, 2);
    }
}