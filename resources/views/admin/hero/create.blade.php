@extends('admin/inc/master')
@section('content')

 <div class="card">
    <div class="card-header"><span>hero/create</span></div>
         <div class="card-body">
            <div class="row">
                 <div class="col-lg-12">
                     <form class="" action="{{url('admin/hero/insert')}}" method="post" 
                      enctype="multipart/form-data">
                      @csrf
                         <div class="row">

                             <div class="col-sm-6">
                                 <label for="title" class="mr-sm-2">title :</label>
                                 <input type="text" class="form-control mb-2 mr-sm-2" placeholder="Enter title"
                                  id="title" name="title">
                 
                             </div>
                             <div class="col-sm-6">
                                 <label for="subtitle" class="mr-sm-2">subtitle:</label>
                                 <input type="text" class="form-control mb-2 mr-sm-2" 
                                 placeholder="Enter subtitle" id="subtitle" name="subtitle">
                 
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-sm-6">
                                 <label for="description" class="mr-sm-2">description:</label>
                                 <textarea name="description"  id="description" cols="3" class="form-control mb-2 mr-sm-2"
                                  rows="3">
                 
                                 </textarea>
                 
                             </div>
                             <div class="col-sm-6">
                                 <label for="" class="mr-sm-2">image:</label>
                                 <input type="file" name="image" class="form-control mb-2 mr-sm-2" id="image">
                 
                             </div>
                         </div>
                          <div class="row">
                             <div class="col-sm-6">
                                 <button type="submit" class="btn btn-primary mb-2">Submit</button>
                             </div>
                          </div>
                      </form>
                </div>
            </div>
        </div>
    </div>
@endsection