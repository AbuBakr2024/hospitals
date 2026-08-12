<?php

namespace Database\Seeders;

use App\Models\RayEmployee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RayEmployeeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       RayEmployee::create([
        'name'=>'peko',
        'email'=>'peko@gmail.com',
        'password'=>Hash::make('123456789')
       ]);
    }
}
