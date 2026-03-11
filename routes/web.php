<?php

use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureTokenIsValid;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/routes', function () {
    return Route::currentRouteName();
})->name('routesนะ');

Route::get('/greeting', function () {
    return view('greeting', ['name' => 'Big']);
});

Route::redirect('/home', '/', 301);

Route::view('/welcome', 'welcome', ['name' => 'Big']);

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
        'user' => ['name' => 'Big'],
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('account/{account}')->name('account.')->group(function () {
    Route::get('/user/{id}', function (string $account, string $id) {
        return $account.$id;
    })->name('user')->middleware(EnsureTokenIsValid::class.':editor');

    Route::get('/group/{id}', function (string $account, string $id) {
        return $account.$id;
    })->name('group')->middleware(EnsureTokenIsValid::class.':publisher');
});

Route::get('/go', function (Request $request) {
    return redirect()->away('https://www.google.com');
});

Route::get('/updated', function () {
    return Inertia::flash('status', 'Profile updated!')->back();
});

Route::get('/user/{id}', [UserController::class, 'show']);
Route::post('/users', [UserController::class, 'store']);
Route::put('/user/{id}', [UserController::class, 'update']);

Route::inertia('/about', 'about');

require __DIR__.'/settings.php';
