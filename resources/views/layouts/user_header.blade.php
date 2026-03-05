<div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active fw-bold text-warning' : '' }}"
                           href="{{ url('/') }}">
                            Trang chủ
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('danh-sach-san-pham*') ? 'active fw-bold text-warning' : '' }}"
                           href="{{ url('danh-sach-san-pham') }}">
                            Sản phẩm
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('lien-he') ? 'active fw-bold text-warning' : '' }}"
                           href="{{ url('lien-he') }}">
                            Liên hệ
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('gio-hang') ? 'active fw-bold text-warning' : '' }}"
                           href="{{ url('gio-hang') }}">
                            🛒 Giỏ hàng
                            (<span id="cart-count">
                                {{ array_sum(array_column(session('cart', []), 'quantity')) }}
                            </span>)
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    @if(session()->has('username'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('profile') ? 'active fw-bold text-warning' : '' }}"
                               href="{{ url('profile') }}">
                                {{ session('username') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="{{ url('dang-xuat') }}">
                                Thoát
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('dang-nhap') ? 'active fw-bold text-warning' : '' }}"
                               href="{{ url('dang-nhap') }}">
                                Đăng nhập
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('them-nguoi-dung') ? 'active fw-bold text-warning' : '' }}"
                               href="{{ url('dang-ki') }}">
                                Đăng ký
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
</div>
