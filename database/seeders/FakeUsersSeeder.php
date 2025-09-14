<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class FakeUsersSeeder extends Seeder
{
    public function run(): void
    {
        $people = [
            ['Liam', 'Miller'], ['Olivia', 'Smith'], ['Mateo', 'García'], ['Emily', 'White'],
            ['Lucas', 'Thompson'], ['Isla', 'Taylor'], ['Hugo', 'Martínez'], ['Amelia', 'Johnson'],
            ['Leo', 'Brown'], ['Ava', 'Walker'], ['Oscar', 'Sánchez'], ['Sofia', 'Lee'],
            ['Noah', 'Williams'], ['Luna', 'Díaz'], ['Jack', 'Wilson'], ['Mia', 'Hernández'],
            ['William', 'Davis'], ['Chloe', 'Lopez'], ['James', 'Clark'], ['Lucía', 'Anderson'],
            ['Harry', 'González'], ['Sienna', 'Robinson'], ['Ethan', 'Rodríguez'], ['Emma', 'Hall'],
            ['Archie', 'Scott'], ['Zoe', 'Murphy'], ['Thomas', 'Young'], ['Isabella', 'King'],
            ['George', 'Torres'], ['Elena', 'Turner'], ['Daniel', 'Evans'], ['Sara', 'Hill'],
            ['Gabriel', 'Collins'], ['Carla', 'Adams'], ['Riley', 'Pérez'], ['Inés', 'Nelson'],
            ['Aaron', 'Mitchell'], ['Clara', 'Campbell'], ['Sebastian', 'Cooper'], ['Paula', 'Flores'],
            ['Max', 'Stewart'], ['Laura', 'Cruz'], ['Jaxon', 'Ward'], ['Carmen', 'Hughes'],
            ['Isaac', 'Bell'], ['Nora', 'Rivera'], ['Jayden', 'Reyes'], ['Vega', 'Bennett'],
            ['Aiden', 'Foster'], ['Irene', 'Morales'],
        ];

        foreach ($people as $i => [$fname, $lname]) {
            $email = strtolower("{$fname}.{$lname}") . str_pad($i + 1, 3, '0', STR_PAD_LEFT) . '@activit1.me';

            if (!User::where('email', $email)->exists()) {
                User::create([
                    'fname' => $fname,
                    'lname' => $lname,
                    'email' => $email,
                    'password' => Hash::make('Activit2025'),
                    'location_id' => 223, // ✅ Kununurra
                    'email_verified_at' => now(),
                ]);
            }
        }
    }
}
