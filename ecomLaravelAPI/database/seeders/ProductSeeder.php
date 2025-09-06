<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use App\Models\Product;
use Faker\Factory as Faker;


class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $faker = Faker::create();

    for ($i = 0; $i < 100; $i++) {
        DB::table('products')->insert([
            'name' => $faker->words(3, true),
            'description' => $faker->paragraph(),
            'price' => $faker->randomFloat(2, 100, 1000),
            'quantity' => $faker->numberBetween(1, 100),
            'category_id' => 1,
            'image' => $faker->imageUrl(640, 480, 'products', true),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
}


// command to seed the sample data in db - php artisan db:seed --class=ProductSeeder