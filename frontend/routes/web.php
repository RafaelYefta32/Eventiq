<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;


Route::get('/', [EventController::class, 'index'])->name('home');

Route::get('/event-detail/{id}', [EventController::class, 'indexDetail'])->name('event-detail');

Route::get('/events/{search}', [EventController::class, 'indexEvent'])->name('events');

Route::middleware('auth')->group(function(){
    Route::middleware(['role:Member'])->group(function(){

        Route::get('/transaksi/{search}', [TransactionController::class, 'index'])->name('transaksi');

        Route::get('/transaction-detail/{id}', [TransactionController::class, 'indexDetail'])->name('transaction-detail');

        Route::delete('/transaction-detail/{id}', [TransactionController::class, 'destroy'])->name('transaction-cancel');

        Route::post('/transaction/payment/{id}', [TransactionController::class, 'payment'])->name('transaction-payment');

        Route::get('/myEvent', [EventController::class, 'indexMember'])->name('myEvent');

        Route::get('/profile', function () {
            return view('Guest_Member.profile');
        })->name('profile');

        Route::get('/event/regist/{id}', [EventRegistController::class, 'create'])->name('event-regist');

        Route::post('/event/regist/{id}', [EventRegistController::class, 'store'])->name('event-regist-store');

        Route::put('/event/regist/{id}', [EventRegistController::class, 'update'])->name('event-regist-update');

    });

    Route::middleware(['role:Admin'])->group(function(){

        Route::get('/admin/dashboard', [DashboardController::class, 'indexAdmin'])->name('admin-dashboard');

        Route::get('/admin/user/{search}', [UserController::class, 'index'])->name('admin-user');
        
        Route::post('/admin/user', [UserController::class, 'store'])->name('admin-user-create');
        Route::put('/admin/user/{user}', [UserController::class, 'update'])->name('admin-user-edit');

        Route::get('/admin/profile', function(){
            return view('admin.profile');
        })->name('admin-profile');

    });

    Route::middleware(['role:Panitia'])->group(function(){

        Route::get('/panitia/dashboard', [DashboardController::class, 'indexPanitia'])->name('panitia-dashboard');

        Route::get('/panitia/profile', function(){
            return view('panitia.profile');
        })->name('panitia-profile');

        Route::get('/panitia/event', [EventController::class, 'index'])->name('panitia-event');

        Route::get('/panitia/eventDetail/{id}', [EventController::class, 'indexDetail'])->name('panitia-event-detail');

        Route::get('/panitia/eventAdd', function(){
            return view('panitia.eventAdd');
        })->name('panitia-event-add');

        Route::post('/panitia/eventAdd', [EventController::class, 'store'])->name('panitia-event-add');

        Route::get('/panitia/eventEdit/{id}', [EventController::class, 'edit'])->name('panitia-event-edit');

        Route::put('/panitia/eventEdit/{id}', [EventController::class, 'update'])->name('panitia-event-edit');

        Route::delete('/panitia/eventDelete/{idDetail}', [EventController::class, 'destroy'])->name('panitia-event-delete');


        Route::get('/panitia/scan', [AttendanceController::class, 'index'])->name('panitia-scan');
        Route::post('/panitia/scan', [AttendanceController::class, 'index'])->name('panitia-scan');

        Route::post('/panitia/scanUpdate', [AttendanceController::class, 'store'])->name('panitia-scan-update');

        Route::post('/panitia/attendance', [AttendanceController::class, 'indexSertif'])->name('panitia-attendance');

        Route::post('/panitia/upload/{id}', [AttendanceController::class, 'update'])->name('panitia-attendance-upload');
        
    });

    Route::middleware(['role:Keuangan'])->group(function(){

        Route::get('/keuangan/dashboard', [DashboardController::class, 'indexKeuangan'])->name('keuangan-dashboard');

        Route::get('/keuangan/payment', [TransactionController::class, 'indexPayment'])->name('keuangan-payment');

        Route::put('/keuangan/payment/{id}', [TransactionController::class, 'update'])->name('keuangan-payment-update');

        Route::get('/keuangan/profile', function(){
            return view('keuangan.profile');
        })->name('keuangan-profile');

    });
    
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::put('/profile/{user}', [UserController::class, 'profileUpdate'])->name('profile-user-update');
});

// Auth Routes
Route::middleware('guest')->group(function(){

    Route::get('/login', [AuthController::class, 'create'])
        ->middleware('guest')
        ->name('login');
    
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    
    Route::post('register', [AuthController::class, 'register'])->name('register');
});




