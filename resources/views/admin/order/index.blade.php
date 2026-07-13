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
@if(Session::has('statusupd'))
<div class="alert alert-success">{{Session()->get('statusupd')}}</div>
@endif
@if(Session::has('login'))
<div class="alert alert-warning">{{Session()->get('login')}}</div>
@endif
 <div class="card">
    <div class="card-header"><span>hero/</span><span><a href="{{url('admin/order/create')}}">Create</a></span></div>
         <div class="card-body">
            <div class="row">
                 <div class="col-lg-12">
                    <table class="table table-bordered table-dark table-striped">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>name</th>
                                <th>email</th>
                                <th>description</th>
                                <th>total</th>
                            
                                <th>status</th>
                                <th>action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td>{{$order->id}}</td>
                                <td>{{$order->name}}</td>
                                <td>{{$order->email}}</td>
                                <td>{{$order->address}}</td>
                                <td>{{$order->total}}</td>
                                
                                <td>
                                    @if($order->status == 'pending')
                                    <a class="btn btn-warning" href="{{url('admin/order/status/'
                                    .$order->id.'/processing')}}">pending</a> 
                                     @elseif($order->status =='processing')
                                     <a href="{{url('admin/order/status/'.$order->id.'/completed')}}"
                                     class="btn btn-info">processing</a>
                                     @else
                                     <span class="btn btn-success"> completed</span>
                                     @endif

                                </td>                              
                                  <td>
                                    <a href="{{url('admin/order/edit',$order->id)}}"><i class="fa fa-edit text-warning"></i></a>
                                    <a href="{{url('admin/order/delete', $order->id)}}" ><i class="fa fa-trash text-danger"></i></a>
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