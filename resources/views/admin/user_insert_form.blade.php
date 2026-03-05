@extends('layout')

@section('title', 'Thêm người dùng')

@section('content')
<div class="container mt-4">
    <div class="card shadow border-0">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">🧾 Đăng ký người dùng mới</h4>
        </div>
        <div class="card-body">
            <form action="{{ url('admin/xu-ly-them-nguoi-dung') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Tên người dùng</label>
                    <input type="text" name="fullname" class="form-control"
                           placeholder="Nhập họ và tên" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Tài khoản</label>
                    <input type="text" name="username" class="form-control"
                           placeholder="Nhập tên đăng nhập" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Mật khẩu</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Nhập mật khẩu" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Địa chỉ</label>
                    <input type="text" name="address" class="form-control"
                           placeholder="Nhập địa chỉ">
                </div>
                {{-- CHỈ ADMIN MỚI THẤY --}}
                @if(session('role') === 'admin')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Quyền</label>
                        <select name="role" class="form-select">
                            <option value="user">Người dùng</option>
                            <option value="admin">Quản trị</option>
                        </select>
                    </div>
                @endif
                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4">
                        Đăng kí
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
