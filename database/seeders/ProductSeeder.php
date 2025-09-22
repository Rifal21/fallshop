<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $categories = Category::all();

        if ($categories->isEmpty()) {
            $this->call(CategorySeeder::class);
            $categories = Category::all();
        }

        foreach ($categories as $category) {
            for ($i = 1; $i <= 10; $i++) {
                $name = $faker->words(3, true); // nama produk random, 3 kata

                Product::create([
                    'category_id' => $category->id,
                    'name'        => ucfirst($name),
                    'slug'        => Str::slug($name) . '-' . $faker->unique()->numberBetween(1, 9999),
                    'image'       => $faker->imageUrl(400, 400, 'products', true, 'Faker'), // URL gambar faker
                    'price'       => $faker->numberBetween(10000, 100000),
                    'stock'       => $faker->numberBetween(1, 100),
                    'description' => $faker->paragraph(3),
                    'status'      => $faker->randomElement(['active', 'inactive']),
                ]);
            }
        }
    }
}
