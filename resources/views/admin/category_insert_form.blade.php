@extends('layout')

@section('title', 'Thêm danh mục sản phẩm')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white fw-bold">
                    ➕ Thêm danh mục sản phẩm
                </div>
                <div class="card-body">
                    <form action="{{ url('admin/xu-ly-them-danh-muc-san-pham') }}" 
                          method="POST" 
                          enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Tên danh mục <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                class="form-control"
                                placeholder="Nhập tên danh mục..."
                                required
                            >
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ url('admin/danh-sach-danh-muc') }}" class="btn btn-secondary">
                                ⬅ Quay lại
                            </a>
                            <button type="submit" class="btn btn-success">
                                💾 Thêm danh mục
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
