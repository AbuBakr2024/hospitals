<?php

namespace Database\Seeders;

use App\Models\LaboratorieEmployee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LaboratorieEmployeeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LaboratorieEmployee::create([
            'name'=>'bakr',
            'email'=>'bakr@gmail.com',
            'password'=>Hash::make('123456789')
           ]);    }
}
