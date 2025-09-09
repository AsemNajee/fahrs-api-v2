<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Traits\JsonResponseTrait;
use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use Auth;
use Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use JsonResponseTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(User::all()->toResourceCollection());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // temp validation because the validation of form request is redirect to main route
        $validated = static::validateRequest($request, new StoreUserRequest());
        if ($validated !== true) {
            return response()->json($validated, 422);
        }

        $user = User::create($request->all());
        return $this->auth($user);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // adding condition if there some users cant show them
        return response()->json($user);
    }

    public function login(Request $request)
    {
        // temp validation because the validation of form request is redirect to main route
        $validated = static::validateRequest($request, new LoginUserRequest());
        if ($validated !== true) {
            return response()->json($validated, 422);
        }
        $user = User::where('slug', $request->slug)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            return $this->auth($user);
        } else {
            return response()->json([
                'error' => 'password or slug is not valid'
            ]);
        }
    }

    public function logout()
    {
        Auth::user()->tokens()->delete();
        return response()->json();
    }

    private function auth(User $user)
    {
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }
}
