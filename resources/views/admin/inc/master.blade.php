<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @include('admin/inc/link')
</head>
<body>
   <div class="container-fluid">

  
     <div class="row">
            <div class="col-sm-12 bg-dark text-light py-3 sidbar-name">
                <div class="row ">
                    <div class="col-sm-3">
                        <h3 ><a href="{{url('frontend/index')}}" class="text-light">🍽️ WAZIRISTAN FOOD</a></h3>
                    </div>
                    <div class="col-sm-3">
                          <input type="search" name="" placeholder="search here" id="" class="form-control">
                    </div>
                    <div class="col-sm-2 offset-4">
                        <a href=""><img src="assets/image/img-1.jpg" width="40px"
                             class="profile-img" alt="profile"></a>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-3 ">
                        <div id="sidbar">
                             @include('admin/inc/sidbar')
                    </div>
                       
                    </div>
                    <div class="col-sm-8 custom-col mt-3">
                        <div id="content">
                            <button class="btn btn-primary btn-sm mb-3" id="toggleSidebar">  ☰  </button>
                         @yield('content')
                    </div>
                    </div>
                  
                </div>
            </div>
        </div>
</body>
</html>
@include('admin/inc/footerlink')