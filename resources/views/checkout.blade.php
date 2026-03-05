@extends('layout')

@section('title', 'Thanh toán')

@section('content')
<div class="container my-4">
    <h3 class="mb-4 fw-bold text-primary">
        <i class="bi bi-credit-card"></i> Thanh toán
    </h3>
    @php
        $cart = session('cart', []);
        $total = 0;
    @endphp
    @if(count($cart) > 0)
    <div class="row">
        {{-- THÔNG TIN KHÁCH HÀNG --}}
        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <div class="card-header fw-bold">
                    📦 Thông tin nhận hàng
                </div>
                <div class="card-body">
                    <form action="{{ url('xu-ly-thanh-toan') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Họ tên</label>
                            <input type="text" name="fullname" class="form-control"
                                   value="{{ session('username') ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Địa chỉ</label>
                            <textarea name="address" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phương thức thanh toán</label>
                            <select name="payment_method" class="form-select">
                                <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                                <option value="bank">Chuyển khoản ngân hàng</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100 mt-2">
                            ✅ Xác nhận đặt hàng
                        </button>
                    </form>
                </div>
            </div>
        </div>
        {{-- ĐƠN HÀNG --}}
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">
                    🛒 Đơn hàng của bạn
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">SL</th>
                                <th class="text-end">Giá</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $item)
                                @php
                                    $sub = $item['price'] * $item['quantity'];
                                    $total += $sub;
                                @endphp
                                <tr>
                                    <td>{{ $item['name'] }}</td>
                                    <td class="text-center">{{ $item['quantity'] }}</td>
                                    <td class="text-end">{{ number_format($sub, 0, ',', '.') }} ₫</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2">Tổng cộng</th>
                                <th class="text-end text-danger">
                                    {{ number_format($total, 0, ',', '.') }} ₫
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @else
        <div class="alert alert-info">
            🛒 Giỏ hàng trống. <a href="{{ url('danh-sach-san-pham') }}">Quay lại mua sắm</a>
        </div>
    @endif
</div>
@endsection
