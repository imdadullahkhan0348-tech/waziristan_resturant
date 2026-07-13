<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class orderController extends Controller
{
  public function list(){
        $orders=DB::table('orders')->get();
        return view('admin/order/index', compact('orders'));
  }
  public function collect($id ,$status){
  
   DB::table('orders')->where('id', $id)
    ->update(['status'=>$status]);
    return back()->with('statusupd','Your order is completed successfully');
  }
}
