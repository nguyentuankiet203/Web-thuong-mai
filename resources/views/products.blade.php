@extends('layout')
@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="container my-4">
    <form method="GET" action="{{ url('danh-sach-san-pham') }}" class="row g-3 mb-4">
        {{-- Danh mục --}}
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">-- Tất cả danh mục --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->category_id }}"
                        {{ request('category') == $cat->category_id ? 'selected' : '' }}>
                        {{ $cat->category_name }}
                    </option>
                @endforeach
            </select>
        </div>
        {{-- Giá --}}
        <div class="col-md-4">
            <select name="price" class="form-select">
                <option value="">-- Tất cả mức giá --</option>
                <option value="1" {{ request('price')=='1' ? 'selected' : '' }}>Dưới 5 triệu</option>
                <option value="2" {{ request('price')=='2' ? 'selected' : '' }}>5 – 10 triệu</option>
                <option value="3" {{ request('price')=='3' ? 'selected' : '' }}>Trên 10 triệu</option>
            </select>
        </div>
        {{-- Nút --}}
        <div class="col-md-4">
            <button class="btn btn-primary w-100">
                🔍 Lọc sản phẩm
            </button>
        </div>
    </form>

    <h3 class="mb-4 text-primary fw-bold">
        <i class="bi bi-phone"></i> Danh sách sản phẩm
    </h3>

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
                        <div class="mt-auto">
                            <a href="{{ url('san-pham/'.$product->product_id) }}"
                               class="btn btn-sm btn-success w-100">
                                <i class="bi bi-cart-plus"></i> Xem chi tiết
                            </a>
                        </div>
                        <div class="mt-auto">
                            <a href="{{ url('them-gio-hang/'.$product->product_id) }}"
                               class="btn btn-sm btn-success w-100">
                                <i class="bi bi-cart-plus"></i> Thêm vào giỏ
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
