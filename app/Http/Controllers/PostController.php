<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return response()->json(Post::all());
    }

    public function create()
    {
        //
    }

    public function store(StorePostRequest $request)
    {
        $post = Post::create($request->validated());

        return response()->json([
            'message' => 'Post created successfully',
            'post' => $post
        ], 201);
    }
}
