<?php

use App\Http\Controllers\Super\ActiveGallaryController;
use App\Http\Controllers\Super\SuperHomeController;
use App\Http\Controllers\Super\SuperRoleController;
use App\Http\Controllers\Super\SuperUserController;
use App\Http\Controllers\Super\SuperProjectController;
use App\Http\Controllers\Super\SuperMilestoneController;
use App\Http\Controllers\Super\SuperPaymentController;
use App\Http\Controllers\Super\AdminController;
use App\Http\Controllers\Super\SuperEventController;
use App\Http\Controllers\Super\SuperSubscriptionPlanController as SSPC;
use App\Http\Controllers\Super\SuperSubscriptionController as SSC;
use App\Http\Controllers\Super\SuperTransactionController as STC;
use App\Http\Controllers\Admin\Authenticate;
use App\Http\Controllers\Super\AuthController;
use App\Http\Controllers\Super\CitiesController; 
use App\Http\Controllers\Super\ReportAdminController;
use App\Http\Controllers\Super\UserReportController;
use App\Http\Controllers\Super\SuperEventAiProposalController;




Route::middleware('auth:super_admin')->prefix('super/admin')->name('super.admin.')->group(function () {
    Route::get('dashboard', [SuperHomeController::class, 'superHome'])->name('home');
    Route::post('logout', [Authenticate::class, 'superLogout'])->name('logout');
    // Route::resource('roles', SuperRoleController::class);
    Route::resource('users', SuperUserController::class);
    Route::get('users/{user}/toggle-verification', [SuperUserController::class, 'toggleVerification'])->name('users.toggleVerification');

    Route::get('user/delete/{id}', [SuperUserController::class, 'user_delete'])->name('user.delete');
    Route::resource('events', SuperEventController::class);
    Route::post('view-chat', [SuperEventController::class, 'viewchat'])->name('view.chat');
    Route::get('/search/user', [SuperUserController::class, 'search'])->name('user.search');
    Route::get('/search/event', [SuperEventController::class, 'search'])->name('event.search');
    Route::post('/search/subscription', [SSC::class, 'search'])->name('subscription.search');
    Route::post('/search/transaction', [STC::class, 'search'])->name('transaction.search');
    Route::delete('events/img/{id}', [SuperEventController::class, 'd_event_img'])->name('delete.event.img');
    Route::resource('subscirption-plans', SSPC::class);
    Route::resource('subscirption-list', SSC::class);
    Route::get('transaction-list', [STC::class, 'index'])->name('transaction.list');
    
    
 

    Route::get('active-gallary', [ActiveGallaryController::class, 'index'])->name('active-gallary');
    Route::post('active-gallery/store', [ActiveGallaryController::class, 'store'])->name('active-gallery.store');
    Route::delete('active-gallery/{id}', [ActiveGallaryController::class, 'destroy'])->name('active-gallery.destroy');
     Route::resource('cities', CitiesController::class);
    Route::post('cities/search', [CitiesController::class, 'search'])->name('cities.search');
    
    Route::get   ('reports',              [ReportAdminController::class,'index'])
        ->name('reports.index');

    Route::get   ('reports/{event}',      [ReportAdminController::class,'show'])
        ->name('reports.show');

    Route::post  ('reports/{event}/keep', [ReportAdminController::class,'keep'])
        ->name('reports.keep');

    Route::delete('reports/{event}',      [ReportAdminController::class,'delete'])
        ->name('reports.delete');
    
    Route::get('user-reports', [App\Http\Controllers\Super\UserReportController::class, 'index'])->name('user-reports.index');
    Route::get('user-reports/{user_id}', [UserReportController::class, 'show'])->name('user-reports.show');
    Route::post('user-reports/{user_id}/action', [UserReportController::class, 'action'])->name('user-reports.action');
    
    
  Route::get('event-ai', [SuperEventAiProposalController::class, 'index'])->name('event_ai_proposals.index');
Route::get('event-ai/upload', [SuperEventAiProposalController::class, 'uploadForm'])->name('event_ai_proposals.upload');
Route::post('event-ai/upload', [SuperEventAiProposalController::class, 'storePrompt'])->name('event_ai_proposals.store');
Route::get('event-ai/{id}/edit', [SuperEventAiProposalController::class, 'edit'])->name('event_ai_proposals.edit');
Route::post('event-ai/{id}/approve', [SuperEventAiProposalController::class, 'approve'])->name('event_ai_proposals.approve');
Route::post('event-ai/bulk-delete', [SuperEventAiProposalController::class, 'bulkDelete'])->name('event_ai_proposals.bulkDelete');
Route::delete('event-ai/{id}', [SuperEventAiProposalController::class, 'destroy'])->name('event_ai_proposals.destroy');








    // Route::get('projects/running', [SuperProjectController::class,'running'])->name('projects.running');
    // Route::get('projects/complete', [SuperProjectController::class,'complete'])->name('projects.complete');
    // Route::resource('projects', SuperProjectController::class);
    // Route::get('/project-img/{img_id}',[SuperProjectController::class,'remove_img'])->name('projects.img.remove');
    // Route::get('project/payments/{id}', [SuperProjectController::class,'payments'])->name('projects.payments');
    // Route::resource('sub-admins', AdminController::class);
    // Route::resource('milestones', SuperMilestoneController::class);
    // Route::resource('payment-detail', SuperPaymentController::class);
});

Route::prefix('super/admin')->name('super.admin.')->group(function () {

    Route::get('forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('forgot-password');
    Route::post('forgot-password', [AuthController::class, 'sendResetOtp'])->name('send-reset-otp');
    Route::get('reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('reset-password');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('reset-password.post');

    Route::get('/login', [Authenticate::class, 'superLoginForm'])->name('login.form');
    Route::get('/register', [Authenticate::class, 'superRegisterForm'])->name('register.form');
    Route::post('/login', [Authenticate::class, 'superLogin'])->name('login');
    Route::post('/register', [Authenticate::class, 'superRegister'])->name('register');
});

