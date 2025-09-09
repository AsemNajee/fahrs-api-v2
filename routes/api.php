<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\SpaceController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/hello', function () {
    return response()->json(['key', 'value']);
});

Route::get('/dashboard/user/{user}', function (User $user) {
    return response()->json([
        'user' => $user,
        'permisstions' => $user->permissions()->get(),
        'roles' => $user->roles()->get(),
        'spaces'=> $user->spaces(),
    ]);
});

Route::get('me', function () {
    return response()->json(Auth::user());
})->middleware('auth:sanctum');

Route::controller(UserController::class)->group(function(){
    Route::post('/register', 'store')->name('register');
    Route::post('/login', 'login')->name('login');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
    Route::get('/user/{user}', 'show');
});

Route::controller(SpaceController::class)->group(function () {
    Route::get('/spaces', 'index');
    Route::post('/spaces', 'store');
    Route::get('/spaces/{space}', 'show');
})->middleware('auth:sanctum');

Route::controller(PostController::class)->group(function () {
    Route::get('space/{space}/posts', 'index');
    Route::post('/posts', 'store');
})->middleware('auth:sanctum');
// First Sprint
/**
 * User Level
 * /register                        [api|front]     new account
 * /login                           [api|front]     login 
 * /logout                          [api|front]     logout 
 * /user/slug || /u/slug            [api|front]     show profile
 * /user/edit                       [api|front]     edit profile of user
 * /spaces                          [api|front]     show all spaces
 * /space/create                    [api|front]     create new space
 * /space/edit                      [api|front]     edit space information
 * /space/slug/post                 [api|front]     publish new post
 * /space/slug/pid/delete           [api|front]     delete post
 * /space/slug || /s/slug           [api|front]     show posts of the space
 *      
 * Admin Level
 * /dashboard                       [api|front]
 * /dashboard/users                 [api|front]
 * /dashboard/spaces                [api|front]
 * /dashboard/user/slug/setRole     [api|front]
 * 
 */