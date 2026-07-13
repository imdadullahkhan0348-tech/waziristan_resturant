<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
class frontendController extends Controller
{
    public function index(){
        $products=DB::table('products')->where('status',1)->get();
        $abouts=DB::table('abouts')->get();
        $heros=DB::table('hero')->get();
        return view('frontend/index',compact('products','abouts','heros'));
    }

    public function menu(){
        $products=DB::table('products')->where('status',1)->get();
        return view('frontend/menu',compact('products'));
    }
    public function detail($id){
        $product=DB::table('products')->where('id',$id)->first();
        // dd($products);
        return view('frontend/item_detail',compact('product'));
    }
    public function about(){
        return view('frontend/about');
    }
    public function addtocart(Request $req){
     
    // dd($req->all());
      if(!session()->has('cart_user_id')){
          session()->put('cart_user_id', uniqid('guest_'));
       }


        $userid=session('cart_user_id');
        // dd($userid);
        $products=DB::table('products')->where('id',$req->product_id)->first();
        $uniqe=$products->id;
        // dd($uniqe);
        if($products){
            $cartitem=\Cart::session( $userid)->get($uniqe);
            // dd($cartitem);
            if($cartitem){
                \Cart::update($uniqe,array(
                    'quantity'=>$req->qty,
                ));
            }else{
                $add=\Cart::session( $userid)->add(
                    [
                        'id'=>$uniqe,
                        'name'=>$products->name,
                        'price'=>$products->price,
                        'quantity'=>$req->qty,
                        'image'=>$products->image,
                    ]
                );
                // dd($add);
            }
            return redirect('frontend/cart');

        }
    }
    public function cart(){
        return view('frontend/cart');
    }

    public function remove($id){
        // dd($id);
        $userid=session()->get('cart_user_id');
        \Cart::session($userid)->remove($id);
        return back();

    }
    public function checkout(Request $req){
        // dd($req->all());
                $userid=session()->get('cart_user_id');

        $order=[
            'name'=>$req->name,
            'email'=>$req->email,
            'phone'=>$req->phone,
            'address'=>$req->address,
            'city'=>$req->city,
            'zipcode'=>$req->zipcode,
            'total'=>\Cart::session($userid)->getTotal(),
            'status'=>'pending',
        ];
        $order_id=DB::table('orders')->insertGetid($order);
        // dd($order_id);
        foreach(\Cart::session($userid)->getcontent() as $item){
            $order_detail=[
                'name'=>$item->name,
                'price'=>$item->price,
                'product_id'=>$item->id,
                'order_id'=>$order_id,
                
            ];
            DB::table('order_details')->insert($order_detail);
        }
        \cart::clear();
        return redirect('frontend/index')->with('orderbook','your order is delivered successfully');

    }
    
}
