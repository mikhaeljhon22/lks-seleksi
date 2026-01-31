<?php

namespace Database\Seeders;

use App\Models\SocietyUsers;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SocietyUsersSeeder extends Seeder
{

    use WithoutModelEvents;
    public function run(): void
    {
        // Create 45 society users so validations seeder can reference society IDs 1..45
        for ($j = 1; $j <= 45; $j++) {
            SocietyUsers::create([
                'ID_card_number' => 20210000 + $j,
                'password' => 1212112,
            ]);
        }
    }
}


