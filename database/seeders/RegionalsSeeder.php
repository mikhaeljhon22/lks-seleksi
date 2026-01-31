<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionalsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regionals = [
            ['id' => 1, 'province' => 'DKI Jakarta', 'district' => 'Central Jakarta'],
            ['id' => 2, 'province' => 'DKI Jakarta', 'district' => 'South Jakarta'],
            ['id' => 3, 'province' => 'West Java', 'district' => 'Bandung'],
        ];

        DB::table('regionals')->insert($regionals);
    }
}
