<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        News::create([
            'p_1'=>'Egypt Tour Guiders is the first and only Tour company in Egypt that provides such services, operated by expertise, academic and profisional tour guides.',
            'p_2'=>'Egypt Tour Guiders is the first and only Tour company in Egypt that provides such services, operated by expertise, academic and profisional tour guides.',
            'mail'=>'EgyptTourGuiders.com',
            'phone'=>'01060625244',
            'loca'=>'6th of October,Giza,Cairo,Egypt',
            'img1'=>'11.png',
            'img2'=>'22.png',
            'img3'=>'33.png',
        ]);
    }
}
