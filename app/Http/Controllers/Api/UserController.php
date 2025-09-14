<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function checkPrivileges(Request $request)
    {
        $user = auth()->user();

        $specialEmails = [
            'josenav97@gmail.com',
            'otro@email.com', // puedes añadir más aquí
        ];

        return response()->json([
            'privileged' => in_array($user->email, $specialEmails),
        ]);
    }
    public function updatePushToken(Request $request)
{
    $request->validate([
        'token' => 'required|string'
    ]);

    $user = auth()->user();
    $user->notification_token = $request->token;
    $user->save();

    return response()->json(['message' => 'Push token saved']);
}
public function update(Request $request)
{
    $user = auth()->user();

    // Opcional: validación básica
    $request->validate([
        'notif_joined_event' => 'nullable|boolean',
        'notif_chat_message' => 'nullable|boolean',
        'notif_carpool' => 'nullable|boolean',
    ]);

    // Actualiza solo si el campo viene en la request
    if ($request->has('notif_joined_event')) {
        $user->notif_joined_event = $request->notif_joined_event;
    }
    if ($request->has('notif_chat_message')) {
        $user->notif_chat_message = $request->notif_chat_message;
    }
    if ($request->has('notif_carpool')) {
        $user->notif_carpool = $request->notif_carpool;
    }

    $user->save();

    return response()->json(['message' => 'Notification preferences updated']);
}

}
