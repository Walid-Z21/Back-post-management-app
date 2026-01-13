<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function getdata(){
        $res=Post::get();
        return response()->json([
            'data'=>$res,
        ],200);
    }

    public function createnewpost(StorePostRequest $request){
        $validated=$request->validated();

        $dataFilling=Post::create($validated);

        return response()->json([
            'message'=>'Post created Successfully',
            'data'=>$dataFilling,
        ], 201);
    }

    public function editpost(StorePostRequest $request, $id){
        $validated=$request->validated();

        $post=Post::findOrFail($id);
        
        $post->update($validated);

        return response()->json([
            'data'=>$post,
            'message'=>'Post edited successfully',
        ],200);
    }

    public function getdataedit(string $id){
        $res=Post::findOrFail($id);
        return response()->json([
            'data'=>$res,
            'message'=>'data returned by id'
        ],200);
    }

    public function deletepost(string $id){
        $res=Post::findOrFail($id);

        $res->delete();
        return response()->json([
            'message'=>'deleted successfully',
        ],204);
    }
    
}
