@extends('layout')

@section('title', 'Hồ sơ cá nhân')

@section('content')
<div class="container my-5">

    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- THÔNG TIN CÁ NHÂN --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white fw-bold">
                    👤 Hồ sơ cá nhân
                </div>
                <div class="card-body">

                    {{-- THÔNG BÁO --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ url('cap-nhat-profile') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Họ và tên</label>
                            <input type="text" name="fullname" class="form-control"
                                   value="{{ session('fullname') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tài khoản</label>
                            <input type="text" class="form-control"
                                   value="{{ session('username') }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Địa chỉ</label>
                            <input type="text" name="address" class="form-control"
                                   value="{{ session('address') }}">
                        </div>
                    </form>

                </div>
            </div>
            {{-- ĐỔI MẬT KHẨU --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning fw-bold">
                    🔐 Đổi mật khẩu
                </div>
                <div class="card-body">

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ url('doi-mat-khau') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mật khẩu hiện tại</label>
                            <input type="password" name="old_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mật khẩu mới</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nhập lại mật khẩu mới</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>

                        <div class="text-end">
                            <button class="btn btn-warning">
                                🔁 Đổi mật khẩu
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
