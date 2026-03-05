<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Products;
use App\Models\Categories;

class CategoryController extends Controller
{
    public function insert_form(){
        return view('admin/category_insert_form');
    }
    public function action_insert(Request $request){
        $name=$request->input('name');
        $result=['category_name'=>$name,];
        Categories::insert($result);
        return redirect()->to('admin/danh-sach-danh-muc');
    }
    public function action_update(Request $request)
    {
        $id = $request->input('category_id');
        $name = $request->input('name');
        Categories::where('category_id', $id)
                ->update([
                    'category_name' => $name
                ]);
        return redirect()->to('danh-sach-danh-muc')
                        ->with('success', '✅ Cập nhật thông tin thành công!');
    }

    public function get_all(){
        $categories=Categories::get();
        return view('admin/category_list',['categories'=>$categories]);
    }
    public function del($id){
        $categories=Categories::where('category_id',$id)->delete();
        return redirect()->to('admin/danh-sach-danh-muc');
    }
    public function info($id) {
        $category = Categories::where('category_id', $id)->first();
        return view('admin.category_info', ['category' => $category]);
    }
}