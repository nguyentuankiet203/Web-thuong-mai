@extends('layout')

@section('content')
<div class="container mt-4">

    {{-- Hiển thị thông báo thành công --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Form cập nhật danh mục --}}
    <form action="{{ url('admin/xu-ly-cap-nhat-danh-muc') }}" method="POST">
        @csrf

        {{-- Input ẩn gửi ID --}}
        <input type="hidden" name="category_id" value="{{ $category->category_id }}">

        <div class="mb-3">
            <label for="name" class="form-label fw-bold">Tên danh mục:</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="{{ $category->category_name }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>
</div>
@endsection
