<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MessagerController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\ActionController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\SubscribeController;
use App\Http\Controllers\Auth\GoogleLoginController;
use App\Http\Controllers\Api\ReportController;
use App\Models\ReportReason;
use App\Http\Controllers\Api\GuestAccessController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\EventItemController;
use App\Http\Controllers\Api\CarpoolController;
use App\Services\ExpoNotificationService;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/



Route::controller(AuthController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('login', 'login');
    Route::post('user/forget-password', 'forget');
});

Route::post('/google-login', [GoogleLoginController::class, 'loginOrRegister']);


Route::get('/un-auth', function () {
    return response()->json(['status' => 'error', 'message' => 'Unauthenticated.',]);
})->name('api.unauthenticated');

//interest route list
Route::get('/interests/{val}', [HomeController::class, 'interests']);
Route::get('/interests', [HomeController::class, 'interest_all']);

//location route list

Route::get('/locations/{city}', [HomeController::class, 'locations']);
Route::get('/locations', [HomeController::class, 'location_all']);
Route::get('/city/{city_id}', [HomeController::class, 'city']);
Route::get('subscribe', [SubscribeController::class, 'subscribe']);
Route::get('terms-condition', [HomeController::class, 'termsCondition']);
Route::get('active-gallary', [HomeController::class, 'gallary'])->name('active-gallary');

Route::get('privacy-policy',function(){
    return view('privacy-policy');
});
Route::get('account-deletion',function(){
    return view('account-deletion');
});

Route::get('/report-reasons', fn () =>
    ReportReason::all(['id', 'name'])
);

Route::get('/stopwords', function () {
    $all = config('stopwords');

    // Ignora 'default_locale' y extrae todas las listas de palabras
    $lists = array_diff_key($all, ['colloquialisms' => [], 'default_locale' => '']);

    $words = [];
    foreach ($lists as $group) {
        $words = array_merge($words, $group);
    }

    // Incluye variantes coloquiales
    if (isset($all['colloquialisms'])) {
        foreach ($all['colloquialisms'] as $colloqList) {
            $words = array_merge($words, $colloqList);
        }
    }

    // Elimina duplicados y normaliza a minúsculas
    $words = array_unique(array_map('mb_strtolower', $words));

    return response()->json(array_values($words));
});

Route::get('/enter-as-guest/{location_id}', [GuestAccessController::class, 'enterAsGuest']);
// Guest access route
Route::get('/guest/enter/{location_id}', [GuestAccessController::class, 'enterAsGuest']);



