@extends('admin/inc/master')
@section('content')

 <div class="card">
    <div class="card-header"><span>hero/create</span></div>
         <div class="card-body">
            <div class="row">
                 <div class="col-lg-12">
                     <form class="" action="{{url('admin/product/update',$edit->id)}}" method="post" 
                      enctype="multipart/form-data">
                      @csrf
                         <div class="row">

                             <div class="col-sm-6">
                                 <label for="title" class="mr-sm-2">name :</label>
                                 <input type="text" class="form-control mb-2 mr-sm-2" value="{{$edit->name}}"
                                  id="title" name="name">
                 
                             </div>
                             <div class="col-sm-6">
                                 <label for="subtitle" class="mr-sm-2">price:</label>
                                 <input type="number" value="{{$edit->price}}" class="form-control mb-2 mr-sm-2" 
                                  id="subtitle" name="price">
                 
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-sm-6">
                                 <label for="description" class="mr-sm-2">description:</label>
                                 <textarea name="description"  id="description" cols="3" class="form-control mb-2 mr-sm-2"
                                  rows="3">
                                    {{$edit->description}}
                                 </textarea>
                 
                             </div>
                             <div class="col-sm-6">
                                 <label for="" class="mr-sm-2">image:</label>
                                 <input type="file" name="image" class="form-control mb-2 mr-sm-2" id="image">
                                 <input type="hidden" name="old_image" value="{{$edit->image}}" class="form-control mb-2 mr-sm-2" id="image">

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label for="">status</label>
                                    <input type="number" name="status" value="{{$edit->status}}" class="form-control mb-2 mr-sm-2" 
                                    id="status">
                             </div>
                            </div>
                             <div class="col-sm-6">
                                 <button type="submit" class="btn btn-primary mb-2">update</button>
                             </div>
                      </form>
                </div>
            </div>
        </div>
    </div>
@endsection