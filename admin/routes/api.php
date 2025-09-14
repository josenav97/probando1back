<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\RegisterController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\AdminController;
use App\Http\Controllers\API\ProjectImgController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\MilestoneController;
use App\Http\Controllers\API\MessageController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::controller(RegisterController::class)->group(function(){
    Route::post('register', 'register');
    Route::post('verify-otp', 'verifyotp');
    Route::post('verify-request', 'verifyrequest');
    Route::post('login', 'login');
});

Route::middleware(['auth:sanctum'])->group( function () {
    Route::post('send-message',[MessageController::class, 'send_message']);
    Route::get('load-message/{sender_id}/{receiver_id}',[MessageController::class, 'load_message']);
    Route::post('/user-details',[UserController::class,'userdetail']);
    Route::get('/user-list',[UserController::class,'user_list']);
    Route::resource('/project-img',ProjectImgController::class);
    Route::resource('project', ProjectController::class);
    Route::resource('milestone', MilestoneController::class);
    Route::resource('payment-detail', PaymentController::class);
    Route::get('payment-list/{id}', [PaymentController::class, 'paymentList']);
    Route::post('payment-history',[PaymentController::class,'history']);
    Route::post('project-history',[ProjectController::class,'history']);
    Route::get('logout', [RegisterController::class,'logout']);
    Route::post('update', [UserController::class,'update']);
});

// Route::post('/send-message',[MessageController::class,'send']);
// Route::post('/receive-message',[MessageController::class,'receive']);



