@extends('layout')

@section('title', 'Danh sách người dùng')

@section('content')
<div class="card">
  <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <span>📋 Danh sách người dùng</span>
      <a href="{{ url('admin/them-nguoi-dung') }}" class="btn btn-light btn-sm">+ Thêm người dùng</a>
  </div>

  <div class="card-body p-0">
    <table class="table table-bordered table-hover mb-0">
        <thead class="table-light text-center">
            <tr>
                <th>Tài khoản</th>
                <th>Họ tên</th>
                <th>Địa chỉ</th>
                <th colspan="2">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->user_usename }}</td>
                <td>{{ $user->user_fullname }}</td>
                <td>{{ $user->user_address }}</td>
                <td class="text-center">
                    <a href="{{ url('admin/thong-tin-nguoi-dung/' . $user->user_id) }}" class="btn btn-sm">
                     <img src="{{asset('admin/img/insert.png')}}" alt="" width=40>
                    </a>
                </td>
                <td class="text-center">
                    <a href="{{ url('admin/xoa-nguoi-dung/' . $user->user_id) }}" class="btn btn-sm" onclick="return confirm('Bạn có chắc muốn xoá?')">
                    <img src="{{asset('admin/img/delete.png')}}" alt="" width=40></a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
  </div>
</div>
@endsection
