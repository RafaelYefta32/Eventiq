<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    $user = session('jwt_user');

    if ($user && $user['role'] !== 'Member') {
        return redirect()->back(); // atau halaman lain
    }

    return view('home');
})->name('home');

Route::middleware('auth')->group(function(){
    Route::middleware(['role:Member'])->group(function(){

        // Route::get('/', function () {
        //     return view('home');
        // })->name('home');

    });
    
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Auth Routes
Route::middleware('guest')->group(function(){

    Route::get('/login', [AuthController::class, 'create'])
        ->middleware('guest')
        ->name('login');
    
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    
    Route::post('register', [AuthController::class, 'register'])->name('register');
});




