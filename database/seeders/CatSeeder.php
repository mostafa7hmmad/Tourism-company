<?php

namespace Database\Seeders;

use App\Models\Cat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

Cat::create([
'name'=>'Half Day Tour',
'price'=>'50',
'img'=>'1.png',
'day'=>'1',
]);

Cat::create([
'name'=>'Cairo Classic Tour',
'price'=>'80',
'img'=>'2.png',
'day'=>'1',

]);

Cat::create([
'name'=>'Cairo Full Tour',
'price'=>'90',
'img'=>'3.png',
'day'=>'1',
]);

Cat::create([
'name'=>'Cairo Extra Tour',
'price'=>'100',
'img'=>'4.png',
'day'=>'1',
]);
Cat::create([
'name'=>'5 Days Tour',
'price'=>'1200',
'img'=>'5.png',
'day'=>'5'

]);
Cat::create([
'name'=>'8 days Tour',
'price'=>'1600',
'img'=>'6.png',
'day'=>'8'
]);
Cat::create([
'name'=>'11 Days Tour',
'price'=>'1900',
'img'=>'7.png',
'day'=>'11'
]);
Cat::create([
'name'=>'13 Days Tour',
'price'=>'2200',
'img'=>'8.png',
'day'=>'13',
]);



    }
}
