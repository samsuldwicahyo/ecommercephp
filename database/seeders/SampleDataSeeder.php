<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class SampleDataSeeder extends Seeder
{
    public function run()
    {
        // Buat 10 product sample
        for ($i=1; $i<=10; $i++) {
            Product::create([
                'name' => "Product $i",
                'slug' => 'product-' . $i . '-' . Str::random(5),
                'description' => "Deskripsi product $i",
                'price' => rand(50, 500),
                'stock' => rand(1, 50),
            ]);
        }

        // Buat 5 user sample (jika ingin)
        User::factory()->count(5)->create();

        // Buat 8 order sample (simple)
        for ($i=1; $i<=8; $i++) {
            Order::create([
                'user_id' => User::inRandomOrder()->first()->id ?? null,
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . $i,
                'total' => rand(100, 2000),
                'status' => 'completed'
            ]);
        }
    }
}
