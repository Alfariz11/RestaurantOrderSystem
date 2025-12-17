<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // --- Makanan ---
        Product::create([
            'name' => 'Nasi Goreng Spesial',
            'price' => 25000,
            'category' => 'food',
            'is_available' => true,
            'is_popular' => true, 
            'image' => 'nasigoreng.jpg',
        ]);

        Product::create([
            'name' => 'Mie Ayam Bakso',
            'price' => 18000,
            'category' => 'food',
            'is_available' => true,
            'is_popular' => false,
            'image' => 'mieayam.jpg',
        ]);

        Product::create([
            'name' => 'Sate Ayam Madura',
            'price' => 30000,
            'category' => 'food',
            'is_available' => true,
            'is_popular' => true, 
            'image' => 'sate.jpg',
        ]);

        // --- Minuman ---
        Product::create([
            'name' => 'Es Teh Manis',
            'price' => 5000,
            'category' => 'drink',
            'is_available' => true,
            'is_popular' => true,
            'image' => 'esteh.jpg',
        ]);

        Product::create([
            'name' => 'Es Jeruk Peras',
            'price' => 8000,
            'category' => 'drink',
            'is_available' => true,
            'is_popular' => false,
            'image' => 'esjeruk.jpg',
        ]);
        
        Product::create([
            'name' => 'Kopi Hitam',
            'price' => 10000,
            'category' => 'drink',
            'is_available' => true,
            'is_popular' => false,
            'image' => 'kopi.jpg',
        ]);
    }
}