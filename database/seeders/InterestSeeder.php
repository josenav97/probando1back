<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InterestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Interests array
        $interests = ['Social', 'Exercise', 'Garage sale', 'Other'];
        $now = now();
        // Insert interests into the database
        foreach ($interests as $interest) {
            DB::table('interests')->insert([
                'interest' => $interest,
                'status' => true,// Assuming you want all interests to be active by default
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
