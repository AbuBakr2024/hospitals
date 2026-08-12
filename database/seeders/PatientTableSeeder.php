<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PatientTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Patient::create([

           'email'=>'nouran@gmail.com',
           'password'=>Hash::make('123456789'),
           'Date_Birth'=>'2002-08-04',
           'Phone'=>'01015065800',
           'Gender'=>'1',
           'Blood_Group'=>'O+',
           'name'=>'nouran',
           'Address'=>'assuit'
        ]);
    }
}
