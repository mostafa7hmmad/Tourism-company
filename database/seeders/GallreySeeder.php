<?php

namespace Database\Seeders;

use App\Models\Gallarey;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallreySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Gallarey::create([
            'img'=>'108.png',
        ]);
    }
}
