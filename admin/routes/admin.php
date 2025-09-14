<?php
use App\Http\Controllers\Admin\Authenticate;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\MilestoneController;
use App\Http\Controllers\Admin\PaymentController;

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard',[HomeController::class , 'home'])->name('home');
    Route::post('logout',[Authenticate::class , 'logout'])->name('logout');
    
    // Route::resource('roles', RoleController::class);
    // Route::resource('users', UserController::class);
    // Route::get('projects/panding', [ProjectController::class,'panding'])->name('projects.panding');
    // Route::get('projects/running', [ProjectController::class,'running'])->name('projects.running');
    // Route::get('projects/complete', [ProjectController::class,'complete'])->name('projects.complete');
    // Route::get('project/payments/{id}', [ProjectController::class,'payments'])->name('projects.payments');
    // Route::resource('projects', ProjectController::class);
    // Route::resource('milestones', MilestoneController::class);
    // Route::resource('payment-detail', PaymentController::class);
    // Route::get('/project-img/{img_id}',[ProjectController::class,'remove_img'])->name('projects.img.remove');
});

use App\Http\Controllers\Super\SuperEventController; // ✅ IMPORTANTE: Se asegura de que Laravel encuentra el controlador correcto

// 🔹 Grupo para autenticación (NO TOCAR, ya estaba bien)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',[Authenticate::class , 'loginForm'])->name('login.form');
    Route::get('/register',[Authenticate::class , 'registerForm'])->name('register.form');
    Route::post('/login',[Authenticate::class , 'login'])->name('login');
    Route::post('/register',[Authenticate::class , 'register'])->name('register');
});

// 🔹 Grupo separado para eventos (Se asegura de que `bulkDelete` está en `super/admin`)
Route::middleware('auth:super_admin')->prefix('super/admin')->name('super.admin.')->group(function () {
    Route::delete('events/bulk-delete', [SuperEventController::class, 'bulkDelete'])->name('events.bulkDelete'); // ✅ Ahora está en el lugar correcto
});
