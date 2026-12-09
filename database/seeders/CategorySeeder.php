<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            ["name" => "Makanan", "created_at" => now(), "updated_at" => now()],
            ["name" => "Minuman", "created_at" => now(), "updated_at" => now()],
            ["name" => "Roti", "created_at" => now(), "updated_at" => now()],
            ["name" => "Snack", "created_at" => now(), "updated_at" => now()],
        ]);
    }
}
