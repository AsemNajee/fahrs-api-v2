<?php

namespace App\Http\Controllers;

use App\Models\Space;
use App\Http\Requests\StoreSpaceRequest;
use App\Http\Requests\UpdateSpaceRequest;
use Auth;
use Exception;
use Illuminate\Http\Request;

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
    public function store(Request $request)
    {
        // temp validation because the validation of form request is redirect to main route
        $validated = static::validateRequest($request, new StoreSpaceRequest());
        if ($validated !== true) {
            return response()->json($validated, 422);
        }
        $space = Space::make($request->all());
        $space->creatorId = Auth::id();
        if ($space->save()) {
            return response()->json($space);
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Space $space)
    {
        //
    }
}
