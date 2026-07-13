@extends('frontend/master')
@section('content')
<style>
    .Checkout{
        background-color: rgb(240, 247, 244);
        padding: 15px;
    }
</style>

    
   <section class="cart section">
    <div class="container my-5">
        <h2 class="text-center Checkout mb-4">🛒 Cart</h2>
        <table class="table table-bordered mb-4">
            <thead>
                <tr>
                  
                    <th>prd_id</th>
                    <th>Item</th>
                    <th>price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>image</th>
                    <th>Action</th>
                </tr>
            </thead>
            @php
             $userid=session()->get('cart_user_id');
            $items=\Cart::session($userid)->getcontent();
            
            @endphp
            <tbody id="cart-items">
                @foreach($items as $item)
                @php  
               
            
                $image=DB::table('products')->where('id',$item->id)->pluck('image')->first();
                @endphp
                <tr>
                   
                    <td>{{$item->id}}</td>
                    <td>{{$item->name}}</td>
                    <td>{{$item->price}}</td>
                    <td>{{$item->quantity}}</td>
                    <td>{{$item->quantity*$item->price}}</td>
                    <td><img src="{{url('admin/product/',$image)}}" alt="" width="50" srcset=""></td>
                    <td><a href="{{url('frontend/remove',$item->id)}}"><i class="fa fa-times"></i></a></td>
                </tr>
                
                
                
                @endforeach
            </tbody>

        </table>
        <h4 >Total Bill : Rs <span id="grand-total">{{\Cart::getTotal()}}</span></h4>
        <hr>
        <h2 class="text-center my-3 Checkout"> 📦 Checkout</h2>
        <form id="Checkoutform" action="{{url('frontend/checkout')}}" method="post">
            @csrf
            <div class="row">
                <div class="col-sm-6">
                    <input type="text" class="form-control mb-2" id="name" name="name" placeholder="enter your name">
                </div>
                <div class="col-sm-6">

                    <input type="email" class="form-control mb-2" id="email" name="email" placeholder="Enter your email">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <input type="phone" class="form-control mb-2" id="phone" name="phone" placeholder="phone number">
                </div>
                <div class="col-sm-6">

                    <input type="text" class="form-control mb-2" id="address" name="address" placeholder="Enter your address">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <input type="number" class="form-control mb-2" id="name" name="zipcode" placeholder="Zipcode">
                </div>
                <div class="col-sm-6">

                    <input type="text" class="form-control mb-2" id="phone" name="city" placeholder="City">
                </div>
            </div>
            <button type="submit" class="btn btn-success" > place Order</button>
        </form>
    </div>
    </section>
  @endsection
    

