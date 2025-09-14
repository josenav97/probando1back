<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExpoNotificationService
{
    public static function send($token, $title, $body)
    {
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Accept-Encoding' => 'gzip, deflate',
            'Content-Type' => 'application/json',
        ])->post('https://exp.host/--/api/v2/push/send', [
            'to' => $token,
            'sound' => 'default',
            'title' => $title,
            'body' => $body,
        ]);

        // 📋 Registrar la respuesta en el log
        Log::info('Expo Push Notification sent to: ' . $token);
        Log::info('Expo response: ', $response->json());

        // Puedes validar si falló aquí también
        if ($response->failed()) {
            Log::error('Expo notification failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }

        return $response;
    }
}
