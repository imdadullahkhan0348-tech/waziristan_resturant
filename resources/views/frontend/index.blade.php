
@extends('frontend/master')
@section('content')
@if(Session::has('orderbook'))
<div class="alert alert-success">{{session()->get('orderbook')}}</div>
@endif
@if(Session::has('userregister'))
<div class="alert alert-success"><h2>{{session()->get('userregister')}}</h2></div>
@endif
    <section class="hero-section d-flex align-items-center ">
        <div class="container">
            <div class="row">
                @foreach($heros as $hero)
                <div class="col-lg-6 mt-4 mb-2">
                    <h1 class="hero-title">{{$hero->title}} <br>
                        {{$hero->subtitle}}
                    </h1>
                    <p class="hero-desc">
                        {{$hero->description}}
                    </p>
                    <a href="" class="btn btn-warning btn-lg me-3">Order Now</a>
                    <a href="" class="btn btn-outline-light btn-lg ">View menu</a>
                </div>
                <div class="col-lg-6 text-center hero-image mt-5">
                    <img src="{{url('admin/hero/',$hero->image)}}" alt="food image" class="img-fluid">
                </div>
                @endforeach

            </div>
        </div>
    </section>
    <section class="about-section py-5">
        <div class="container">
            @foreach($abouts as $about)
            <div class="row align-items-center">
                <div class="col-sm-6 mb-4 mb-lg-0 about-image">
                    <img src="{{url('admin/about/',$about->image)}}" alt="about-image" class="img-fluid rounded">
                </div>
                <div class="col-sm-6 about-text">
                    <h2 class="about-title">{{$about->title}}</h2>
                    <p class="about-desc">
                        {{$about->description}}
                    </p>
                    <ul class="about-list">
                        <li>✔️ Fresh & Quality Food</li>
                        <li>✔️ Experienced Chefs</li>
                       <li>✔️ Clean & Hygienic Kitchen</li>
                    </ul>
                    <a href="" class="btn btn-dark mt-3">Learn more </a>

                </div>
            </div>
            @endforeach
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
                            <p class="price">Rs {{$product->price}}</p>
                            <a href="{{url('frontend/item_detail',$product->id)}}" class="btn btn-warning"><i class="fa fa-eye"></i></a>
                        </div>

                    </div>
                </div>
                @endforeach
                
            </div>
        </div>
    </section>
    <section slot="Features-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 text-center">
                    <h1 class="Features-title">Why choose us</h1>
                    <p class="Features-desc">This is our Features about our Restaurant you can come here for lazy food</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 mb-4">
                    <div class="feature-box text-center">
                        <i class=" fa fa-solid fa-leaf feature-icon"></i>
                        <h5>Fresh ingredients</h5>
                        <p>we always use fresh and high-quality ingredients </p>

                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <div class="feature-box text-center">
                        <i class=" fa fa-solid fa-user feature-icon"></i>
                        <h5>Experts chiefs</h5>
                        <p>our chiefs are Experienced which take care thier guest </p>

                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <div class="feature-box text-center">
                        <i class=" fa fa-solid fa-truck-fast feature-icon"></i>
                        <h5>Fast delivery</h5>
                        <p>your order on time and fast delivery </p>

                    </div>
                </div>
                <div class="col-lg-3 mb-4">
                    <div class="feature-box text-center">
                        <i class=" fa fa-solid fa-kitchen-set feature-icon"></i>
                        <h5>Hygienic kitchen</h5>
                        <p> our fast periorty is to provide you  a good environment </p>

                    </div>
                </div>
            </div>
        </div>
    </section>
    @endsection


