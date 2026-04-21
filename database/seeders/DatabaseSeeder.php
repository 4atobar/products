<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::factory()->count(5)->create();

        Product::factory()
            ->count(200)
            ->state(fn () => ['category_id' => $categories->random()->id])
            ->create();
    }
}
