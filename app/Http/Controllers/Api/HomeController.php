<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActiveGallary;
use Illuminate\Http\Request;
use App\Models\Interest;
use App\Models\City;
use App\Models\Event;
use Carbon\Carbon;


class HomeController extends Controller
{
    public function city($city_id)
    {
        try {
            $cities = City::with('state.country')->whereId($city_id)->first();
            return response()->json([
                "status" => "success",
                "message" => "City list which starts with ($city_id).",
                "data" => $cities,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => "error",
                "message" => "Something went wrong.",
            ]);
        }
    }

    public function home_all()
    {
        try {
            //code...
            return response()->json([
                "status" => "success",
                "message" => "Recent 20 worldwide events.",
                "data" => Event::with('imgs', 'city')->where('status', 1)->take(20)->get(),
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                "status" => "error",
                "message" => "Something went wrong.",
            ]);
        }
    }

    public function home($city_id)
    {
        try {
            $currentDate = Carbon::now()->format('Y-m-d'); // Format the current date as 'Y-m-d'
            $user_id = auth()->user()->id ?? 0;
            return response()->json([
                "status" => "success",
                "message" => "All Events by location Id or City Id.",
                "data" => Event::with('imgs')->where('location_id', $city_id)
                    ->whereDoesntHave('action', function ($query) use ($user_id) {
                        $query->where('user_id', $user_id);
                    })
                    ->whereDate('event_end_date_time', '>=', $currentDate)
                    ->first(),
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                "status" => "error",
                "message" => "Something went wrong.",
            ]);
        }
    }

    public function interests($val)
    {
        try {
            $interests = Interest::where('interest', 'like',  $val . '%')->where('status', 1)->get();
            return response()->json([
                "status" => "success",
                "message" => "Interest list which starts with ($val).",
                "data" => $interests,
            ]);
        } catch (\Throwable $th) {
            // $th
            return response()->json([
                "status" => "error",
                "message" => "Something went wrong.",
            ]);
        }
    }
    public function interest_all()
    {
        try {
            return response()->json([
                "status" => "success",
                "message" => "All interest list.",
                "data" => Interest::where(['status' => 1])->get(),
            ]);
        } catch (\Throwable $th) {
            // $th
            return response()->json([
                "status" => "error",
                "message" => "Something went wrong.",
            ]);
        }
    }
    //
    public function locations($city)
    {
        try {
            $cities = City::with('state.country')->where('city', 'like',  $city . '%')->get();
            return response()->json([
                "status" => "success",
                "message" => "City list which starts with ($city).",
                "data" => $cities,
            ]);
        } catch (\Throwable $th) {
            // $th
            return response()->json([
                "status" => "error",
                "message" => "Something went wrong.",
            ]);
        }
    }
    public function location_all()
    {
        return response()->json([
            "status" => "success",
            "message" => "All city list.",
            "data" => City::with('state.country')->get(),
        ]);
        try {
        } catch (\Throwable $th) {
            // $th
            return response()->json([
                "status" => "error",
                "message" => "Something went wrong.",
            ]);
        }
    }

    public function termsCondition()
    {
        try {
            $fileUrl = asset('terms-condicitions.docx');
            // Return a JSON response with the URL to the file
            return response()->json([
                'message' => 'Terms and conditions file retrieved successfully.',
                'url' => $fileUrl
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An internal server error occurred. Please try again later.'
            ], 500);
        }
    }

    public function gallary(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $images = ActiveGallary::paginate($perPage);
        $images->getCollection()->transform(function ($image) {
            return [
                'id' => $image->id,
                'image_url' => $image->image_path,
                'image_type' => pathinfo($image->image_path, PATHINFO_EXTENSION),
                'created_at' => $image->created_at,
                'updated_at' => $image->updated_at,
            ];
        });
        return response()->json([
            'data' => $images
        ], 200);
    }
}
