<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Categories;
class UsersController extends Controller
{
    public function index()
    {
        $products = Products::orderBy('product_id','desc')
                            ->take(3)
                            ->get();

        return view('index', compact('products'));
    }
    public function products(Request $request)
    {
        $query = Products::query();
        if ($request->filled('category')) {
            $query->where('product_category', $request->category);
        }
        if ($request->filled('price')) {
            switch ($request->price) {
                case '1':
                    $query->where('product_price', '<', 5000000);
                    break;
                case '2':
                    $query->whereBetween('product_price', [5000000, 10000000]);
                    break;
                case '3':
                    $query->where('product_price', '>', 10000000);
                    break;
            }
        }
        $products = $query->get();
        $categories = Categories::all();
        return view('products', compact('products', 'categories'));
    }
    public function productDetail($id)
    {
        $product = Products::find($id);
        if (!$product) {
            abort(404, 'Sản phẩm không tồn tại');
        }
        return view('product_detail', compact('product'));
    }
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }
    public function addToCart($id)
    {
        $product = Products::find($id);

        if (!$product) {
            return back()->with('error','Sản phẩm không tồn tại');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name'     => $product->product_name,
                'price'    => $product->product_price,
                'quantity' => 1,
                'image'    => $product->product_img
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success','Đã thêm vào giỏ hàng');
    }
    public function removeCart($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return back()->with('success','Đã xóa sản phẩm');
    }
    public function checkout()
    {
        session()->forget('cart');
        return redirect('gio-hang')->with('success','Đặt hàng thành công');
    }
    public function contactPage()
    {
        return view('contact');
    }
    public function sendContact(Request $request)
    {
        return redirect()->back()->with('success', '📨 Gửi liên hệ thành công!');
    }
    public function updateCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, (int)$request->quantity);
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }
}
