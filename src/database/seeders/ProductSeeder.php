<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
public function run(): void
{
    Product::create([
        'name' => 'りんご',
        'price' => 300,
        'origin' => '青森県',
        'description' => '甘くてシャキッとしたりんご',
    ]);

    Product::create([
        'name' => 'みかん',
        'price' => 200,
        'origin' => '愛媛県',
        'description' => '冬の定番フルーツ',
    ]);
}    /**
     * Run the database seeds.
     */
}
