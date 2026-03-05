@extends('layout')
@section('title', 'Danh sách sản phẩm (Admin)')

@section('content')
<div class="container my-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-primary fw-bold">
            <i class="bi bi-phone"></i> Danh sách sản phẩm
        </h3>
        <a href="{{ url('admin/them-san-pham') }}" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Thêm sản phẩm
        </a>
    </div>

    {{-- Product grid --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @forelse ($products as $product)
            <div class="col">
                <div class="card h-100 shadow-sm border-0">

                    <div class="ratio ratio-4x3">
                        <img src="{{ asset($product->product_img) }}"
                             class="card-img-top"
                             style="object-fit: contain; background:#f8f9fa; padding:10px;">
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold mb-1">
                            {{ Str::limit($product->product_name, 32) }}
                        </h6>

                        <p class="text-danger fw-bold mb-2">
                            {{ number_format($product->product_price, 0, ',', '.') }} ₫
                        </p>

                        <p class="text-muted small mb-3">
                            {{ Str::limit($product->product_description, 60) }}
                        </p>

                        <div class="mt-auto d-flex justify-content-between">
                            <a href="{{ url('admin/xoa-san-pham/'.$product->product_id) }}"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Bạn có chắc muốn xoá?')">
                                Xóa
                            </a>

                            <a href="{{ url('admin/thong-tin-san-pham/'.$product->product_id) }}"
                               class="btn btn-sm btn-outline-primary">
                                Chi tiết
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted">
                Chưa có sản phẩm nào
            </div>
        @endforelse
    </div>

</div>
@endsection
