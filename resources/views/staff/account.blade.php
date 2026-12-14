
@extends('layouts.app')

@section('title', 'Thông tin tài khoản Staff')

@section('content')
<div class="container py-4">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm rounded px-3 mb-4">
        <a class="navbar-brand fw-bold text-danger" href="{{ route('staff.dashboard') }}">
            <i class="bi bi-shop"></i> SelfRestaurant
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-muted">
                <i class="bi bi-person-circle"></i>
                {{ $user->name }}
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
    <div class="mb-4">
        <h3 class="fw-bold">
            <i class="bi bi-person-circle text-danger"></i>
            Thông tin tài khoản
        </h3>
        <p class="text-muted mb-0">
            Xem thông tin cá nhân và trạng thái tài khoản nhân viên.
        </p>
    </div>

    {{-- Thông tin tài khoản --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="text-center mb-4">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}"
                         alt="Ảnh đại diện"
                         class="rounded-circle border"
                         style="width: 120px; height: 120px; object-fit: cover;">
                @else
                    <div class="rounded-circle bg-light border d-inline-flex align-items-center justify-content-center"
                         style="width: 120px; height: 120px;">
                        <i class="bi bi-person-fill text-secondary" style="font-size: 60px;"></i>
                    </div>
                @endif

                <h4 class="fw-bold mt-3">{{ $user->name }}</h4>

                <span class="badge bg-primary">
                    {{ $user->role?->name ?? 'Chưa xác định vai trò' }}
                </span>
            </div>

            <hr>

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small">Họ và tên</label>
                    <div class="fw-semibold">
                        <i class="bi bi-person me-2 text-danger"></i>
                        {{ $user->name }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Email</label>
                    <div class="fw-semibold">
                        <i class="bi bi-envelope me-2 text-danger"></i>
                        {{ $user->email }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Số điện thoại</label>
                    <div class="fw-semibold">
                        <i class="bi bi-telephone me-2 text-danger"></i>
                        {{ $user->phone ?: 'Chưa cập nhật' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Địa chỉ</label>
                    <div class="fw-semibold">
                        <i class="bi bi-geo-alt me-2 text-danger"></i>
                        {{ $user->address ?: 'Chưa cập nhật' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Vai trò</label>
                    <div class="fw-semibold">
                        {{ $user->role?->name ?? 'Chưa xác định' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Trạng thái tài khoản</label>
                    <div>
                        @if($user->is_active)
                            <span class="badge bg-success">Đang hoạt động</span>
                        @else
                            <span class="badge bg-danger">Đã bị khóa</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Ngày tạo tài khoản</label>
                    <div class="fw-semibold">
                        {{ $user->created_at?->format('d/m/Y H:i') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
            Quay lại Dashboard
        </a>
    </div>

</div>
@endsection
