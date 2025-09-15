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
    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->validated());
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

    public function update(Request $request){
        
        Auth::user()->fill($request->only(['slug', 'name']));
        return response()->json(Auth::user());
    }

    public function login(LoginUserRequest $request)
    {
        $validated = $request->validated();
        $user = User::where('slug', $validated['slug'])->first();
        if ($user && Hash::check($validated['password'], $user->password)) {
            return $this->auth($user);
        } else {
            return response()->json([
                'message' => 'password or slug is not valid'
            ], 403);
        }
    }

    public function logout()
    {
        Auth::user()->tokens()->delete();
        return response()->json(status:204);
    }

    private function auth(User $user)
    {
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 200);
    }
}
