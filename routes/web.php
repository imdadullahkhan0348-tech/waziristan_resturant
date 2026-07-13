<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\frontendcontroller;
use \App\Http\Controllers\heroController;
use \App\Http\Controllers\AboutController;
use \App\Http\Controllers\productController;
use \App\Http\Controllers\loginController;
use \App\Http\Controllers\userController;
use \App\Http\Controllers\adminController;
use \App\Http\Controllers\orderController;
use \App\Http\Controllers\commentController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::group(['prefix'=>'frontend'], function(){
    Route::get('index', [frontendcontroller::class,'index']);
    Route::get('about',[frontendcontroller::class,'about']);
    Route::get('item_detail/{id}',[frontendController::class,'detail']);
    Route::get('menu',[frontendController::class,'menu']);
    Route::get('about',[frontendController::class,'about']);
    Route::post('add_to_cart',[frontendController::class,'addtocart']);
    Route::get('cart',[frontendController::class,'cart']);
    Route::get('remove/{id}',[frontendController::class,'remove']);
    Route::post('checkout',[frontendController::class,'checkout']);
    
    
    });
    Route::get('login',[loginController::class,'login']);
    Route::post('insert',[loginController::class,'insert']);
    Route::get('logout',[loginController::class,'logout']);
    Route::get('reguser',[loginController::class,'user']);
    Route::post('useradmit',[loginController::class,'admituser']);
    // Route::get('coment_user',[loginController::class,'comentuser']);
    // Route::post('insertuser',[loginController::class,'insertcomnt']);

    Route::group(['middleware'=>'foodlogin'],function(){


     Route::group(['prefix'=>'admin'],function(){
        Route::group(['prefix'=>'inc'], function(){
            Route::get('dashboard',[adminController::class,'dashboard']);

        });
        Route::group(['prefix'=>'hero'], function(){
            Route::get('create',[heroController::class,'create']);
            Route::post('insert',[heroController::class,'insert']);
            Route::get('index',[heroController::class,'index']);
            Route::get('edit/{id}',[heroController::class,'edit']);
            Route::post('update/{id}',[heroController::class,'update']);
            Route::get('delete/{id}',[heroController::class,'delete']);
        });
        Route::group(['prefix'=>'users'],function(){
            Route::get('index',[userController::class,'index']);
            Route::get('edit/{id}',[userController::class,'edit']);
            Route::post('update/{id}',[userController::class,'update']);
            Route::get('delete/{id}',[userController::class,'delete']);
        });
        Route::group(['prefix'=>'about'], function(){
            Route::get('create',[AboutController::class,'create']);
            Route::post('insert',[AboutController::class,'insert']);
            Route::get('index',[AboutController::class,'index']);
            Route::get('edit/{id}',[AboutController::class,'edit']);
            Route::post('update/{id}',[AboutController::class,'update']);
            Route::get('delete/{id}',[AboutController::class,'delete']);

        });
        Route::group(['prefix'=>'product'], function(){
            Route::get('create',[productController::class,'create']);
            Route::post('insert',[productController::class,'insert']);
            Route::get('index',[productController::class,'index']);
            Route::get('edit/{id}',[productController::class,'edit']);
            Route::post('update/{id}',[productController::class,'update']);
            Route::get('delete/{id}',[productController::class,'delete']);
            Route::get('status/{id}',[productController::class,'status']);
        });
        Route::group(['prefix'=>'contact'], function(){
            Route::get('create',[contactController::class,'create']);
        });
        Route::group(['prefix'=>'comment'], function(){
            Route::post('store',[commentController::class,'store']);
        });
        Route::group(['prefix'=>'order'], function(){
            Route::get('index',[orderController::class,'list']);
            Route::get('status/{id}/{status}',[orderController::class,'collect']);
        });
     });
});



Route::get('send-mail', function () {

   

    $details = [

        'title' => 'Mail from ItSolutionStuff.com',

        'body' => 'This is for testing email using smtp'

    ];

   

    \Mail::to('your_receiver_email@gmail.com')->send(new \App\Mail\MyTestMail($details));

   

    dd("Email is Sent.");

});
