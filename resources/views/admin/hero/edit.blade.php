@extends('admin/inc/master')
@section('content')

 <div class="card">
    <div class="card-header"><span>hero/create</span></div>
         <div class="card-body">
            <div class="row">
                 <div class="col-lg-12">
                     <form  action="{{url('admin/hero/update',$hero->id)}}" method="post" 
                     enctype="multipart/form-data">
                     @csrf
                         <div class="row">

                             <div class="col-sm-6">
                                 <label for="title" class="mr-sm-2">title :</label>
                                 <input type="text" class="form-control mb-2 mr-sm-2" value="{{$hero->title}}"
                                  id="title" name="title">
                 
                             </div>
                             <div class="col-sm-6">
                                 <label for="subtitle" class="mr-sm-2">subtitle:</label>
                                 <input type="text" class="form-control mb-2 mr-sm-2" value="{{$hero->subtitle}}" 
                                 placeholder="Enter subtitle" id="subtitle" name="subtitle">
                 
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-sm-6">
                                 <label for="description" class="mr-sm-2">description:</label>
                                 <textarea name="description"  id="description" cols="3" class="form-control mb-2 mr-sm-2"
                                  rows="3">
                                  {{$hero->description}}
                                 </textarea>
                 
                             </div>
                             <div class="col-sm-6">
                                 <label for="" class="mr-sm-2">image:</label>
                                 <input type="file" name="image" class="form-control mb-2 mr-sm-2" id="image">
                                 <input type="hidden" name="old_image" value="{{$hero->image}}"
                                  class="form-control mb-2 mr-sm-2" id="image">
                 
                             </div>
                         </div>
                          <div class="row">
                             <div class="col-sm-6">
                                 <button type="submit" class="btn btn-primary mb-2">update</button>
                             </div>
                          </div>
                      </form>
                </div>
            </div>
        </div>
    </div>

        <!-- Button to Open the Modal -->
<button type="button" class="btn btn-primary mt-3" data-toggle="modal" data-target="#myModal">
  previous image 
</button>

<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Modal Heading</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
       <img src="{{url('admin/hero/',$hero->image)}}" alt="">
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
    
@endsection