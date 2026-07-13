@include('admin/inc/link')
<style>
    .contlogin{
        background-color:yellow;
        width: 50%;
        border:3px solid black;
        border-radius:12px;
        padding: 6px;
    }

</style>

<div class="container contlogin mt-4">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header text-center"><h5>Please Register yourself</h5></div>
                <div class="card-body">
                    <form class="" action="{{url('useradmit')}}" method="post" 
                           enctype="multipart/form-data">
                           @csrf
                              <div class="row">
        
                                  <div class="col-sm-12">
                                      <label for="name" class="mr-sm-2">Username :</label>
                                      <input type="text" class="form-control mb-2 mr-sm-2" 
                                       id="name" name="name">
                                     </div>
                                     <div class="col-sm-12">
                                         
                                         <label for="email" class="mr-sm-2">email:</label>
                                         <input type="email" class="form-control mb-2 mr-sm-2" 
                                          id="email" name="email">
                                  </div>
                              </div>
                              <div class="row">
                                  <div class="col-sm-12">
                                      <label for="" class="mr-sm-2">password:</label>
                                      <input type="password" name="password" class="form-control mb-2 mr-sm-2"
                                       id="password">
                      
                                  </div>
                                  <div class="col-sm-12">
                                      <label for="" class="mr-sm-2">role:</label>
                                      <input type="text" name="role" class="form-control mb-2 mr-sm-2"
                                       id="role">
                      
                                  </div>
                                 
                              </div>
                               <div class="row">
                                  <div class="col-sm-6 offset-4 mt-3">
                                    
                                      <button type="submit" class="col-sm-6 btn btn-primary mb-2">Sign up</button>
                                    
                                  </div>
                               </div>
                           </form>
                           @if(Session::has('failed'))
                           <div class="alert alert-success">{{Session()->get('failed')}}</div>
                          @endif

                </div>
            </div>
    </div>
</div>
 </div>



