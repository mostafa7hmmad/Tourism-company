<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        City::create([
            'cat_id'=>'1',
            'city_1'=>'Giza',
        ]);
        City::create([
            'cat_id'=>'2',
            'city_1'=>'Giza',
            'city_2'=>'Cairo',
        ]);
        City::create([
            'cat_id'=>'3',
            'city_1'=>'Giza',
            'city_2'=>'Cairo',
        ]);
        City::create([
            'cat_id'=>'4',
            'city_1'=>'Giza',
            'city_2'=>'Cairo',
        ]);
        City::create([
            'cat_id'=>'5',
            'city_1'=>'Giza',
            'city_2'=>'Cairo',
            'city_3'=>'Alexandria',
            'city_4'=>'Luxor',
        ]);
        City::create([
            'cat_id'=>'6',
            'city_1'=>'Cairo',
            'city_2'=>'Alexandria',
            'city_3'=>'Luxor',
            'city_4'=>'Aswan',
        ]);
        City::create([
            'cat_id'=>'7',
            'city_1'=>'Cairo',
            'city_2'=>'Alexandria',
            'city_3'=>'Luxor',
            'city_4'=>'Aswan',
        ]);
        City::create([
            'cat_id'=>'8',
            'city_1'=>'Cairo',
            'city_2'=>'Alexandria',
            'city_3'=>'Luxor&Aswan',
            'city_4'=>'Hurghada',
        ]);
    }
}
