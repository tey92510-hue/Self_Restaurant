
@extends('layouts.app')

@section('title', 'Chi tiết bàn ăn - SelfRestaurant')

@section('content')
<div class="container py-4">

    {{-- Thanh điều hướng --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm rounded px-3 mb-4">
        <a class="navbar-brand fw-bold text-danger" href="{{ route('staff.dashboard') }}">
            <i class="bi bi-shop"></i> SelfRestaurant
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-muted">
                <i class="bi bi-person-circle"></i>
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-danger btn-sm">
                    Đăng xuất
                </button>
            </form>
        </div>
    </nav>

    {{-- Tiêu đề --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-grid text-danger"></i>
                Chi tiết bàn {{ $table->table_number }}
            </h3>
            <p class="text-muted mb-0">Thông tin và lịch sử đơn hàng của bàn ăn.</p>
        </div>

        <a href="{{ route('staff.restaurant-tables.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    {{-- Thông tin bàn --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Thông tin bàn ăn</h5>
        </div>

        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-muted small">Mã bàn</div>
                    <h5 class="fw-bold">{{ $table->table_number }}</h5>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Sức chứa</div>
                    <h5 class="fw-bold">
                        <i class="bi bi-people"></i>
                        {{ $table->capacity }} người
                    </h5>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Trạng thái</div>
                    @if($table->status === 'Available')
                        <span class="badge bg-success fs-6">Còn trống</span>
                    @elseif($table->status === 'Occupied')
                        <span class="badge bg-danger fs-6">Đang phục vụ</span>
                    @elseif($table->status === 'Reserved')
                        <span class="badge bg-primary fs-6">Đã đặt trước</span>
                    @elseif($table->status === 'Maintenance')
                        <span class="badge bg-secondary fs-6">Bảo trì</span>
                    @else
                        <span class="badge bg-dark fs-6">{{ $table->status }}</span>
                    @endif
                </div>

                <div class="col-12">
                    <div class="text-muted small">Mô tả</div>
                    <p class="mb-0">
                        {{ $table->description ?: 'Không có mô tả.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Danh sách đơn hàng --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-receipt text-danger"></i>
                Đơn hàng của bàn {{ $table->table_number }}
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>Mã đơn hàng</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái đơn</th>
                            <th>Thanh toán</th>
                            <th>Thời gian đặt</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $index => $order)
                            <tr>
                                <td>{{ $orders->firstItem() + $index }}</td>

                                <td class="fw-bold">
                                    {{ $order->order_code }}
                                </td>

                                <td class="text-danger fw-bold">
                                    {{ number_format($order->total_amount, 0, ',', '.') }} đ
                                </td>

                                <td>
                                    @if($order->status === 'Pending')
                                        <span class="badge bg-warning text-dark">Chờ xác nhận</span>
                                    @elseif($order->status === 'Confirmed')
                                        <span class="badge bg-primary">Đã xác nhận</span>
                                    @elseif($order->status === 'Preparing')
                                        <span class="badge bg-info text-dark">Đang chuẩn bị</span>
                                    @elseif($order->status === 'Ready')
                                        <span class="badge bg-success">Sẵn sàng</span>
                                    @elseif($order->status === 'Cancelled')
                                        <span class="badge bg-danger">Đã hủy</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $order->status }}</span>
                                    @endif
                                </td>

                                <td>
                                    @if($order->payment_status === 'paid')
                                        <span class="badge bg-success">Đã thanh toán</span>
                                    @elseif($order->payment_status === 'pending')
                                        <span class="badge bg-warning text-dark">Chờ thanh toán</span>
                                    @else
                                        <span class="badge bg-secondary">Chưa thanh toán</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $order->created_at?->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Bàn này chưa có đơn hàng nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $orders->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
