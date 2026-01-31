<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ValidatorsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $validators = [
            ['user_id' => 1, 'role' => 'validator', 'name' => 'Kamila Wibisono'],
            ['user_id' => 2, 'role' => 'validator', 'name' => 'Maya Kusmawati'],
            ['user_id' => 3, 'role' => 'validator', 'name' => 'Gaduh Prasetyo'],
            ['user_id' => 4, 'role' => 'officer', 'name' => 'Indra Usamah'],
            ['user_id' => 5, 'role' => 'officer', 'name' => 'Kalim Yulianti'],
            ['user_id' => 6, 'role' => 'validator', 'name' => 'Eva Mandasari'],
            ['user_id' => 7, 'role' => 'validator', 'name' => 'Jatmiko Handayani'],
            ['user_id' => 8, 'role' => 'validator', 'name' => 'Ratna Riyanti'],
            ['user_id' => 9, 'role' => 'officer', 'name' => 'Ayu Iswahyudi'],
            ['user_id' => 10, 'role' => 'officer', 'name' => 'Azalea Mulyani'],
            ['user_id' => 11, 'role' => 'validator', 'name' => 'Hesti Andriani'],
            ['user_id' => 12, 'role' => 'validator', 'name' => 'Kusuma Nasyidah'],
            ['user_id' => 13, 'role' => 'validator', 'name' => 'Gaman Sihotang'],
            ['user_id' => 14, 'role' => 'officer', 'name' => 'Bella Habibi'],
            ['user_id' => 15, 'role' => 'officer', 'name' => 'Titin Agustina'],
            ['user_id' => 16, 'role' => 'validator', 'name' => 'Ami Kurniawan'],
            ['user_id' => 17, 'role' => 'validator', 'name' => 'Hasta Riyanti'],
            ['user_id' => 18, 'role' => 'validator', 'name' => 'Laila Hassanah'],
            ['user_id' => 19, 'role' => 'officer', 'name' => 'Martana Hakim'],
            ['user_id' => 20, 'role' => 'officer', 'name' => 'Aurora Siregar'],
            ['user_id' => 21, 'role' => 'validator', 'name' => 'Tina Prastuti'],
            ['user_id' => 22, 'role' => 'validator', 'name' => 'Farhunnisa Widiastuti'],
            ['user_id' => 23, 'role' => 'validator', 'name' => 'Olga Hartati'],
            ['user_id' => 24, 'role' => 'officer', 'name' => 'Tira Purwanti'],
            ['user_id' => 25, 'role' => 'officer', 'name' => 'Darmanto Nuraini'],
            ['user_id' => 26, 'role' => 'validator', 'name' => 'Okto Pradana'],
            ['user_id' => 27, 'role' => 'validator', 'name' => 'Dian Hariyah'],
            ['user_id' => 28, 'role' => 'validator', 'name' => 'Ganda Gunawan'],
            ['user_id' => 29, 'role' => 'officer', 'name' => 'Najam Rajata'],
            ['user_id' => 30, 'role' => 'officer', 'name' => 'Hani Maulana'],
            ['user_id' => 31, 'role' => 'validator', 'name' => 'Galak Uyainah'],
            ['user_id' => 32, 'role' => 'validator', 'name' => 'Eka Suartini'],
            ['user_id' => 33, 'role' => 'validator', 'name' => 'Asmianto Kusumo'],
            ['user_id' => 34, 'role' => 'officer', 'name' => 'Prayitna Yuniar'],
            ['user_id' => 35, 'role' => 'officer', 'name' => 'Banawi Prastuti'],
            ['user_id' => 36, 'role' => 'validator', 'name' => 'Kania Maulana'],
            ['user_id' => 37, 'role' => 'validator', 'name' => 'Salwa Mansur'],
            ['user_id' => 38, 'role' => 'validator', 'name' => 'Dagel Puspita'],
            ['user_id' => 39, 'role' => 'officer', 'name' => 'Jamal Rahimah'],
            ['user_id' => 40, 'role' => 'officer', 'name' => 'Ami Prastuti'],
            ['user_id' => 41, 'role' => 'validator', 'name' => 'Puput Suryatmi'],
            ['user_id' => 42, 'role' => 'validator', 'name' => 'Hani Uyainah'],
            ['user_id' => 43, 'role' => 'validator', 'name' => 'Aditya Kusmawati'],
            ['user_id' => 44, 'role' => 'officer', 'name' => 'Agnes Permadi'],
            ['user_id' => 45, 'role' => 'officer', 'name' => 'Edison Susanti'],
            ['user_id' => 46, 'role' => 'validator', 'name' => 'Winda Pertiwi'],
            ['user_id' => 47, 'role' => 'validator', 'name' => 'Emil Nuraini'],
            ['user_id' => 48, 'role' => 'validator', 'name' => 'Raden Sinaga'],
            ['user_id' => 49, 'role' => 'officer', 'name' => 'Sadina Nurdiyanti'],
            ['user_id' => 50, 'role' => 'officer', 'name' => 'Jessica Habibi'],
            ['user_id' => 51, 'role' => 'validator', 'name' => 'Maya Napitupulu'],
            ['user_id' => 52, 'role' => 'validator', 'name' => 'Nurul Utama'],
            ['user_id' => 53, 'role' => 'validator', 'name' => 'Asmianto Ardianto'],
            ['user_id' => 54, 'role' => 'officer', 'name' => 'Cawisono Wulandari'],
            ['user_id' => 55, 'role' => 'officer', 'name' => 'Candrakanta Palastri'],
            ['user_id' => 56, 'role' => 'validator', 'name' => 'Uda Sitorus'],
            ['user_id' => 57, 'role' => 'validator', 'name' => 'Paiman Zulaika'],
            ['user_id' => 58, 'role' => 'validator', 'name' => 'Eko Putra'],
            ['user_id' => 59, 'role' => 'officer', 'name' => 'Mariadi Samosir'],
            ['user_id' => 60, 'role' => 'officer', 'name' => 'Chandra Januar'],
            ['user_id' => 61, 'role' => 'validator', 'name' => 'Padma Hariyah'],
            ['user_id' => 62, 'role' => 'validator', 'name' => 'Taufik Uyainah'],
            ['user_id' => 63, 'role' => 'validator', 'name' => 'Maria Laksmiwati'],
            ['user_id' => 64, 'role' => 'officer', 'name' => 'Harjo Tamba'],
            ['user_id' => 65, 'role' => 'officer', 'name' => 'Vanesa Palastri'],
            ['user_id' => 66, 'role' => 'validator', 'name' => 'Diah Mulyani'],
            ['user_id' => 67, 'role' => 'validator', 'name' => 'Syahrini Farida'],
            ['user_id' => 68, 'role' => 'validator', 'name' => 'Fitria Winarsih'],
            ['user_id' => 69, 'role' => 'officer', 'name' => 'Clara Pratiwi'],
            ['user_id' => 70, 'role' => 'officer', 'name' => 'Dian Habibi'],
            ['user_id' => 71, 'role' => 'validator', 'name' => 'Aurora Wulandari'],
            ['user_id' => 72, 'role' => 'validator', 'name' => 'Safina Hassanah'],
            ['user_id' => 73, 'role' => 'validator', 'name' => 'Cinthia Adriansyah'],
            ['user_id' => 74, 'role' => 'officer', 'name' => 'Wadi Prakasa'],
            ['user_id' => 75, 'role' => 'officer', 'name' => 'Parman Namaga'],
        ];

        DB::table('validators')->insert($validators);
    }
}
