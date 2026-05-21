<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'email'=>'mostafahammad938@gmail.com',
            'password' => bcrypt('mostafa.1232004'),
        ]);
        Admin::create([
            'email'=>'hammadahmed744@gmail.com',
            'password' => bcrypt('Ahmed.1232004'),
        ]);
        Admin::create([
            'email'=>'admin@admin.com',
            'password' => bcrypt('123456'),
        ]);
    }
}
