<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/create-new-post',[PostController::class,'createnewpost']);
Route::get('/posts',[PostController::class,'getdata']);
Route::get('/show-post-to-edit/{id}',[PostController::class,'getdataedit']);
Route::put('/edit-post/{id}',[PostController::class,'editpost']);
Route::delete('/delete-post/{id}',[PostController::class,'deletepost']);