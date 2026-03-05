@extends('layout')

@section('title', 'Giỏ hàng')

@section('content')
@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif
@if(session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif
<div class="container my-4">
    <h3 class="mb-4 fw-bold">🛒 Giỏ hàng của bạn</h3>

    @if(session('cart') && count(session('cart')) > 0)
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th width="120">Số lượng</th>
                    <th>Giá</th>
                    <th>Tổng</th>
                    <th width="80">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp

                @foreach(session('cart') as $id => $item)
                    @php
                        $subTotal = $item['price'] * $item['quantity'];
                        $total += $subTotal;
                    @endphp
                    <tr>
                        <td>
                            <img src="{{ asset($item['image']) }}" width="70">
                        </td>
                        <td>{{ $item['name'] }}</td>
                        <td>
                            <form action="{{ url('gio-hang/cap-nhat/' . $id) }}" method="POST">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                       class="form-control form-control-sm"
                                       onchange="this.form.submit()">
                            </form>
                        </td>
                        <td>{{ number_format($item['price']) }} đ</td>
                        <td class="fw-bold">{{ number_format($subTotal) }} đ</td>
                        <td>
                            <a href="{{ url('gio-hang/xoa/' . $id) }}"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Xóa sản phẩm này?')">
                                ✖
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="row">
            <div class="col-md-6">
                <a href="{{ url('danh-sach-san-pham') }}" class="btn btn-outline-secondary">
                    ⬅ Tiếp tục mua hàng
                </a>
            </div>
            <div class="col-md-6 text-end">
                <h5>Tổng tiền:
                    <span class="text-danger fw-bold">
                        {{ number_format($total) }} đ
                    </span>
                </h5>
                <a href="{{ url('thanh-toan') }}" class="btn btn-success mt-2">
                    ✅ Thanh toán
                </a>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            🛒 Giỏ hàng trống. <a href="{{ url('danh-sach-san-pham') }}">Mua sắm ngay</a>
        </div>
    @endif
</div>
@endsection
