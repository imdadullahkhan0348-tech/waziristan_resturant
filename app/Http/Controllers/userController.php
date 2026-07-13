<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class userController extends Controller
{
    public function index(){
        $users=DB::table('users')->get();
        return view('admin/users/index',compact('users'));
    }
    public function edit($id){
        $edit=DB::table('users')->where('id',$id)->first();
        return view('admin/users/edit',compact('edit'));
    }
    public function update(Request $req,$id){
        DB::table('users')->where('id',$id)->update(
            [
                'name'=>$req->name,
                'email'=>$req->email,
                'password'=>$req->password,
                'role'=>$req->role,
            ]
        );
        return redirect('admin/users/index');
    }
    public function delete($id){
        DB::table('users')->where('id',$id)->delete();
        return back();
    }
}
