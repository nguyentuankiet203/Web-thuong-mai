<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Products;
use App\Models\Categories;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
   public function insert_form() {
      return view('admin/user_insert_form');
   }
   public function action_insert(REQUEST $request){
      $name= $request->input("username");
      $fullname= $request->input("fullname");
      $password= $request->input("password");
      $address= $request->input("address");
      
      $result=['user_usename'=>$name,
               'user_password'=>$password,
               'user_fullname'=>$fullname,
               'user_address'=>$address,
               'role' => $request->input('role', 'user')];
      User::insert($result);
      return redirect()->to('/');
   }
   public function action_update(REQUEST $request){
      $name= $request->input("username");
      $fullname= $request->input("fullname");
      $id= $request->input("id");
      $address= $request->input("address");
      $result=['user_usename'=>$name,
               'user_fullname'=>$fullname,
               'user_address'=>$address];
      User::where('user_id',$id)->update($result);
      return redirect()->back()->with('success', '✅ Cập nhật thông tin thành công!');
      return redirect()->to('danh-sach-nguoi-dung');
   }
   public function get_all(){
      $users=User::all();
      return view('admin/user_list',['users'=>$users]);
   }
   public function del($id){
      $users=User::where('user_id',$id)->delete();
      return redirect()->to('danh-sach-nguoi-dung');
   }
   public function info($id){
      $users=User::where('user_id',$id)->get();
      return view('admin/user_info_form',['users'=>$users]);
   }
   public function showLoginForm()
   {
      return view('login');
   }
   public function login(Request $request)
   {
      $user = DB::table('user')
         ->where('user_usename', $request->username)
         ->first();

      if (!$user) {
         return back()->withErrors(['msg' => 'Tài khoản không tồn tại']);
      }

      if ($request->password !== $user->user_password) {
         return back()->withErrors(['msg' => 'Sai mật khẩu']);
      }

      session([
         'user_id'  => $user->user_id,
         'role'     => $user->role,
         'username' => $user->user_usename,
         'fullname' => $user->user_fullname,
      ]);

      if ($user->role === 'admin') {
         return redirect('/admin/dashboard');
      }

      return redirect('/');
   }

   public function logout()
   {
      session()->forget(['user_id', 'username', 'user_name', 'user_fullname', 'role']);
      return redirect('dang-nhap');
   }
}

