@extends('admin/inc/master')
@section('content')
<style>
    .dashcard{
        background-color:yellow;
        box-shadow: black 1px 1px 1px 1px;
        padding-left:25px;
        color:white;
    }
</style>

 <div class="card">
    <div class="card-header"><span>dashboard</span></div>
         <div class="card-body">
            <div class="row">
                 <div class="col-lg-12">
                    <div class="row mb-4">
                        <div class="col-sm-4">
                            <div class="card dashcard text-light bg-primary py-3"> 
                                <i class="fa fa-users fa-2x mb-2 "></i>
                                    <h5>Total Users </h5>
                                    <h3>{{$users}}</h3>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="card dashcard text-light bg-info  py-3"> 
                                <i class="fa fa-image fa-2x mb-2 "></i>
                                <h5>Total products </h5>
                                <h3>{{$products}}</h3>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="card dashcard bg-success  py-3"> 
                                <i class="fa fa-shopping-cart fa-2x mb-2 "></i>
                                    <h5>Total Orders </h5>
                                    <h3>{{$totalorders}}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                             <div class="card dashcard bg-dark text-light  py-3"> 
                                <i class="fa fa-chart-line fa-2x mb-2 "></i>
                                    <h5>Revenue </h5>
                                    <h3>{{$completed}}$</h3>
                            </div>
                        </div>
                        <div class="col-sm-6">
                             <div class="card dashcard bg-warning  py-3"> 
                                <i class="fa fa-hourglass-half fa-2x mb-2 "></i>
                                    <h5>pending status </h5>
                                    <h3>{{$pending}}</h3>
                            </div>
                        </div>
                    </div>
                     
                </div>
            </div>
        </div>
    </div>
@endsection