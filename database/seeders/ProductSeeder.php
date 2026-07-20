<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Indomie Goreng Ayam Bawang',
            'description' => 'Mie enak banget murah lagi pokoknya mantapp euy',
            'price' => 3000,
            'stock' => 100,
        ]);
    }
}
