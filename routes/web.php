<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root → login
Route::get('/', fn () => redirect('/login'));

/* ================= AUTH ================= */

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.post');

Route::post('/logout', function () {
    session()->flush();
    return redirect('/login');
})->name('logout');


/* ================= PROTECTED ================= */
Route::middleware(['auth.session'])->group(function () {

    /* DASHBOARD – ALL USERS */
    Route::get('/dashboard', fn () => view('welcome'))->name('dashboard');


    /* ================= PROPERTIES ================= */
    /* SUPERADMIN (1) + ADMIN (2) */
    Route::middleware(['userlevel:1,2'])->group(function () {

        Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
        Route::get('/property/create', [PropertyController::class, 'create'])->name('properties.create');
        Route::get('/property/createcommerical', [PropertyController::class, 'createcommerical'])->name('properties.createcommerical');
        Route::get('/property/{id}', [PropertyController::class, 'show'])->name('properties.show');
        Route::get('/property/{id}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
        Route::put('/property/{id}', [PropertyController::class, 'update'])->name('properties.update');
        Route::delete('/property/{id}', [PropertyController::class, 'destroy'])->name('properties.destroy');

        Route::patch('/property/{id}/status', [PropertyController::class, 'updateStatus'])
            ->name('properties.status');
        
    });


    /* ================= NEW LAUNCH ================= */
    /* SUPERADMIN ONLY (1) */
   /* ================= NEW LAUNCH ================= */
/* SUPERADMIN ONLY (1) */
Route::middleware(['userlevel:1'])->prefix('property')->group(function () {

    // Create page
    Route::get('/new-launch', [PropertyController::class, 'createNewLaunch'])
        ->name('newlaunch.create');

    // Store
    Route::post('/new-launch', [PropertyController::class, 'storeNewLaunch'])
        ->name('newlaunch.store');

    // Listing page
    Route::get('/new-launch-list', [PropertyController::class, 'listNewLaunch'])
        ->name('newlaunch.list');
});


});
