<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;

class RestaurantTableController extends Controller
{
    /**
     * Danh sách bàn ăn dành cho Staff.
     */
    public function index()
    {
        $tables = RestaurantTable::withCount('orders')
            ->orderBy('table_number')
            ->paginate(10);

        return view('staff.restaurant_tables.index', compact('tables'));
    }

    /**
     * Chi tiết bàn ăn và danh sách đơn hàng liên quan.
     */
    public function show(RestaurantTable $restaurantTable)
    {
        $orders = $restaurantTable->orders()
            ->latest()
            ->paginate(10);

        return view('staff.restaurant_tables.show', [
            'table' => $restaurantTable,
            'orders' => $orders,
        ]);
    }
}
