<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'name' => 'Sokha',
            'phone' => '012345678',
            'email' => 'sokha@example.com',
            'gender' => 'Female',
        ]);

        Customer::create([
            'name' => 'Rith',
            'phone' => '0987654321',
            'email' => 'rith@example.com',
            'gender' => 'Male',
        ]);
    }
}
