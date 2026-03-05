@extends('layout')

@section('title', 'Liên hệ')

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
<div class="container my-5">
    {{-- TIÊU ĐỀ --}}
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-envelope"></i> Liên hệ với chúng tôi
        </h2>
        <p class="text-muted">
            Nếu bạn có thắc mắc hoặc cần hỗ trợ, hãy gửi thông tin cho chúng tôi
        </p>
    </div>
    <div class="row g-4">
        {{-- FORM LIÊN HỆ --}}
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ url('gui-lien-he') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Họ và tên</label>
                            <input type="text" name="name" class="form-control"
                                   placeholder="Nhập họ tên của bạn" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="example@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nội dung</label>
                            <textarea name="message" rows="5" class="form-control"
                                      placeholder="Nhập nội dung liên hệ..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            📤 Gửi liên hệ
                        </button>
                    </form>
                </div>
            </div>
        </div>
        {{-- THÔNG TIN LIÊN HỆ --}}
        <div class="col-md-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">📍 Thông tin liên hệ</h5>
                    <p class="mb-2">
                        <i class="bi bi-geo-alt-fill text-danger"></i>
                        123 Đường ABC, Quận 1, TP.HCM
                    </p>
                    <p class="mb-2">
                        <i class="bi bi-telephone-fill text-success"></i>
                        0909 123 456
                    </p>
                    <p class="mb-2">
                        <i class="bi bi-envelope-fill text-primary"></i>
                        support@shopdemo.com
                    </p>
                    <hr>
                    <h6 class="fw-bold">🌐 Kết nối với chúng tôi</h6>
                    <div class="d-flex gap-3 fs-4">
                        <a href="#" class="text-primary"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-info"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-danger"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
