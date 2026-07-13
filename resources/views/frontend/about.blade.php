@extends('frontend/master')
@section('content')
            <style>
            .about-hero{
                margin-top: 70px;
                padding: 80px 0;
                background-color: #f8f9f8;
            }
          
        </style>

    </section class="about-hero py-5 ">
    <section class="mb-4">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 py-2 text-center">
                    <h1 class="about-h1"><b>About Us</b></h1>
                    <p style="line-height: 1.7;">Our story $ passion for us</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="text-center">Our Story</h2>
                    <p style="line-height: 1.7;">We  started our Restaurant with one mission. To serve fresh, delicious and hyginec
                        food. our chefs use high-quality ingredients and traditional recipes. </p>
                        <p style="line-height: 1.7;">
                            Customer satisfication and food quality are our periorties
                        </p>

                </div>
                <div class="col-sm-6">
                    <img src="assets/image/liver.jpg" class="img-fluid rounded" alt="">
                </div>
            </div>
        </div>
    </section>
    <section class="about-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-6 mb-4 mb-lg-0 about-image">
                    <img src="assets/image/liver.jpg" alt="about-image" class="img-fluid rounded">
                </div>
                <div class="col-sm-6 about-text">
                    <h2 class="about-title">About our Restaurant</h2>
                    <p class="about-desc">
                        Hum fresh ingredients aur hygienic environment mein
                    lazeez khana tayar karte hain. Hamara maqsad
                    har customer ko best taste aur quality dena hai.
                    </p>
                    <ul class="about-list">
                        <li>✔️ Fresh & Quality Food</li>
                        <li>✔️ Experienced Chefs</li>
                       <li>✔️ Clean & Hygienic Kitchen</li>
                    </ul>
                    <a href="" class="btn btn-dark mt-3">Learn more </a>

                </div>
            </div>
        </div>
    </section>
   @endsection