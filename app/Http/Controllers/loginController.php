<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class loginController extends Controller
{
    public function login(){
      
        return view('admin/login/user');

    }
  
    public function insert(Request $req){
       $login= DB::table('users')->where('email',$req->email)
          ->where('password' , $req->password)->first();
        //   dd($login);

          if(isset($login) && $login->email !=""){
            
            session()->put('foodlogin',$login);
            return redirect('admin/inc/dashboard')->with('login','Your login successfully');
            }
            else{
              session()->flush();
              return redirect('login')->with('failed','please register first');
              }
          
    }
    public function logout(){
      session()->flush();
      return redirect('login');
    }

    public function user(){
      return view('admin/login/newuser');
    }
    public function admituser(Request $req){
       DB::table('users')->insert(
        [
          'name'=>$req->name,
          'email'=>$req->email,
          'password'=>$req->password,
          'role'=>$req->role,
        ]
       );
       return redirect('frontend/index')->with('userregister','Your successfully registered');
    }
    public function comentuser(){
      return view('admin/comment/usercomment');
    }
    public function insertcomnt(Request $req){
      if(!session()->has('foodlogin')){
        return redirect('reguser')->with('failed','please login first');
      }
      $user_id=session()->get('foodlogin');
      $data=[
        'name'=>$req->name,
        'email'=>$req->email,
        'password'=>$req->password,
        'role'=>null,
      ];
      dd($data);
    }
}
