<?php

namespace App\Http\Controllers;

use App\Http\Requests\storePostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    public function store(storePostRequest $request)
    {


        // $post = new Post();
        // $post->title = $request->title;
        // $post->save();
        Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id
        ]);
        return redirect()->route('posts.index');
    }

    public function show(int $id)
    {
        $post = Post::find($id);
        if (!$post) abort(404);
        return view('posts.show', compact('post'));
    }
    public function edit(int $id)
    {
        $post = Post::find($id);
        if (!$post) abort(404);
        return view('posts.edit', compact('post'));
    }

    public function update($id, Request $request)
    {
        $post = Post::find($id);
        if (!$post) abort(404);
        $post->title = $request->title;
        $post->description = $request->description;
        $post->save();
        return redirect()->route('posts.index');
    }

    public function destroy($id)
    {
        $post = Post::find($id);
        if (!$post) abort(404);
        $post->delete();
        return redirect()->route('posts.index')->with('success', "Record deleted successfully");
    }
}
