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
 <div class="card">
    <div class="card-header"><span>hero/</span><span><a href="{{url('admin/hero/create')}}">Create</a></span></div>
         <div class="card-body">
            <div class="row">
                 <div class="col-lg-12">
                    <table class="table table-bordered table-dark table-striped">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>title</th>
                                <th>subtitle</th>
                                <th>description</th>
                                <th>image</th>
                                <th>action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($heros as $hero)
                            <tr>
                                <td>{{$hero->id}}</td>
                                <td>{{$hero->title}}</td>
                                <td>{{$hero->subtitle}}</td>
                                <td>{{$hero->description}}</td>
                                <td><img src="{{url('admin/hero/',$hero->image)}}" width="50" alt=""></td>
                                <td>
                                    <a href="{{url('admin/hero/edit',$hero->id)}}"><i class="fa fa-edit text-warning"></i></a>
                                    <a href="{{url('admin/hero/delete', $hero->id)}}" ><i class="fa fa-trash text-danger"></i></a>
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