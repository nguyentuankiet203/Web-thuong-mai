<div>
    {{-- Banner Admin --}}
    <div class="bg-primary text-white text-center py-3 shadow-sm" style="letter-spacing: 1px;">
        <h3 class="mb-0 fw-bold text-uppercase">
            ⚙️ Quản Trị Hệ Thống TGDD
        </h3>
    </div>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/admin/dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('admin/danh-sach-san-pham') }}">
                            Sản phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('admin/danh-sach-danh-muc') }}">
                            Danh mục
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('admin/danh-sach-nguoi-dung') }}">
                            Người dùng
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link text-info">
                            {{ session('username') }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="{{ url('dang-xuat') }}">
                            Thoát
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>
