<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\storePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();

        return PostResource::collection($posts);
    }

    public function store(storePostRequest $request)
    {

        Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id
        ]);

        return response()->json(["message" => "Post Created"]);
    }

    public function show($id)
    {
        $post = Post::find($id);
        if (!$post) return response()->json(["message" => "Post not found"], 404);;
        return new PostResource($post);
    }
}
