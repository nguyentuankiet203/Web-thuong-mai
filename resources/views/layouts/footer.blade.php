{{-- resources/views/layouts/footer.blade.php --}}
<footer class="bg-dark text-light pt-5 pb-3 mt-5 border-top">
    <div class="container">
        <div class="row text-start">
            {{-- Logo & Giới thiệu --}}
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold mb-2">📱 MobileShop</h5>
                <p class="small text-muted">Chuyên bán điện thoại chính hãng, giá tốt, bảo hành 12 tháng. Hỗ trợ tư vấn tận tình, giao hàng toàn quốc.</p>
            </div>

            {{-- Liên kết nhanh --}}
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold mb-2">Liên kết nhanh</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/') }}" class="text-light text-decoration-none">Trang chủ</a></li>
                    <li><a href="{{ url('san-pham') }}" class="text-light text-decoration-none">Sản phẩm</a></li>
                    <li><a href="{{ url('gioi-thieu') }}" class="text-light text-decoration-none">Giới thiệu</a></li>
                    <li><a href="{{ url('lien-he') }}" class="text-light text-decoration-none">Liên hệ</a></li>
                </ul>
            </div>

            {{-- Thông tin liên hệ --}}
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold mb-2">Liên hệ</h6>
                <p class="small mb-1">📍 Địa chỉ: 123 Đường ABC, Quận XYZ, TP.HCM</p>
                <p class="small mb-1">📞 Hotline: 0909 123 456</p>
                <p class="small mb-1">✉ Email: support@mobileshop.com</p>
                <div class="mt-2">
                    <a href="#" class="text-light me-2"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#" class="text-light me-2"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#" class="text-light me-2"><i class="bi bi-twitter fs-5"></i></a>
                </div>
            </div>
        </div>

        <hr class="bg-secondary">

        <div class="text-center small text-muted">
            © 2025 MobileShop. All rights reserved.
        </div>
    </div>
</footer>
