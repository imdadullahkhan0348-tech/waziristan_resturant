@extends('frontend/master')
@section('content')
<style>


        .menu-hero{
            margin-top: 70px;
            padding: 80px 0;
            background-color: #b1c6db;
        }
        .card img{
            height: 200px;
            object-fit: cover; 
        }
    
    </style>
</head>


    <section class="menu-hero">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 text-center">
                   <h1> Our Menu</h1>
                   <p>fresh and delicious food </p>
                </div>
            </div>

        </div>
    </section>
     <section class="menu-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 text-center mb-4">
                    <h1>POPULAR Dishes</h1>
                    <p>The favourite dishes of our Customer</p>
                </div>
            </div>
            <div class="row">
                @foreach($products as $product)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card card-menu h-100">
                        <img src="{{url('admin/product/',$product->image)}}" alt="Birayani" class="card-img-top">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{$product->name}}</h5>
                            <p class="card-desc">{{$product->description}}</p>
                            <p class="price" >Rs {{$product->price}}</p>
                            <a href="" class="btn btn-warning"><i class="fa fa-eye"></i></a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection