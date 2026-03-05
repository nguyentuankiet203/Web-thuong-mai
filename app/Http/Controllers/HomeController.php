<?php

namespace App\Http\Controllers;

use App\Models\Products;

class HomeController extends Controller
{
    public function index()
    {
        $products = Products::orderBy('product_id', 'desc')
                            ->take(3)
                            ->get();

        return view('index', compact('products'));
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }
}
