
@extends('layouts.app')

@section('title', 'Quản lý bàn ăn')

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
    <div class="mb-4">
        <h3 class="fw-bold">
            <i class="bi bi-grid-3x3-gap text-danger"></i>
            Quản lý bàn ăn
        </h3>
        <p class="text-muted mb-0">
            Theo dõi danh sách và tình trạng bàn ăn trong nhà hàng.
        </p>
    </div>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Thống kê --}}
    <div class="row g-3 mb-4">
        @php
            $available = $tables->getCollection()->where('status', 'Available')->count();
            $occupied = $tables->getCollection()->where('status', 'Occupied')->count();
            $reserved = $tables->getCollection()->where('status', 'Reserved')->count();
            $maintenance = $tables->getCollection()->where('status', 'Maintenance')->count();
        @endphp

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Còn trống</div>
                    <h3 class="text-success fw-bold">{{ $available }}</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Đang phục vụ</div>
                    <h3 class="text-danger fw-bold">{{ $occupied }}</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Đã đặt trước</div>
                    <h3 class="text-primary fw-bold">{{ $reserved }}</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Bảo trì</div>
                    <h3 class="text-secondary fw-bold">{{ $maintenance }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Danh sách bàn --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Danh sách bàn ăn</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>Mã bàn</th>
                            <th>Sức chứa</th>
                            <th>Trạng thái</th>
                            <th>Số đơn hàng</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tables as $index => $table)
                            <tr>
                                <td>{{ $tables->firstItem() + $index }}</td>

                                <td class="fw-bold">
                                    {{ $table->table_number }}
                                </td>

                                <td>
                                    <i class="bi bi-people"></i>
                                    {{ $table->capacity }} người
                                </td>

                                <td>
                                    @if($table->status === 'Available')
                                        <span class="badge bg-success">Còn trống</span>
                                    @elseif($table->status === 'Occupied')
                                        <span class="badge bg-danger">Đang phục vụ</span>
                                    @elseif($table->status === 'Reserved')
                                        <span class="badge bg-primary">Đã đặt trước</span>
                                    @elseif($table->status === 'Maintenance')
                                        <span class="badge bg-secondary">Bảo trì</span>
                                    @else
                                        <span class="badge bg-dark">{{ $table->status }}</span>
                                    @endif
                                </td>

                                <td>{{ $table->orders_count }}</td>

                                <td>
                                    <a href="{{ route('staff.restaurant-tables.show', $table->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Chi tiết
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Chưa có bàn ăn nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $tables->links() }}
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('staff.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại Dashboard
        </a>
    </div>

</div>
@endsection
