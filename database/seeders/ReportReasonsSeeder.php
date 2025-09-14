<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportReasonsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void          // ✅ método run()
    {
        DB::table('report_reasons')->upsert([
            ['id' => 1, 'name' => 'Spam'],
            ['id' => 2, 'name' => 'Nudity'],
            ['id' => 3, 'name' => 'Harassment'],
            ['id' => 4, 'name' => 'Hate'],
            ['id' => 5, 'name' => 'Other'],
        ], ['id'], ['name']);
    }
} 
