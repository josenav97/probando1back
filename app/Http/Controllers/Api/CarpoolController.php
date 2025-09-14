<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Carpool;
use App\Models\CarpoolPassenger;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Services\ExpoNotificationService;



class CarpoolController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'seats' => 'required|integer|min:1',
            'default_pickup' => 'required|string',
            'departure_time' => 'required|date',
            'base_price' => 'nullable|numeric|min:0',
            'brand' => 'required|string',
            'color' => 'required|string',
            'license_plate' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $carpool = Carpool::create([
            'event_id' => $validated['event_id'],
            'driver_id' => Auth::id(),
            'seats' => $validated['seats'],
            'default_pickup' => $validated['default_pickup'],
            'departure_time' => $validated['departure_time'],
            'base_price' => $validated['base_price'] ?? 0,
            'brand' => $validated['brand'],
            'color' => $validated['color'],
            'license_plate' => $validated['license_plate'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 1, // 🟢 Activo por defecto
        ]);

        return response()->json(['message' => 'Carpool created', 'data' => $carpool], 201);
    }

    public function index($event_id)
{
    $carpools = Carpool::with(['driver', 'passengers.user'])
        ->where('event_id', $event_id)
        ->where('active', 1)
        ->get();

    return response()->json(['data' => $carpools]);
}


    public function show($id)
{
    Log::info('🔍 Cargando detalles del carpool ID: ' . $id);

    $carpool = Carpool::with([
        'driver:id,fname,lname,age,profile_pic',
        'passengers.user:id,fname,lname,age,profile_pic,verification'
    ])->findOrFail($id);

    return response()->json(['data' => $carpool]);
}
  public function request($id)
{
    $carpool = Carpool::findOrFail($id);

    // Verifica si ya está dentro de este carpool
    $exists = CarpoolPassenger::where('carpool_id', $id)
                              ->where('user_id', Auth::id())
                              ->first();
    if ($exists) {
        return response()->json(['message' => 'You already requested or joined this carpool'], 409);
    }

    // 🚫 Verifica si ya está en otro carpool activo para el mismo evento
    $eventId = $carpool->event_id;

    $alreadyInOtherCarpool = CarpoolPassenger::where('user_id', Auth::id())
        ->whereHas('carpool', function ($query) use ($eventId) {
            $query->where('event_id', $eventId)
                  ->where('active', 1); // solo carpools activos
        })->exists();

    if ($alreadyInOtherCarpool) {
        return response()->json(['message' => 'You are already in another carpool for this event'], 400);
    }

    // ✅ Crear solicitud
    $request = CarpoolPassenger::create([
    'carpool_id' => $id,
    'user_id' => Auth::id(),
    'status' => 'pending',
]);

// 🔔 Notificar al conductor si tiene activadas las notificaciones
$driver = $carpool->driver;
$user = Auth::user();

if ($driver && $driver->notification_token && $driver->notif_carpool) {
    ExpoNotificationService::send(
        $driver->notification_token,
        '🚗 Nueva solicitud de carpool',
        $user->fname . ' ha solicitado unirse a tu coche para "' . $carpool->event->title . '"'
    );
}

return response()->json(['message' => 'Request sent']);

}


    public function cancel($id)
    {
        $record = CarpoolPassenger::where('carpool_id', $id)
                                  ->where('user_id', Auth::id())
                                  ->first();

        if (!$record) {
            return response()->json(['message' => 'You are not in this carpool'], 404);
        }

        $record->delete();
        return response()->json(['message' => 'Request/carpool left']);
    }
public function manage(Request $request, $id)
{
    Log::info('🚨 Petición a manage()', [
        'body' => $request->all(),
        'carpool_id' => $id,
        'auth_user' => Auth::id()
    ]);

    $action = $request->input('action');

    // Validación básica común
    if (!in_array($action, ['accept', 'reject', 'remove'])) {
        return response()->json(['message' => 'Invalid action'], 422);
    }

    $carpool = Carpool::findOrFail($id);

    if ($carpool->driver_id !== Auth::id()) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    if ($action === 'remove') {
        $request->validate(['passenger_id' => 'required|exists:carpool_passengers,id']);

        $passenger = CarpoolPassenger::where('id', $request->passenger_id)
                                     ->where('carpool_id', $id)
                                     ->first();

        if (!$passenger) {
            return response()->json(['message' => 'Passenger not found'], 404);
        }

        $passenger->delete(); // 👈 Elimina el pasajero directamente
    } else {
        $request->validate(['user_id' => 'required|exists:users,id']);

        $passenger = CarpoolPassenger::where('carpool_id', $id)
                                     ->where('user_id', $request->user_id)
                                     ->first();

        if (!$passenger) {
            return response()->json(['message' => 'Passenger not found'], 404);
        }

        if ($action === 'accept') {
    // ✅ Validación
    $alreadyAccepted = CarpoolPassenger::where('user_id', $request->user_id)
        ->where('status', 'accepted')
        ->whereHas('carpool', function ($q) use ($carpool) {
            $q->where('event_id', $carpool->event_id)
              ->where('id', '!=', $carpool->id)
              ->where('active', 1);
        })
        ->exists();

    if ($alreadyAccepted) {
        return response()->json(['message' => 'User already accepted in another carpool for this event'], 409);
    }

    $passenger->status = 'accepted';
    $passenger->save();

    // 🔔 Notificar al pasajero aceptado
    $passengerUser = $passenger->user;
    if ($passengerUser && $passengerUser->notification_token && $passengerUser->notif_carpool) {
        ExpoNotificationService::send(
            $passengerUser->notification_token,
            '✅ Tu solicitud fue aceptada',
            'Has sido aceptado en el coche para "' . $carpool->event->title . '"'
        );
    }
} else {
    $passenger->status = 'rejected';
    $passenger->save();
}

return response()->json(['message' => 'Passenger updated']);
 } // ← ESTA LLAVE FALTABA
}

    public function updatePassenger(Request $request, $id, $user_id)
    {
        $carpool = Carpool::findOrFail($id);

        if ($carpool->driver_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'pickup_location' => 'nullable|string',
            'pickup_time' => 'nullable|date',
            'price' => 'nullable|numeric|min:0',
            'is_public' => 'nullable|boolean',
        ]);

        $passenger = CarpoolPassenger::where('carpool_id', $id)
                                     ->where('user_id', $user_id)
                                     ->firstOrFail();

        $passenger->update($validated);

        return response()->json(['message' => 'Passenger details updated']);
    }

    public function destroy($id)
{
    $user = auth()->user();
    $carpool = Carpool::findOrFail($id);

    if ($carpool->driver_id !== $user->id) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    $carpool->active = 0; // 0 = inactivo
    $carpool->save();

    return response()->json(['message' => 'Carpool marked as inactive'], 200);
}
}
