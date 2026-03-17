<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

Route::get('/', [LoginController::class, 'showloginForm'])->name('login.form');
Route::post('login/store', [LoginController::class, 'login'])->name('login.store');
Route::post('logout', [LoginController::class, 'logout'])->name('logout.index');

// Auth::routes(['verify' => true]);





/*
|--------------------------------------------------------------------------
| Protected Routes (ONLY VERIFIED USERS)
|--------------------------------------------------------------------------
*/
Route::middleware('checkLogin')->group(function () {

    Route::get('users/index', [UserController::class, 'index'])->name('users.index');
     Route::get('/verify-user/{email}', [UserController::class, 'verifyUser'])
          ->name('verify.user');


          Route::get('/products', [ProductController::class, 'index'])->name('products.index');
         Route::post('/products', [ProductController::class, 'store'])->name('products.store');

Route::get('/private-image/{path}', [UserController::class, 'showImage'])
    ->where('path', '.*')
    ->name('private.image');
// Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {

//     $user = \App\Models\User::findOrFail($id);

//     // check hash
//     if (! hash_equals(
//         sha1($user->getEmailForVerification()),
//         $hash
//     )) {
//         abort(403, 'Invalid verification link');
//     }

//     // already verified?
//     if (! $user->hasVerifiedEmail()) {
//         $user->markEmailAsVerified(); // ✅ saves email_verified_at
//     }

//     return view('auth.email-verified-success');

// })->middleware(['checkLogin'])->name('verification.verify');


    Route::post('users/store', [UserController::class, 'store'])->name('users.store');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('users/userlog', [UserController::class, 'userlog'])->name('users.userlog');

    Route::delete('/user-image/{id}', [UserController::class, 'deleteImage']);
    Route::post('/user/images/sort', [UserController::class, 'sortImages'])
    ->name('user.images.sort');



    // Password reset via OTP
    Route::get('/forgot-password', fn () => view('emails.forget_password'))
        ->name('password.request');

    Route::post('/send-otp', [UserController::class, 'sendOtp'])
        ->name('password.send.otp');

    Route::get('/verify-otp/{email}', fn ($email) =>
        view('emails.verify_password', compact('email'))
    )->name('password.verify.form');

    Route::post('/verify-otp', [UserController::class, 'verifyOtp'])
        ->name('password.verify.otp');

    Route::get('/reset-password/{email}', fn ($email) =>
        view('emails.reset_password', compact('email'))
    )->name('password.reset.form');

    Route::post('/reset-password', [UserController::class, 'resetPassword'])
        ->name('password.reset');
});
