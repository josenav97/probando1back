<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\GoogleVisionService;

class ImageModerationController extends Controller
{
    public function check(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120', // max 5MB
        ]);

        $imagePath = $request->file('image')->store('temp');

        $isSafe = GoogleVisionService::analyze(storage_path('app/' . $imagePath));

        if (!$isSafe['safe']) {
            return response()->json([
                'safe' => false,
                'reason' => $isSafe['reason'],
            ], 200);
        }

        return response()->json(['safe' => true], 200);
    }
}
