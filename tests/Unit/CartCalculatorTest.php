<?php

namespace Tests\Unit;

use App\Services\CartCalculator;
use PHPUnit\Framework\TestCase;

class CartCalculatorTest extends TestCase
{
    private CartCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->calculator = new CartCalculator();
    }

    public function test_calculates_total_for_one_item(): void
    {
        $items = [
            ['unit_price' => 50000, 'quantity' => 2],
        ];

        $total = $this->calculator->calculateTotal($items);

        $this->assertSame(100000.0, $total);
    }

    public function test_calculates_total_for_multiple_items(): void
    {
        $items = [
            ['unit_price' => 50000, 'quantity' => 2],
            ['unit_price' => 30000, 'quantity' => 1],
        ];

        $total = $this->calculator->calculateTotal($items);

        $this->assertSame(130000.0, $total);
    }

    public function test_returns_zero_for_empty_cart(): void
    {
        $total = $this->calculator->calculateTotal([]);

        $this->assertSame(0.0, $total);
    }

    public function test_calculates_total_with_large_quantity(): void
    {
        $items = [
            ['unit_price' => 25000, 'quantity' => 100],
        ];

        $total = $this->calculator->calculateTotal($items);

        $this->assertSame(2500000.0, $total);
    }
}
