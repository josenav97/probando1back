<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;

class LocationController extends Controller
{
    //
    public function locations($city)
    {
        try {
            $cities = City::with('state.country')->where('city', 'like',  $city . '%')->get();
            return response()->json([
                "status"=> "success",
                "message"=> "City list which starts with ($city).",
                "data"=> $cities,
            ]);
            
        } catch (\Throwable $th) {
            // $th
            return response()->json([
                "status"=>"error",
                'data'=>[],
                "message"=>"Something went wrong.",
            ]);
        }
    }
}
