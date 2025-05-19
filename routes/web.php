<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    $user = session('jwt_user');

    if ($user && $user['role'] !== 'Member') {
        return redirect()->back(); // atau halaman lain
    }

    return view('Guest_Member.home');
})->name('home');

Route::get('/event-detail', function () {
    $user = session('jwt_user');

    if ($user && $user['role'] !== 'Member') {
        return redirect()->back(); // atau halaman lain
    }

    return view('Guest_Member.eventDetail');
})->name('event-detail');


Route::middleware('auth')->group(function(){
    Route::middleware(['role:Member'])->group(function(){

        Route::get('/transaksi', function () {
            return view('Guest_Member.transaksi');
        })->name('transaksi');

        Route::get('/transaction-detail', function () {
            return view('Guest_Member.detailTransaksi');
        })->name('transaction-detail');

        Route::get('/myEvent', function () {
            return view('Guest_Member.myEvent');
        })->name('myEvent');

        Route::get('/profile', function () {
            return view('Guest_Member.profile');
        })->name('profile');

    });

    Route::middleware(['role:Admin'])->group(function(){

        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin-dashboard');

        Route::get('/admin/user', [UserController::class, 'index'])->name('admin-user');
        
        Route::post('/admin/user', [UserController::class, 'store'])->name('admin-user-create');

        Route::get('/admin/profile', function(){
            return view('admin.profile');
        })->name('admin-profile');

    });
    
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::put('/profile/{user}', [UserController::class, 'update'])->name('profile-user-update');
});

// Auth Routes
Route::middleware('guest')->group(function(){

    Route::get('/login', [AuthController::class, 'create'])
        ->middleware('guest')
        ->name('login');
    
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    
    Route::post('register', [AuthController::class, 'register'])->name('register');
});




