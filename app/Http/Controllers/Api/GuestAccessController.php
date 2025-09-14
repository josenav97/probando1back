<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class GuestAccessController extends Controller
{
    public function enterAsGuest($location_id)
    {
        // Buscar un usuario Guest disponible
        $guest = User::where('email', 'like', 'guest%@activit.me')->orderBy('updated_at')->first();

        if (!$guest) {
            return response()->json(['status' => 'error', 'message' => 'No guest users available'], 500);
        }

        // Actualizar su ciudad y updated_at
        $guest->location_id = $location_id;
        $guest->updated_at = Carbon::now();
        $guest->save();

        // Devolver datos necesarios para login desde frontend
        return response()->json([
            'status' => 'success',
            'data' => [
                'email' => $guest->email,
                'password' => 'G@uest2025!', // ⚠ Debe coincidir con la del seeder
            ]
        ]);
    }
}
