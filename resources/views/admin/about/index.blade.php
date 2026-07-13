@extends('admin/inc/master')
@section('content')
@if(Session::has('delete'))
 <div class="alert alert-danger">{{Session()->get('delete')}}</div>
@endif
@if(Session::has('insert'))
<div class="alert alert-primary ">{{Session()->get('insert')}}</div>
@endif
@if(Session::has('update'))
<div class="alert alert-info">{{Session()->get('update')}}</div>
@endif
 <div class="card">
    <div class="card-header"><span>hero/</span><span><a href="{{url('admin/about/create')}}">Create</a></span></div>
         <div class="card-body">
            <div class="row">
                 <div class="col-lg-12">
   <Table class="table table-bordered table-striped table-dark">
    <thead>
        <tr>
            <th>id</th>
            <th>title</th>
            <th>description</th>
            <th>image</th>
            <th>action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($abouts as $about)
        <tr>
            <td>{{$about->id}}</td>
            <td>{{$about->title}}</td>
            <td>{{$about->description}}</td>
            <td><img src="{{url('admin/about/',$about->image)}}" width="50" class="img-fluid" alt=""></td>
            <td>
                <a href="{{url('admin/about/edit',$about->id)}}"><i class="fa fa-edit"></i></a>
                <a href="{{url('admin/about/delete',$about->id)}}"><i class="fa fa-trash text-danger"></i></a>
            </td> 
        </tr>
        @endforeach
    </tbody>
   </Table>
                   </div>
            </div>
        </div>
    </div>
@endsection