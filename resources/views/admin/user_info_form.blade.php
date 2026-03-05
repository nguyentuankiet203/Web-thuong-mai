@extends('layout')

@section('title', 'Cập nhật người dùng')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="container mt-4">
    <div class="card shadow border-0">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">👤 Thay đổi thông tin người dùng</h4>
        </div>
        <div class="card-body">
            <form action="{{ url('admin/xu-ly-cap-nhat-nguoi-dung') }}" method="POST">
                @csrf
                @foreach ($users as $user)
                    <div class="mb-3">
                        <label for="fullname" class="form-label fw-bold">Tên người dùng:</label>
                        <input type="text" id="fullname" name="fullname" class="form-control"
                               value="{{ $user->user_fullname }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label fw-bold">Tài khoản:</label>
                        <input type="text" id="username" name="username" class="form-control"
                               value="{{ $user->user_usename }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label fw-bold">Địa chỉ:</label>
                        <input type="text" id="address" name="address" class="form-control"
                               value="{{ $user->user_address }}">
                    </div>
                    <input type="hidden" id="fid" name="id" value="{{ $user->user_id }}">
                @endforeach
                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        💾 Cập nhật thông tin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
