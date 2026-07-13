@extends('admin/inc/master')
@section('content')
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>id</th>
            <th>name</th>
            <th>email</th>
            <th>password</th>
            <th>role</th>
            <th>created at</th>
            <th>action</th>
        </tr>

    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{$user->id}}</td>
            <td>{{$user->name}}</td>
            <td>{{$user->email}}</td>
            <td>{{$user->password}}</td>
            <td>{{$user->role}}</td>
            <td>{{$user->created_at}}</td>
            <td>
                <a href="{{url('admin/users/edit',$user->id)}}"><i class="fa fa-edit"></i></a>
                <a href="{{url('admin/users/delete',$user->id)}}"><i class="fa fa-trash text-danger"></i></a>
        </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection