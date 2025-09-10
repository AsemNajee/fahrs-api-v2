<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Auth;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Post::all());
    }

    // public function spacePosts(){
    //     $posts = Post::with('poster')->where('')
    //     return response()->json();
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // temp validation because the validation of form request is redirect to main route
        $validated = static::validateRequest($request, new StorePostRequest());
        if ($validated !== true) {
            return response()->json($validated, 422);
        }
        // $validated = $request->validated();
        $post = Post::make($request->all());
        $post->posterId = Auth::id();
        if ($post->save()) {
            return response()->json($post);
        }
        return response()->json(status: 500);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // not supported
        // return response()->json($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $validated = static::validateRequest($request, new UpdatePostRequest());
        if ($validated !== true) {
            return response()->json($validated, 422);
        }

        $post->fill($request->only(['title', 'content']));
        if($post->save()){
            return response()->json($post);
        }
        return response()->json(status: 500);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        return $post->delete();
    }
}
