@extends('layout')

@section('title', 'Danh sách danh mục')

@section('content')

<div class="mb-3 text-end">
    <a href="{{ url('admin/them-danh-muc') }}" class="btn btn-success">
        ➕ Thêm danh mục
    </a>
</div>

<table border="1" class="table table-bordered table-hover">
    <caption class="fw-bold">Danh sách danh mục</caption>
    <thead class="table-light">
        <tr>
            <th>STT</th>
            <th>Tên danh mục</th>
            <th colspan="2">Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $category)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $category->category_name }}</td>
            <td>
                <a href="{{ url('admin/thong-tin-danh-muc/' . $category->category_id) }}">
                    <img src="{{ asset('admin/img/insert.png') }}" alt="Sửa" width="40">
                </a>
            </td>
            <td>
                <a href="{{ url('admin/xoa-danh-muc/' . $category->category_id) }}"
                   onclick="return confirm('Bạn có chắc muốn xoá?')">
                    <img src="{{ asset('admin/img/delete.png') }}" alt="Xoá" width="40">
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
