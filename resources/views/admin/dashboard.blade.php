<!-- @extends('layout') -->
@section('title', 'Admin Dashboard')

@section('content')
<div class="container my-5">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-speedometer2"></i> Bảng điều khiển quản trị
        </h2>
        <p class="text-muted">Quản lý toàn bộ hệ thống TGDD</p>
    </div>

    {{-- Dashboard Cards --}}
    <div class="row g-4">

        {{-- SẢN PHẨM --}}
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-phone fs-1 text-primary"></i>
                    <h5 class="mt-3 fw-bold">Sản phẩm</h5>
                    <p class="text-muted small">Quản lý danh sách sản phẩm</p>
                    <a href="{{ url('admin/danh-sach-san-pham') }}" class="btn btn-outline-primary btn-sm">
                        Xem
                    </a>
                </div>
            </div>
        </div>

        {{-- DANH MỤC --}}
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-tags fs-1 text-success"></i>
                    <h5 class="mt-3 fw-bold">Danh mục</h5>
                    <p class="text-muted small">Quản lý danh mục sản phẩm</p>
                    <a href="{{ url('admin/danh-sach-danh-muc') }}" class="btn btn-outline-success btn-sm">
                        Xem
                    </a>
                </div>
            </div>
        </div>

        {{-- NGƯỜI DÙNG --}}
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people fs-1 text-warning"></i>
                    <h5 class="mt-3 fw-bold">Tài khoản</h5>
                    <p class="text-muted small">Quản lý người dùng</p>
                    <a href="{{ url('admin/danh-sach-nguoi-dung') }}" class="btn btn-outline-warning btn-sm">
                        Xem
                    </a>
                </div>
            </div>
        </div>

        {{-- ĐƠN HÀNG --}}
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-receipt fs-1 text-danger"></i>
                    <h5 class="mt-3 fw-bold">Đơn hàng</h5>
                    <p class="text-muted small">Duyệt và xử lý đơn hàng</p>
                    <a href="{{ url('admin/don-hang') }}" class="btn btn-outline-danger btn-sm">
                        Duyệt
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
