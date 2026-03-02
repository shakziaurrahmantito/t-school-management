<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get("/get", function(Request $req){
    return $req->all();
});

Route::post("/post", function(Request $req){

    return $req->all();

    echo "<pre>";
    print_r(getallheaders());
    echo "</pre>";

    
});

Route::put("/put", function(Request $req){
     return $req->all();

    echo "<pre>";
    print_r(getallheaders());
    echo "</pre>";
});

Route::delete("/delete", function(Request $req){
    return $req->getMethod();
});



Route::get('/data', function (Request $request) {
    return $request->all();
});

Route::post('/files', function (Request $request) {

    $name       = $request->name;
    $fileName   = null;
    if(isset($request->image)){
        $file       = $request->image;
        $fileName   = $file->getClientOriginalname();
    }

    return [
        "name" => $name,
        "file" => $fileName,
    ];
});
