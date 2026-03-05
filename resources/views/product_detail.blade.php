@extends('layout')

@section('title', $product->product_name)

@section('content')
<div class="container my-4">
    <div class="row">
        <div class="col-md-5">
            <img src="{{ asset($product->product_img) }}"
                 class="img-fluid border rounded">
        </div>

        <div class="col-md-7">
            <h3>{{ $product->product_name }}</h3>

            <h4 class="text-danger">
                {{ number_format($product->product_price) }} đ
            </h4>
            <hr>
            <h5>Mô tả sản phẩm</h5>
            <p class="text-muted">
                {{ $product->product_description }}
            </p>
            <a href="{{ url('them-gio-hang/'.$product->product_id) }}"
               class="btn btn-success mt-3">
                🛒 Thêm vào giỏ hàng
            </a>
        </div>
    </div>
</div>
@endsection
