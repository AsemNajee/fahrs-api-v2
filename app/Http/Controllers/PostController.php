<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Space;
use App\Models\User;
use Arr;
use Auth;
use Illuminate\Http\Request;
use Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Post::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();
        $space = Space::find($request->spaceId);
        if(!Auth::user()->can('can-manage-posts', $space)){
            return response()->json(status: 401);
        }
        $post = Post::make($validated);
        $post->posterId = Auth::id();
        if ($post->save()) {
            if($request->hasFile('photo')){
                $allPhotos = $request->allFiles()['photo'];
                $allMediaCreated = Media::add($allPhotos, (int)$post->id);
                $post->setRelation('media', $allMediaCreated);
            }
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
        $validated = $request->validated();
        $post->fill(Arr::only($validated, ['title', 'content']));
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