Route::middleware('auth:sanctum')->group(function () {
    Route::get('user/is_subscribe', [SubscribeController::class, 'issubscribe']);
    
    // EventItems
              // 🟡 Obtener la lista de ítems para un evento
    Route::get('/events/{event}/items', [EventItemController::class, 'index']);
    
             // 🟢 Añadir un nuevo ítem
    Route::post('/events/{event}/items', [EventItemController::class, 'store']);

            // ✅ Marcar o desmarcar que un usuario llevará un ítem
    Route::post('/items/{item}/take', [EventItemController::class, 'take']);
    
           //modificar item
    Route::put('/items/{item}', [EventItemController::class, 'update']);


            // ❌ Eliminar un ítem
    Route::delete('/items/{item}', [EventItemController::class, 'destroy']);

    //home route
    Route::get('/home', [HomeController::class, 'home_all']);
    Route::get('/home/{city_id}', [HomeController::class, 'home']);
    
    //event/ post route list
    Route::get('/events', [EventController::class, 'index']);
    Route::post('/events', [EventController::class, 'store']);
    Route::get('/events/filter', [EventController::class, 'filter'])->name('events.filter');
    Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
    Route::post('/events/{id}', [EventController::class, 'update']);
    Route::delete('/events/{id}', [EventController::class, 'destroy']);

    //event img/ route list
    Route::post('/events/img/{id}', [EventController::class, 's_img']);
    Route::delete('/events/img/{id}', [EventController::class, 'd_img']);

    //action route list
    Route::get('/action/like/events', [ActionController::class, 'like_events'])->name('api.like.events');

    Route::get('events/like/{id}', [ActionController::class, 'eventLikeCheck'])->name('api.events.like');

    Route::get('/action/dislike/events', [ActionController::class, 'dislike_events'])->name('api.dislike.events');
    // accept
    // reject

    Route::get('/events/accept/{event_id}', [ActionController::class, 'acceptEvent']);
    Route::get('/events/reject/{event_id}', [ActionController::class, 'rejectEvent']);
    Route::get('/events/exit/{event_id}', [ActionController::class, 'exitEvent']);


    Route::get('/action/count', [ActionController::class, 'count']);
    Route::get('/action/remove/{event_id}', [ActionController::class, 'remove']);
    Route::get('/action/{event_id}/{is_like}', [ActionController::class, 'action']);


        // 🚗 Carpooling Routes
    Route::post('/carpools', [\App\Http\Controllers\Api\CarpoolController::class, 'store']); // Crear carpool
    Route::get('/carpools/{event_id}', [\App\Http\Controllers\Api\CarpoolController::class, 'index']); // Ver carpools de un evento
    Route::get('/carpool/{id}', [\App\Http\Controllers\Api\CarpoolController::class, 'show']); // Ver detalle de un carpool

    Route::post('/carpool/{id}/request', [\App\Http\Controllers\Api\CarpoolController::class, 'request']); // Solicitar plaza
    Route::post('/carpool/{id}/cancel', [\App\Http\Controllers\Api\CarpoolController::class, 'cancel']); // Cancelar solicitud o salida

    Route::post('/carpool/{id}/manage', [\App\Http\Controllers\Api\CarpoolController::class, 'manage']); // Aceptar o rechazar solicitud
    Route::put('/carpool/{id}/passenger/{user_id}', [\App\Http\Controllers\Api\CarpoolController::class, 'updatePassenger']); // Editar detalles por pasajero

    Route::delete('/carpool/{id}', [\App\Http\Controllers\Api\CarpoolController::class, 'destroy']); // Eliminar carpool

    
    //message route list
    Route::post('event-users', [MessagerController::class, 'event_users']);
    Route::post('send-message', [MessagerController::class, 'send_message']);
    Route::get('load-message/{sender_id}/{receiver_id}', [MessagerController::class, 'load_message']);
    Route::get('group/load-message/{event_id}', [MessagerController::class, 'group_load_message']);
    // dought
    Route::post('event/is_accept', [MessagerController::class, 'accept']);
    Route::get('message-seen/{user_id}/{event_id}', [MessagerController::class, 'seen_message']);
    Route::get('event/chat_users/{event_id}', [MessagerController::class, 'eventChatUser']);
    Route::delete('event/delete_user/{event_id}/{user_id}', [MessagerController::class, 'eventDeleteChatUser']);
    // 🆕 Último mensaje leído por usuario
Route::post('/chat/last-read', [MessagerController::class, 'markLastRead']);
Route::get('/chat/last-read/{event_id}', [MessagerController::class, 'getLastRead']);

    

    // Reports
    Route::post('/reports', [ReportController::class, 'store']);
    // User reports (from chat)
    Route::post('/event/report_user', [ReportController::class, 'reportUser']);


    //user route list
    Route::get('verify-request', [AuthController::class, 'verifyrequest']);
    Route::post('verify-otp', [AuthController::class, 'verifyotp']);
    Route::post('user/update', [AuthController::class, 'update']);
    Route::post('logout', [AuthController::class, 'logout']);
    // 🆕 Guardar token de notificaciones
    Route::post('/user/push-token', [UserController::class, 'updatePushToken']);

   
    Route::get('/user', function (Request $request) {
        return response()->json(['status' => 'success', 'data' => \App\Models\User::with('city')->findOrFail($request->user()->id),]);
    });
    
 // 🆕 Ruta para saber si el usuario es privilegiado
    Route::get('/user/privileges', [UserController::class, 'checkPrivileges']);
      // ✅ Ruta de prueba para notificaciones push
    
    //subscribe
    Route::get('plan-list', [SubscribeController::class, 'plan_list']);

    //payment
    Route::post('payment/success', [SubscribeController::class, 'success'])->name('api.payment.success');
    Route::get('payment/error', [SubscribeController::class, 'error'])->name('api.payment.error');
    
    Route::delete('/user/delete', [\App\Http\Controllers\Api\AuthController::class, 'deleteAccount']);

});
