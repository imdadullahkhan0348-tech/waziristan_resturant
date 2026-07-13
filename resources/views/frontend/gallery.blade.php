<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
            <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/custom.min.css">
    <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</head>
<body>

     <section class="header">
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">
            <div class="container">
                <!-- logo Restaurant name -->
                 <a href="" class="navbar-brand">🍽️ WAZIRISTAN FOOD</a>
                 <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                  data-bs-target="#mainNavbar" >
                  <span class="navbar-toggler-icon"></span>
                
                </button>
                <div class="collapse navbar-collapse " id="mainNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 offset-1">
                        <li class="nav-item">
                            <a href="" class="nav-link active">Home</a>
                        </li>
                        <li class="nav-item">
                            <a href="" class="nav-link">About</a>
                        </li>
                        <li class="nav-item">
                            <a href="" class="nav-link">About</a>
                        </li>
                        <li class="nav-item">
                            <a href="" class="nav-link">About</a>
                        </li>
                        <li class="nav-item offset-10">
                            <a href="" class="btn btn-warning ms-lg-3">Order Now</a>
                        </li>

                    </ul>

                </div>
               
            </div>

        </nav>
        <div class="container welcome">
        </div>

    </section>
    <section class="gallery-hero">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1 class="text-center">Gallery</h1>
                    <p class="text-center">This is our gallery section of our
                         Restaurant which contain alot of 
                        image of our favourite dishes
                    </p>

                </div>
            </div>
        </div>
    </section>
    <section class="py-4">
        <div class="container text-center">
            <button class="btn btn-outline-dark mx-1 filter-btn" data-filter="all">All</button>
            <button class="btn btn-outline-dark mx-1 filter-btn" data-filter="food">Food</button>
            <button class="btn btn-outline-dark mx-1 filter-btn" data-filter="bbq" >BBQ</button>
            <button class="btn btn-outline-dark mx-1 filter-btn" data-filter="drinks">Drinks</button>
        </div>
    </section>
    <section class="gallery-section pb-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4 gallery-item mb-5 food ">
                    <img src="assets/image/img-1.jpg" class="img-fluid gallery-img"  alt="">
                </div>
                <div class="col-md-4 gallery-item mb-5 bbq ">
                    <img src="assets/image/img-2.jpg" class="img-fluid gallery-img" alt="">
                </div>
                <div class="col-md-4 gallery-item mb-5 drinks">
                    <img src="assets/image/img-3.jpg" class="img-fluid gallery-img" alt="">
                </div>
                <div class="col-md-4 gallery-item mb-5 food">
                    <img src="assets/image/img-1.jpg" class="img-fluid gallery-img" alt="">
                </div>
                <div class="col-md-4 gallery-item mb-5 bbq ">
                    <img src="assets/image/img-2.jpg" class="img-fluid gallery-img" alt="">
                </div>
                <div class="col-md-4 gallery-item mb-5 drinks ">
                    <img src="assets/image/img-3.jpg" class="img-fluid gallery-img" alt="">
                </div>
            </div>
        </div>
    </section>
    <div class="img-popup">
        <span class="close-btn">&times;</span>
        <img src="" id="popupImg">
    </div>
 <footer class="footer-section">
      <div class="container">
        <div class="row">

            <!-- About -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h5 class="footer-title">WAZIRISTANFood</h5>
                <p class="footer-text">
                    Fresh ingredients, lazeez taste aur best service.
                    Hamara maqsad aap ko quality food provide karna hai.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="footer-title">Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Menu</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="footer-title">Contact</h5>
                <p>📞 +92 300 1234567</p>
                <p>📧 info@foodhouse.com</p>
                <p>📍 Peshawar, Pakistan</p>
            </div>

            <!-- Social -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="footer-title">Follow Us</h5>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

        </div>

        <hr>

        <!-- Copyright -->
        <div class="text-center copyright-text">
            © <span id="year"></span> FoodHouse. All Rights Reserved.
        </div>
    </div>

    <!-- Back to top button -->
    <button id="backToTop">↑</button>
 </footer>
    
</body>
</html>
<script src="assets/js/custom.min.js"></script>
<script src="assets/js/custom2.min.js"></script>


