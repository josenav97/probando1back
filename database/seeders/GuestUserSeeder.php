<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class GuestUserSeeder extends Seeder
{
    public function run()
    {
        for ($i = 172; $i <= 500; $i++) {
            $guestNumber = str_pad($i, 3, '0', STR_PAD_LEFT);
            $email = "guest{$guestNumber}@activit.me";

            DB::table('users')->updateOrInsert(
                ['email' => $email],
                [
                    'fname' => "Guest{$guestNumber}",
                    'lname' => "Activit",
                    'email_verified_at' => null,
                    'phone' => null,
                    'password' => Hash::make('G@uest2025!'),
                    'profile_pic' => null,
                    'location_id' => 77,
                    'status' => 1,
                    'age' => 27,
                    'verification' => 0,
                    'is_delete' => 0,
                    'otp_sent_at' => null,
                    'terms_condition' => 1,
                    'last_seen' => null,
                    'remember_token' => null,
                    'password_reset_token' => null,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            );
        }
    }
}
