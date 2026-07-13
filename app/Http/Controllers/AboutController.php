<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use session;
class AboutController extends Controller
{
    public  function create(){
            // dd('index');
        return view('admin/about/create');
    }
    public function insert(Request $req){
        $image="";
        if($req->has('image')){
            $file=$req->file('image');
            $image=$file->getClientOriginalName();
            $file->move('admin/about/',$image);
        }
        DB::table('abouts')->insert(
            [
                'title'=>$req->title,
                'description'=>$req->description,
                'image'=>$image,
            ]
        );
        return redirect('admin/about/index')->with('insert','The data is inserted successfully');
    }
    public function index(){
        $abouts=DB::table('abouts')->get();
        return view('admin/about/index',compact('abouts'));
    }
    public function edit($id){
        $edit=DB::table('abouts')->where('id',$id)->first();
        return view('admin/about/edit',compact('edit'));
    }
    public function update(Request $req, $id){
        $image="";
        $path="admin/about/";
        $about=DB::table('abouts')->where('id',$id)->first();

        if($req->hasfile('image')){
            $file=$req->file('image');
            $image=$file->getClientOriginalName();
            if($about->image  && file_exists($path .$about->image)){
                unlink($path . $about->image);
            }
            $file->move($path,$image);
        }else{
            $image=$req->old_image;
        }
        $data=[
            'title'=>$req->title,
            'description'=>$req->description,
            'image'=>$image,
        ];
        DB::table('abouts')->where('id',$id)->update($data);
        return redirect('admin/about/index')->with('update','The data is updated');
        
        }
        public function delete($id){
            $image="";
            $image=DB::table('abouts')->where('id',$id)->pluck('image')->first();
            if(isset($image) && $image !=""){
                $image_path=public_path('admin/about/'.$image);
                if(file_exists($image_path)){
                    unlink($image_path);
                }
                DB::table('abouts')->where('id',$id)->delete();
                return back()->with('delete','The data is deleted');
            }
        }
}
