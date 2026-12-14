
<div class="border rounded-4 p-4 mt-4 text-center">
    <h5 class="fw-bold mb-3">
        <i class="bi bi-qr-code text-primary"></i>
        Thanh toán bằng QR
    </h5>

    <div class="alert alert-warning small">
        Đây là mã QR minh họa cho đồ án, chưa dùng để nhận tiền thật.
    </div>

    <div class="bg-white border rounded-3 p-3 d-inline-block">
       <img
    src="{{ asset('picture/QR.jpg') }}"
    alt="Mã QR ngân hàng"
    width="250"
    height="250"
    class="img-fluid"
    style="object-fit: contain;"
>
    </div>

    <div class="text-start mt-3">
        <p><strong>Ngân hàng:</strong> DEMO BANK</p>
        <p><strong>Số tài khoản:</strong> 0000000000</p>
        <p><strong>Chủ tài khoản:</strong> SELFRESTAURANT DEMO</p>
        <p>
            <strong>Số tiền:</strong>
            <span class="text-danger fw-bold">
                {{ number_format($order->total_amount, 0, ',', '.') }} đ
            </span>
        </p>
        <p class="mb-0">
            <strong>Nội dung chuyển khoản:</strong>
            {{ $order->order_code }}
        </p>
    </div>
</div>
