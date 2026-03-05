@extends('layout')

@section('title', 'Thêm sản phẩm')

@section('content')
<div class="container mt-4">
    <div class="card shadow border-0">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">➕ Thêm sản phẩm mới</h4>
        </div>

        <div class="card-body">
            <form action="{{ url('admin/xu-ly-them-san-pham') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Tên sản phẩm:</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label fw-bold">Giá:</label>
                    <input type="number" id="price" name="price" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="img" class="form-label fw-bold">Hình ảnh:</label>
                    <input type="file" id="img" name="img" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label fw-bold">Danh mục:</label>
                    <select name="category" id="category" class="form-select">
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Mô tả:</label>
                    <textarea name="description" id="description" class="form-control" rows="5"></textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4">
                        💾 Thêm sản phẩm
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
