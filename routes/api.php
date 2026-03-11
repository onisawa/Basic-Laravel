<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

enum Genre: string
{
    case TPS = 'TPS';
    case FPS = 'FPS';
}

Route::get('/genre/{genre}', function (Genre $genre) {
    return $genre->value;
});

Route::get('/greeting', function () {
    return response(['Greet Text' => 'Hello World'], 200)
        ->header('Content-Type', 'text/plain')->cookie('Greeted', 'Yes');
});

Route::get('/greeting/json', function () {
    return response()->json(['Greet Text' => 'Hello World']);
});

Route::get('/greeting/cookies', function (Request $request) {
    return $request->cookie('Greeted');
});

Route::get('/search/{search}', function (string $search) {
    return $search;
})->where('search', '.*');

Route::get('/user/{post}/{comment}', function (string $post, string $comment) {
    return 'User '.$post.' '.$comment;
});

Route::get('/checkuser/{id}/{name}', function (string $id, string $name) {
    return 'Passed';
})->where(['id' => '[0-9]+', 'name' => '[a-z]+']);

Route::get('/userip/{id?}', function (Request $request, ?string $id = 'XXX') {
    return $request->ip().$id;
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/user/{user}', function (User $user) {
    return $user;
});
