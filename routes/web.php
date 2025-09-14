<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BroadcastController;
use App\Http\Controllers\Api\SubscribeController;
use App\Http\Controllers\Business\AuthController as BusinessAuth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('landing');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('payment', [SubscribeController::class, 'payment'])->name('payment')->middleware('auth');
Route::get('payment', [SubscribeController::class, 'payment_page'])->name('payment.page')->middleware('auth');
Route::get('payment/success', [SubscribeController::class, 'success'])->name('payment.success');
Route::get('payment/error', [SubscribeController::class, 'error'])->name('payment.error');

Route::get('account-deletion',function(){
    return view('account-deletion');
});
