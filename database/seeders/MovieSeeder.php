<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Movie::create([
            'name' => 'The Great Escape',
            'date' => '2024-12-10',
            'price' => 12.50,
            'author' => 'John Doe',
            'description' => 'An action-packed adventure movie.',
        ]);

        Movie::create([
            'name' => 'Dream Garden',
            'date' => '2025-02-18',
            'price' => 9.99,
            'author' => 'Mary Anne',
            'description' => 'A beautiful drama about hope and family.',
        ]);
    }
}
