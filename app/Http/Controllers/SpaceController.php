<?php

namespace App\Http\Controllers;

use App\Models\Space;
use App\Http\Requests\StoreSpaceRequest;
use App\Http\Requests\UpdateSpaceRequest;
use Arr;
use Auth;
use Storage;

class SpaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Space::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSpaceRequest $request)
    {
        $validated = $request->validated();
        $space = Space::make($validated);
        if($request->hasFile('photo')){
            $photo = $request->file('photo');
            $photoUrl = Storage::disk('public')->putFile($photo);
            $space->photo = $photoUrl;
        }
        $space->creatorId = Auth::id();
        if ($space->save()) {
            return response()->json($space->toResource());
        }
        return response()->json(status: 500);
    }

    /**
     * Display the specified resource.
     */
    public function show(Space $space)
    {
        $space->posts;
        return response()->json($space);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSpaceRequest $request, Space $space)
    {
        $validated = $request->validated();
        if($space->update(Arr::only($validated, ['title', 'slug']))){
            return response()->json(status: 200);
        }
        return response()->json(status: 500);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Space $space)
    {
        if($space->delete()){
            return response()->json(status: 204);
        }
        return response()->json(status: 500);
    }
}
