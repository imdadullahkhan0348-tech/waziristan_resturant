@extends('admin/inc/master')
@section('content')
   <form class="" action="{{url('admin/about/update',$edit->id)}}" method="post" 
                      enctype="multipart/form-data">
                      @csrf
                         <div class="row">

                             <div class="col-sm-6">
                                 <label for="title" class="mr-sm-2">title :</label>
                                 <input type="text" class="form-control mb-2 mr-sm-2" value="{{$edit->title}}"
                                  id="title" name="title">
                 
                             </div>
                             <div class="col-sm-6">
                                
                                 <label for="description" class="mr-sm-2">description:</label>
                                 <textarea name="description"  id="description" cols="3" class="form-control mb-2 mr-sm-2"
                                  rows="3">
                                 {{$edit->description}}
                                 </textarea>
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-sm-6">
                                 <label for="" class="mr-sm-2">image:</label>
                                 <input type="file" name="image" class="form-control mb-2 mr-sm-2" id="image">
                                 <input type="hidden" name="old_image" class="form-control mb-2 mr-sm-2" 
                                 id="image" value="{{$edit->image}}">
                 
                             </div>
                             <div class="col-sm-6">
                             </div>
                         </div>
                          <div class="row">
                             <div class="col-sm-6">
                                 <button type="submit" class="btn btn-primary mb-2">update</button>
                             </div>
                          </div>
                      </form>

@endsection