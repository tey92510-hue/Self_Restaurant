
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SelfRestaurant - Thanh toán</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 text-danger"
           href="{{ route('customer.menu', $qrCode->qr_token) }}">
            <i class="bi bi-shop"></i> SelfRestaurant
        </a>

        <span class="text-secondary">
            Bàn {{ $qrCode->restaurant_table_id }}
        </span>
    </div>
</nav>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <i class="bi bi-credit-card text-danger fs-1"></i>
                        <h3 class="fw-bold mt-2">Thanh toán đơn hàng</h3>
                        <p class="text-secondary mb-1">
                            Mã đơn: {{ $order->order_code }}
                        </p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="bg-light rounded-3 p-3 mb-4">
                        <h6 class="fw-bold mb-3">Chi tiết đơn hàng</h6>

                        @foreach($order->orderItems as $item)
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="fw-semibold">
                {{ $item->product_name }}
            </div>
            <small class="text-secondary">
                Số lượng: {{ $item->quantity }}
            </small>
        </div>

        <div class="fw-semibold">
            {{ number_format($item->subtotal, 0, ',', '.') }} đ
        </div>
    </div>
@endforeach

                        <hr>

                        <div class="d-flex justify-content-between">
                            <strong>Tổng thanh toán</strong>
                            <strong class="text-danger fs-5">
                                {{ number_format($order->total_amount, 0, ',', '.') }} đ
                            </strong>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3">Chọn phương thức thanh toán</h5>

                    <form action="{{ route('customer.payment.store', [
                        'token' => $qrCode->qr_token,
                        'orderId' => $order->id
                    ]) }}" method="POST">

                        @csrf

                        <div class="border rounded-3 p-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input"
                                    type="radio"
                                    name="payment_method"
                                    id="cash"
                                    value="cash"
                                    {{ $order->payment_method === 'cash' ? 'checked' : '' }}
                                    required>

                                <label class="form-check-label fw-semibold" for="cash">
                                    <i class="bi bi-cash-stack text-success me-2"></i>
                                    Tiền mặt tại quầy
                                </label>

                                <p class="text-secondary small ms-4 mb-0">
                                    Thanh toán trực tiếp với nhân viên nhà hàng.
                                </p>
                            </div>
                        </div>

                        <div class="border rounded-3 p-3 mb-4">
                            <div class="form-check">
                                <input class="form-check-input"
                                    type="radio"
                                    name="payment_method"
                                    id="bank_transfer"
                                    value="bank_transfer"
                                    {{ $order->payment_method === 'bank_transfer' ? 'checked' : '' }}
                                    required>

                                <label class="form-check-label fw-semibold" for="bank_transfer">
                                    <i class="bi bi-qr-code text-primary me-2"></i>
                                    Quét mã QR chuyển khoản
                                </label>

                                <p class="text-secondary small ms-4 mb-0">
                                    Quét mã QR bằng ứng dụng ngân hàng.
                                </p>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 py-2">
                            <i class="bi bi-check-circle me-1"></i>
                            Xác nhận phương thức thanh toán
                        </button>
                    </form>

                    <                    @if($order->payment_method === 'bank_transfer')
                        @include('customer.payment.qr')
                    @endif

                    <div class="text-center mt-3">
                        <a href="{{ route('customer.orders.index', $qrCode->qr_token) }}"
                        <a href="{{ route('customer.orders.index', $qrCode->qr_token) }}"
                           class="text-decoration-none">
                            <i class="bi bi-arrow-left"></i>
                            Quay lại đơn hàng
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
