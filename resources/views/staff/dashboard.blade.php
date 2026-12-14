
@extends('layouts.app')

@section('title', 'Staff Dashboard - SelfRestaurant')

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
    <h3 class="fw-bold mb-1">Dashboard Staff</h3>
    <p class="text-muted">Quản lý hoạt động phục vụ nhà hàng.</p>

    <div class="row g-3 mt-3">
        <div class="col-md-4">
    <a href="{{ route('staff.orders.index') }}" class="text-decoration-none">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-receipt fs-2 text-primary"></i>
                <h5 class="mt-3 text-dark">Đơn hàng</h5>
                <p class="text-muted mb-0">
                    Theo dõi đơn hàng và xác nhận thanh toán.
                </p>
            </div>
        </div>
    </a>
</div>

        
<div class="col-md-4">
    <a href="{{ route('staff.restaurant-tables.index') }}" class="text-decoration-none">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-grid fs-2 text-success"></i>
                <h5 class="mt-3 text-dark">Bàn ăn</h5>
                <p class="text-muted mb-0">
                    Theo dõi tình trạng bàn ăn.
                </p>
            </div>
        </div>
    </a>
</div>


        
<div class="col-md-4">
    <a href="{{ route('staff.account') }}" class="text-decoration-none">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-person-circle fs-2 text-warning"></i>
                <h5 class="mt-3 text-dark">Tài khoản</h5>
                <p class="text-muted mb-0">
                    Xem thông tin cá nhân và trạng thái tài khoản.
                </p>
            </div>
        </div>
    </a>
</div>

    </div>
</div>

@endsection
