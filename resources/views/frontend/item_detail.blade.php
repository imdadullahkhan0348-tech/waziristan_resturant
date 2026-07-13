@extends('frontend/master')
@section('content')
<style>
    .section-item{ 

        background-color: azure;
    }
</style>
<body>
    
  
    <section class="section-item py-4">
        <div class="container ">
            <form action="{{url('frontend/add_to_cart')}}" method="post">
            @csrf
            <div class="row align-items-center">
                <div class="col-md-6">
                    <input type="hidden" name="product_id" value="{{$product->id}}">
                    <img src="{{url('admin/product/',$product->image)}}" alt="" id="itemimage" class="img-fluid rounded">
                </div>
                <div class="col-md-6">
                    <h3 id="itemname"> <input type="text" class="border-0" name="name" value="{{$product->name}}"> </h3>
                    <h5 class="text-success" id="itemprice">Rs <span><input type="text" class="border-0" name="price" value="{{$product->price}}"> </span></h5>
                    <p id="itemdesc"><input type="text" class="border-0" name="description" value="{{$product->description}}"></p>
                 
                          <label for="" class="" name="qty">quantity</label>
                          <input type="number" name="qty" class="form-control col-6"  id="">
                     
                        <button  type="submit" class="btn btn-primary btn-lg mt-5 " 
                        id="addtocart" >Add to cart</button>
                </div>
            </div>
            </form>
        </div>
    </section>
    <section class="comment section-item mt-4 mb-3">
        <div class="container">
            <h4 class="text-center p-3">Customer Reviews</h4>
            <form action="{{url('useradmit')}}" method="post">
                @csrf
                <input type="hidden" class="form-control" name="product_id" value="1">
                <textarea name="comment" id="" class="form-control" placeholder="write your reviews"></textarea>
                <button class="btn btn-success offset-5 mt-2" type="submit">submit comment</button>
            </form>
        </div>
        
    </section>
       @endsection




