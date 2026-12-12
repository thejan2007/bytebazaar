<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $laptops = Category::firstOrCreate(
            ['slug' => 'laptops'],
            ['name' => 'Laptops', 'icon' => 'laptop', 'is_active' => true]
        );

        $pcParts = Category::firstOrCreate(
            ['slug' => 'pc-parts'],
            ['name' => 'PC Parts', 'icon' => 'cpu', 'is_active' => true]
        );

        $earbuds = Category::firstOrCreate(
            ['slug' => 'earbuds'],
            ['name' => 'Earbuds', 'icon' => 'headphones', 'is_active' => true]
        );

        $items = [
            [
                'category_id' => $laptops->id,
                'name' => 'ASUS ROG Strix G16',
                'slug' => 'asus-rog-strix-g16',
                'brand' => 'ASUS',
                'description' => 'High-refresh gaming and AI development laptop with strong thermal performance.',
                'specs' => [
                    'CPU' => 'Intel Core i7-13650HX',
                    'RAM' => '16GB DDR5',
                    'Storage' => '512GB NVMe SSD',
                    'GPU' => 'RTX 4060 8GB',
             
                ],
                'image' => 'products/laptop.jpg',
                'price' => 385000.00,
                'discount_price' => 369000.00,
                'stock' => 7,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $pcParts->id,
                'name' => 'Kingston Fury Beast 16GB DDR4 3200MHz',
                'slug' => 'kingston-fury-beast-16gb-ddr4-3200mhz',
                'brand' => 'Kingston',
                'description' => 'Reliable desktop DDR4 memory module for smooth multitasking and gaming.',
                'specs' => [
                    'Capacity' => '16GB (1x16GB)',
                    'Type' => 'DDR4',
                    'Speed' => '3200MHz',
                    'CL' => 'CL16',
                   
                ],
                'image' => 'products/ram.jpg', 
                'price' => 14500.00,
                'discount_price' => null,
                'stock' => 25,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $earbuds->id,
                'name' => 'Sony WF-1000XM5 Wireless Earbuds',
                'slug' => 'sony-wf-1000xm5-wireless-earbuds',
                'brand' => 'Sony',
                'description' => 'Noise-cancelling wireless earbuds with crisp audio and long battery backup.',
                'specs' => [
                    'Noise Cancellation' => 'Active NC (ANC)',
                    'Battery' => 'Up to 24h with case',
                    'Connectivity' => 'Bluetooth 5.3',
                ],
                'image' => 'products/earbuds.jpg',
                'price' => 68000.00,
                'discount_price' => 64500.00,
                'stock' => 12,
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Product::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}