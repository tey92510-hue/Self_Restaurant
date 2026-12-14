<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\QrCode;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Hiển thị trang chọn phương thức thanh toán.
     */
    public function show(string $token, int $orderId)
    {
        $qrCode = QrCode::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $order = Order::with('orderItems')
            ->where('id', $orderId)
            ->where('restaurant_table_id', $qrCode->restaurant_table_id)
            ->firstOrFail();

        return view('customer.payment.show', compact(
            'qrCode',
            'order'
        ));
    }

    /**
     * Lưu phương thức thanh toán khách đã chọn.
     */
    public function store(Request $request, string $token, int $orderId)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,bank_transfer',
        ]);

        $qrCode = QrCode::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $order = Order::where('id', $orderId)
            ->where('restaurant_table_id', $qrCode->restaurant_table_id)
            ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return redirect()
                ->route('customer.orders.index', $token)
                ->with('success', 'Đơn hàng này đã được thanh toán.');
        }

        $order->update([
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_method === 'cash'
                ? 'unpaid'
                : 'pending',
        ]);

        return redirect()
            ->route('customer.payment.show', [
                'token' => $token,
                'orderId' => $order->id,
            ])
            ->with('success', 'Đã lưu phương thức thanh toán.');
    }
}
