<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Products;
use App\Models\Categories;

class ProductController extends Controller
{
    // ========== ADMIN ==========

    public function insert_form(){
        $categories = Categories::all();
        return view('admin/product_insert_form', compact('categories'));
    }

    public function action_insert(Request $request){
        $img_name = null;

        if ($request->hasFile('img')) {
            $request->file('img')->move('img', $request->file('img')->getClientOriginalName());
            $img_name = 'img/'.$request->file('img')->getClientOriginalName();
        }

        Products::insert([
            'product_name'        => $request->name,
            'product_price'       => $request->price,
            'product_description' => $request->description,
            'product_img'         => $img_name,
            'product_category'    => $request->category,
        ]);

        return redirect('admin/danh-sach-san-pham');
    }

    public function get_all(){
        $products = Products::join('category','product_category','=','category_id')->get();
        return view('admin/product_list', compact('products'));
    }

    public function info($id){
        $products = Products::join('category','product_category','=','category_id')
                            ->where('product_id',$id)->get();
        $categories = Categories::all();
        return view('admin/product_info_form', compact('products','categories'));
    }

    public function action_update(Request $request){
        $img_name = $request->img_old;

        if ($request->hasFile('img')) {
            $request->file('img')->move('img', $request->file('img')->getClientOriginalName());
            $img_name = 'img/'.$request->file('img')->getClientOriginalName();
        }

        Products::where('product_id',$request->id)->update([
            'product_name'        => $request->name,
            'product_price'       => $request->price,
            'product_description' => $request->description,
            'product_img'         => $img_name,
            'product_category'    => $request->category,
        ]);

        return redirect()->back()->with('success','Cập nhật thành công');
    }

    public function del($id){
        Products::where('product_id',$id)->delete();
        return redirect('admin/danh-sach-san-pham');
    }
}
