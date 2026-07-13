
@extends('admin/inc/master')
@section('content')
<form class="" action="{{url('admin/users/update',$edit->id)}}" method="post" 
                           enctype="multipart/form-data">
                           @csrf
                              <div class="row">
        
                                  <div class="col-sm-12">
                                      <label for="name" class="mr-sm-2">Username :</label>
                                      <input type="text" value="{{$edit->name}}" class="form-control mb-2 mr-sm-2" 
                                       id="name" name="name">
                                     </div>
                                     <div class="col-sm-12">
                                         
                                         <label for="email" class="mr-sm-2">email:</label>
                                         <input type="email" class="form-control mb-2 mr-sm-2" 
                                          id="email" value="{{$edit->email}}" name="email">
                                  </div>
                              </div>
                              <div class="row">
                                  <div class="col-sm-12">
                                      <label for="" class="mr-sm-2">password:</label>
                                      <input type="password" value="{{$edit->password}}" name="password" class="form-control mb-2 mr-sm-2"
                                       id="password">
                      
                                  </div>
                                  <div class="col-sm-12">
                                      <label for="" class="mr-sm-2">role:</label>
                                      <input type="text" value="{{$edit->role}}" name="role" class="form-control mb-2 mr-sm-2"
                                       id="role">
                      
                                  </div>
                                 
                              </div>
                               <div class="row">
                                  <div class="col-sm-6 offset-4 mt-3">
                                    
                                      <button type="submit" class="col-sm-6 btn btn-primary mb-2">update</button>
                                    
                                  </div>
                               </div>
                           </form>
@endsection



