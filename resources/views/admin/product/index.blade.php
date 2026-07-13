@extends('admin/inc/master')
@section('content')

@if(Session::has('delete'))
<div class="alert alert-danger">{{Session()->get('delete')}}</div>
@endif
@if(Session::has('update'))
<div class="alert alert-warning">{{Session()->get('update')}}</div>
@endif
@if(Session::has('insert'))
<div class="alert alert-primary">{{Session()->get('insert')}}</div>
@endif
@if(Session::has('status'))
<div class="alert alert-warning">{{Session()->get('status')}}</div>
@endif
@if(Session::has('login'))
<div class="alert alert-warning">{{Session()->get('login')}}</div>
@endif
 <div class="card">
    <div class="card-header"><span>hero/</span><span><a href="{{url('admin/product/create')}}">Create</a></span></div>
         <div class="card-body">
            <div class="row">
                 <div class="col-lg-12">
                    <table class="table table-bordered table-dark table-striped">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>name</th>
                                <th>price</th>
                                <th>description</th>
                                <th>status</th>
                                <th>image</th>
                                <th>action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>{{$product->id}}</td>
                                <td>{{$product->name}}</td>
                                <td>{{$product->price}}</td>
                                <td>{{$product->description}}</td>
                                <td>
                                    @if($product->status == 0)
                                    <a class="btn btn-info" href="{{url('admin/product/status/'.$product->id.'?status=1')}}">active</a>
                                    @else
                                    <a href="{{url('admin/product/status/'.$product->id.'?status=0')}}" class="btn btn-danger" >deactive </a>
                                    @endif
                                </td>
                                <td><img src="{{url('admin/product/',$product->image)}}" width="50" alt=""></td>
                                <td>
                                    <a href="{{url('admin/product/edit',$product->id)}}"><i class="fa fa-edit text-warning"></i></a>
                                    <a href="{{url('admin/product/delete', $product->id)}}" ><i class="fa fa-trash text-danger"></i></a>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection