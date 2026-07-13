<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class adminController extends Controller
{
    public function dashboard(){
        $users= DB::table('users')->count();
        // dd($users);
        $products=DB::table('products')->where('status',1)->count();
        $pending=DB::table('orders')->where('status','pending')->count();
        // dd($pending);
        $completed=DB::table('orders')->where('status','completed')->sum('total');
        $totalorders=DB::table('orders')->count();
        return view('admin/inc/dashboard',compact('users','products','pending','completed','totalorders'));
    }
}
