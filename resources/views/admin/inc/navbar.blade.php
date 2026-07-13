    <section class="header">
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">
            <div class="container">
                <!-- logo Restaurant name -->
                 <a href="{{url('admin/product/index')}}" class="navbar-brand">🍽️ WAZIRISTAN FOOD</a>
                 <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                  data-bs-target="#mainNavbar" >
                  <span class="navbar-toggler-icon"></span>
                
                </button>
                <div class="collapse navbar-collapse " id="mainNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 offset-1">
                        <li class="nav-item">
                            <a href="{{url('frontend/index')}}" class="nav-link ">Home</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{url('frontend/about')}}" class="nav-link">About</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{url('frontend/menu')}}" class="nav-link">Menu</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{url('frontend/gallery')}}" class="nav-link">Gallery</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{url('frontend/contact')}}" class="nav-link">Contact</a>
                        </li>
                        <li class="nav-item offset-6">
                            <a href="{{url('reguser')}}" class="btn btn-warning ms-lg-3 ">Sign in</a>

                        </li>
                        <li class="nav-item ml-1">

                            <a href="{{url('frontend/menu')}}" class="btn btn-warning ms-lg-3">Order Now</a>
                        </li>

                    </ul>

                </div>
               
            </div>

        </nav>
        <div class="container welcome">
        </div>

    </section>