<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Package::create([
            'title' => 'Starter Pack',
            'lessons_count' => 5,
            'price' => 49.99,
            'currency' => 'EUR',
            'is_active' => true,
        ]);

        Package::create([
            'title' => 'Professional Pack',
            'lessons_count' => 10,
            'price' => 89.99,
            'currency' => 'EUR',
            'is_active' => true,
        ]);

        Package::create([
            'title' => 'Premium Pack',
            'lessons_count' => 20,
            'price' => 159.99,
            'currency' => 'EUR',
            'is_active' => true,
        ]);

        Package::create([
            'title' => 'Elite Pack',
            'lessons_count' => 50,
            'price' => 349.99,
            'currency' => 'EUR',
            'is_active' => true,
        ]);

        Package::create([
            'title' => 'Trial Pack',
            'lessons_count' => 2,
            'price' => 9.99,
            'currency' => 'EUR',
            'is_active' => true,
        ]);
    }
}
