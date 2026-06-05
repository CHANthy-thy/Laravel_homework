<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    // 1. Create a Generation
    $gen = \App\Models\Generation::create(['name' => 'Generation 1']);

    // 2. Create a Student linked to that Generation
    \App\Models\Student::create([
        'student_id' => 'S001',
        'first_name' => 'John',
        'last_name' => 'Doe',
        'gender' => 'Male',
        'email' => 'john@test.com',
        'password' => bcrypt('password'),
        'province' => 'Phnom Penh',
        'generation_id' => $gen->id // This links the student to the gen
    ]);
}
}
