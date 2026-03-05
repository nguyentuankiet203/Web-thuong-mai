<?php
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UsersController;
// Đăng nhập/đăng xuất
Route::get('dang-nhap', [UserController::class, 'showLoginForm']);
Route::post('xu-ly-dang-nhap', [UserController::class, 'login']);
Route::get('dang-xuat', [UserController::class, 'logout']);
Route::get('dang-ki', function(){return view('regiter');});

// ================= ADMIN =================
Route::get('admin/dashboard', [HomeController::class, 'dashboard']);

Route::get('admin/danh-sach-nguoi-dung', [UserController::class, 'get_all']);
Route::get('admin/them-nguoi-dung', [UserController::class, 'insert_form']);
Route::post('admin/xu-ly-them-nguoi-dung', [UserController::class, 'action_insert']);
Route::get('admin/xoa-nguoi-dung/{id}', [UserController::class, 'del']);
Route::get('admin/thong-tin-nguoi-dung/{id}', [UserController::class, 'info']);
Route::post('admin/xu-ly-cap-nhat-nguoi-dung', [UserController::class, 'action_update']);

Route::get('admin/danh-sach-san-pham', [ProductController::class, 'get_all']);
Route::get('admin/them-san-pham', [ProductController::class, 'insert_form']);
Route::post('admin/xu-ly-them-san-pham', [ProductController::class, 'action_insert']);
Route::get('admin/xoa-san-pham/{id}', [ProductController::class, 'del']);
Route::get('admin/thong-tin-san-pham/{id}', [ProductController::class, 'info']);
Route::post('admin/xu-ly-cap-nhat-san-pham', [ProductController::class, 'action_update']);
Route::get('admin/danh-sach-danh-muc', [CategoryController::class, 'get_all']);
Route::get('admin/them-danh-muc', [CategoryController::class, 'insert_form']);
Route::post('admin/xu-ly-them-danh-muc-san-pham', [CategoryController::class, 'action_insert']);
Route::get('admin/xoa-danh-muc/{id}', [CategoryController::class, 'del']);
Route::get('admin/thong-tin-danh-muc/{id}', [CategoryController::class, 'info']);
Route::post('admin/xu-ly-cap-nhat-danh-muc', [CategoryController::class, 'action_update']);


// ================= Người dùng =================

Route::get('/', [UsersController::class, 'index']);
Route::get('lien-he', [UsersController::class, 'contact']);
Route::get('danh-sach-san-pham', [UsersController::class, 'products']);
Route::get('san-pham/{id}', [UsersController::class, 'productDetail']);
Route::get('gio-hang', [UsersController::class, 'cart']);
Route::get('them-gio-hang/{id}', [UsersController::class, 'addToCart']);
Route::post('gio-hang/cap-nhat/{id}', [UsersController::class, 'updateCart']);
Route::get('gio-hang/xoa/{id}', [UsersController::class, 'removeCart']);
Route::get('thanh-toan', [UsersController::class, 'checkout']);
Route::get('lien-he', [UsersController::class, 'contactPage']);
Route::post('gui-lien-he', [UsersController::class, 'sendContact']);
Route::get('profile', function(){return view('profile');});
// Xem session (debug)
Route::get('get-session', function () {
    return session()->all();
});
