<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class productController extends Controller
{
    public function create(){
        return view('admin/product/create');
    }
    public function insert(Request $req){
        $image="";
        if($req->hasfile('image')){
            $file=$req->file('image');
            $image=$file->getClientOriginalName();
            $file->move("admin/product/",$image);
        }
        $data=[
            'name'=>$req->name,
            'price'=>$req->price,
            'description'=>$req->description,
            'status'=>$req->status,
            'image'=>$image,
        ];
        DB::table('products')->insert($data);
        return redirect('admin/product/index')->with('insert','the data is successfully insert');
    }
    public function index(){
        $products=DB::table('products')->orderby('id','desc')->get();
        return view('admin/product/index',compact('products'));
    }
    public function edit($id){
        $edit=DB::table('products')->where('id', $id)->first();
        return view('admin/product/edit',compact('edit'));
    }
    public function update(Request $req, $id){
        $image="";
        $path="admin/product/";
        $product=DB::table('products')->where('id',$id)->first();
        if($req->file('image')){
            $file=$req->file('image');
            $image=$file->getClientOriginalName();
           if($product->image && file_exists($path . $product->image)){
            unlink($path . $product->image);
           }
           $file->move($path, $image);
        }else{
            $image=$req->old_image;
        }
        $data=[
            'name'=>$req->name,
            'price'=>$req->price,
            'description'=>$req->description,
            'status'=>$req->status,
            'image'=>$image,
        ];
        DB::table('products')->where('id',$id)->update($data);
        return redirect('admin/product/index')->with('update','the data is updated successfully');
    }
    public function delete($id){
        $image=DB::table('products')->where('id',$id)->pluck('image')->first();
        if(isset($image) && $image !=""){
            $image_path=public_path('admin/hero/'. $image);
            if(file_exists($image_path)){
                unlink($image_path);
            }
        }
        DB::table('products')->where('id',$id)->delete();
        return back()->with('delete','the data is deleted successfully');
    }
    public function status($id){
        $status=$_GET['status'];
        $check=DB::table('products')->where('id',$id)->update(['status'=>$status]);
        return back()->with('status','The status is updated');
    }
}
