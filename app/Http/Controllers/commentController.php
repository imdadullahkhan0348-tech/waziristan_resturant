<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class commentController extends Controller
{
    public function store(Request $req){
        $user_id=session()->get('foodlogin')->id;
        
        $coment=[
            'product_id'=>$req->product_id,
            'user_id'=>$user_id,
            'comment'=>$req->comment,
        ];
        dd($coment);
    }
}
