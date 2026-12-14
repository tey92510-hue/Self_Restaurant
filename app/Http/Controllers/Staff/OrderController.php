<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('restaurantTable');

        if ($request->filled('keyword')) {
            $query->where(
                'order_code',
                'like',
                '%' . $request->keyword . '%'
            );
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('staff.orders.index', compact('orders'));
    }

    public function confirmPayment(Order $order)
    {
        try {
            DB::transaction(function () use ($order) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->status === 'Cancelled') {
                    throw new \Exception(
                        'Không thể thanh toán đơn hàng đã hủy.'
                    );
                }

                if (!$lockedOrder->payment_method) {
                    throw new \Exception(
                        'Khách hàng chưa chọn phương thức thanh toán.'
                    );
                }

                if ($lockedOrder->payment_status === 'paid') {
                    throw new \Exception(
                        'Đơn hàng này đã được thanh toán.'
                    );
                }

                $lockedOrder->update([
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                ]);
            });

            return back()->with('success', 'Đã xác nhận thanh toán thành công.');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
