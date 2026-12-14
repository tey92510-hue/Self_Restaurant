
@extends('layouts.app')

@section('title', 'Quản lý đơn hàng - Staff')

@section('content')

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('staff.dashboard') }}">
            <i class="bi bi-shop me-2"></i>SelfRestaurant
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white">
                Xin chào, {{ Auth::user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-light btn-sm" type="submit">
                    <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Quản lý đơn hàng</h3>
            <p class="text-muted mb-0">
                Theo dõi đơn hàng và xác nhận thanh toán của khách.
            </p>
        </div>

        <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Quay lại
        </a>
    </div>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Bộ lọc --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('staff.orders.index') }}">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Mã đơn hàng</label>
                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Nhập mã đơn hàng..."
                            value="{{ request('keyword') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Phương thức thanh toán</label>
                        <select name="payment_method" class="form-select">
                            <option value="">Tất cả</option>
                            <option value="cash" @selected(request('payment_method') === 'cash')>
                                Tiền mặt
                            </option>
                            <option value="bank_transfer" @selected(request('payment_method') === 'bank_transfer')>
                                Chuyển khoản
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Trạng thái thanh toán</label>
                        <select name="payment_status" class="form-select">
                            <option value="">Tất cả</option>
                            <option value="unpaid" @selected(request('payment_status') === 'unpaid')>
                                Chưa thanh toán
                            </option>
                            <option value="pending" @selected(request('payment_status') === 'pending')>
                                Chờ xác nhận
                            </option>
                            <option value="paid" @selected(request('payment_status') === 'paid')>
                                Đã thanh toán
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i>Lọc
                        </button>

                        <a href="{{ route('staff.orders.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Bảng đơn hàng --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-receipt me-2 text-primary"></i>
                Danh sách đơn hàng
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Mã đơn</th>
                            <th>Bàn</th>
                            <th>Tổng tiền</th>
                            <th>Phương thức</th>
                            <th>Thanh toán</th>
                            <th>Trạng thái đơn</th>
                            <th>Thời gian</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="ps-3 fw-semibold">
                                    {{ $order->order_code }}
                                </td>

                                <td>
                                    {{ $order->restaurantTable->name ?? 'N/A' }}
                                </td>

                                <td class="fw-semibold text-danger">
                                    {{ number_format($order->total_amount, 0, ',', '.') }} đ
                                </td>

                                <td>
                                    @if($order->payment_method === 'cash')
                                        <span class="badge bg-primary">Tiền mặt</span>
                                    @elseif($order->payment_method === 'bank_transfer')
                                        <span class="badge bg-info text-dark">Chuyển khoản</span>
                                    @else
                                        <span class="text-muted">Chưa chọn</span>
                                    @endif
                                </td>

                                <td>
                                    @if($order->payment_status === 'paid')
                                        <span class="badge bg-success">Đã thanh toán</span>
                                    @elseif($order->payment_status === 'pending')
                                        <span class="badge bg-warning text-dark">Chờ xác nhận</span>
                                    @else
                                        <span class="badge bg-danger">Chưa thanh toán</span>
                                    @endif
                                </td>

                                <td>
                                    @if($order->status === 'Pending')
                                        <span class="badge bg-warning text-dark">Chờ xác nhận</span>
                                    @elseif($order->status === 'Confirmed')
                                        <span class="badge bg-primary">Đã xác nhận</span>
                                    @elseif($order->status === 'Preparing')
                                        <span class="badge bg-info text-dark">Đang chế biến</span>
                                    @elseif($order->status === 'Ready')
                                        <span class="badge bg-success">Sẵn sàng</span>
                                    @elseif($order->status === 'Cancelled')
                                        <span class="badge bg-danger">Đã hủy</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $order->status }}</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="text-center">
                                    @if(
                                        $order->payment_method &&
                                        $order->payment_status !== 'paid' &&
                                        $order->status !== 'Cancelled'
                                    )
                                        <form
                                            action="{{ route('staff.orders.confirm-payment', $order->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Bạn đã kiểm tra và chắc chắn đã nhận được tiền?');"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Xác nhận tiền
                                            </button>
                                        </form>
                                    @elseif($order->payment_status === 'paid')
                                        <span class="text-success">
                                            <i class="bi bi-check-circle-fill"></i> Hoàn tất
                                        </span>
                                    @else
                                        <span class="text-muted">Không khả dụng</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Chưa có đơn hàng nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white">
            {{ $orders->links() }}
        </div>
    </div>

</div>

@endsection
