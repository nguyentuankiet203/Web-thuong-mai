{{-- resources/views/index.blade.php --}}
@extends('layout')

@section('content')
<div class="container-fluid bg-primary text-white py-5">
    <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start">
            <h1 class="display-4 fw-bold mb-3">📱 Khám phá điện thoại mới nhất</h1>
            <p class="lead mb-4">Các mẫu smartphone hot nhất, giá tốt nhất, cập nhật mỗi ngày.</p>
            <a href="{{ url('danh-sach-san-pham') }}" class="btn btn-light btn-lg fw-bold">
                Xem sản phẩm
            </a>
        </div>
        <div class="col-md-6 text-center">
            <img src="{{ asset('img/iphone-17-pro-cam-thumb-600x600.jpg') }}" width="300" alt="Smartphone" class="img-fluid">
        </div>
    </div>
</div>
@endsection
