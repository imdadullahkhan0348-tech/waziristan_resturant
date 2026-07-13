<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
class heroController extends Controller
{
    public function create(){
        // dd('index');
        return view('admin/hero/create');
    }
    public function insert(Request $req){
        // dd($req->all());
        $image="";
        if($req->hasfile('image')){
             $file=  $req->file('image');
             $image=$file->getclientOriginalName();
            //  dd($image);
             $file->move('admin/hero/',$image);  
        }
        $hero=[
            'title'=>$req->title,
            'subtitle'=>$req->subtitle,
            'description'=>$req->description,
            'image'=>$image,
        ];
        // dd($hero);
        DB::table('hero')->insert($hero);
        // dd('success');
        return redirect('admin/hero/index')->with('insert','The data is inserted successfully');


    }
    public function index(){
        $heros= DB::table('hero')->get();
        return view('admin/hero/index',compact('heros'));
    }
    public function edit($id){
        $hero=DB::table('hero')->where('id',$id)->first();
        return view('admin/hero/edit',compact('hero'));
    }
    public function update(Request $req, $id){
        $image="";
        $path="admin/hero/";
        $hero=DB::table('hero')->where('id',$id)->first();
        if($req->has('image')){
            $file=$req->file('image');
            $image=$file->getClientOriginalName();
            if($hero->image && file_exists($path. $hero->image)){
                unlink($path . $hero->image);
            }
            $file->move($path, $image);
        }else{
            $image=$req->old_image;
        }
        $data=[
             'title'=>$req->title,
            'subtitle'=>$req->subtitle,
            'description'=>$req->description,
            'image'=>$image,
        ];
        DB::table('hero')->where('id',$id)->update($data);
        return redirect('admin/hero/index')->with('update','the data is updated');
    }
    public function delete($id){
        $image=DB::table('hero')->where('id',$id)->pluck('image')->first();
        if(isset($image) && $image !=""){
            $image_path=public_path('admin/hero/'.$image);
            if(file_exists($image_path)){
                unlink($image_path);
            }
        }
        DB::table('hero')->where('id',$id)->delete();
        return back()->with('delete','the item is deleted successfully');
    }
}
