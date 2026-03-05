@extends('layout')

@section('title', 'Cập nhật sản phẩm')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="container mt-4">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">🛠 Thay đổi thông tin sản phẩm</h4>
        </div>
        <div class="card-body">

            <form action="{{ url('admin/xu-ly-cap-nhat-san-pham') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @foreach ($products as $product)
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Tên sản phẩm:</label>
                        <input type="text" id="name" name="name" class="form-control"
                               value="{{ $product->product_name }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label fw-bold">Giá:</label>
                        <input type="text" id="price" name="price" class="form-control"
                               value="{{ $product->product_price }}">
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label fw-bold">Danh mục:</label>
                        <select name="category" id="category" class="form-select">
                            @foreach ($categories as $category)
                                <option value="{{ $category->category_id }}"
                                    {{ $category->category_id == $product->product_category ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="img" class="form-label fw-bold">Ảnh:</label>
                        <input type="file" id="img" name="img" class="form-control">
                        <input type="hidden" id="img_old" name="img_old" value="{{ $product->product_img }}">
                        <div class="mt-2">
                            <img src="{{ asset($product->product_img) }}" alt="Ảnh sản phẩm"
                                 class="img-thumbnail" width="120" height="120">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Chi tiết:</label>
                        <textarea id="description" name="description" class="form-control" rows="5">{{ $product->product_description }}</textarea>
                    </div>

                    <input type="hidden" id="id" name="id" value="{{ $product->product_id }}">
                @endforeach

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4">
                        💾 Cập nhật sản phẩm
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
