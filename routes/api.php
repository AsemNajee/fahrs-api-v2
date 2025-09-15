<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\SpaceController;
use App\Http\Controllers\UserController;
use App\Models\Media;
use App\Models\Post;
use App\Models\Space;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('me', function () {
    return response()->json(Auth::user());
});

Route::middleware('auth:sanctum')->patch('me', [UserController::class, 'update']);

Route::controller(UserController::class)->group(function () {
    Route::post('/register', 'store')->name('register');
    Route::post('/login', 'login')->name('login');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
    Route::get('/user/{user}', 'show');
});

Route::middleware('auth:sanctum')->controller(SpaceController::class)->group(function () {
    Route::get('/spaces', 'index');
    Route::post('/spaces', 'store')->can('create', Space::class);
    Route::put('/spaces/{space}', 'update')->can('update', 'space');
    Route::get('/spaces/{space}', 'show');
    Route::delete('/spaces/{space}', 'destroy')->can('delete',  'space');
});

Route::middleware('auth:sanctum')->controller(PostController::class)->group(function () {
    Route::get('spaces/{space}/posts', 'index');
    Route::post('/posts', 'store');
    Route::put('/posts/{post}', 'update')->can('update', 'post');
    Route::delete('/posts/{post}', 'destroy')->can('delete', 'post');
});

Route::any('/test', function (Request $request) {
    $files = [];
    $uploadedFile = $request->allFiles()['photo'];
    foreach ($uploadedFile as $file => $value){
        $files[$file] = [
            'filename' => $value->getFilename(),
            'getSize' => $value->getSize(),
            'getClientOriginalName' => $value->getClientOriginalName(),
        ];
    }
    return response()->json([
        'requst' => $request->all(),
        'files' => $files,
        '$_FILES' => $_FILES,
    ]);
});

Route::get('/dashboard/user/{user}', function (User $user) {
    return response()->json([
        'user' => $user,
        'permisstions' => $user->permissions()->get(),
        'roles' => $user->roles()->get(),
        'spaces' => $user->spaces(),
    ]);
});


// First Sprint
/**
 * User Level
 * /register                        [(1)api|(1)front]     new account
 * /login                           [(1)api|(1)front]     login 
 * /logout                          [(1)api|(1)front]     logout 
 * /user/:slug || /u/:slug          [(1)api|(1)front]     show profile
 * /user/:slug update               [(1)api|(1)front]     edit profile of user
 * /spaces                          [(1)api|(1)front]     show all spaces
 * /spaces/create                   [(1)api|(1)front]     create new space
 * /spaces/:slug                    [(1)api|(0)front]     edit space information
 * /spaces/:slug/posts              [(1)api|(0)front]     publish new post
 * /spaces/:postId delete           [(1)api|(1)front]     delete post
 * /spaces/:slug || /s/slug         [(1)api|(1)front]     show posts of the space
 *      
 * Admin Level
 * /dashboard                       [api|front]
 * /dashboard/users                 [api|front]
 * /dashboard/spaces                [api|front]
 * /dashboard/user/slug/setRole     [api|front]
 * 
 */