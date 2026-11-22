<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'code' => 'BRG-001',
                'name' => 'Beras Pandan Wangi 5kg',
                'price' => 75000,
                'stock' => 12,
            ],
            [
                'code' => 'BRG-002',
                'name' => 'Minyak Goreng Sania 2L',
                'price' => 36000,
                'stock' => 8,
            ],
            [
                'code' => 'BRG-003',
                'name' => 'Gula Pasir Gulaku 1kg',
                'price' => 18000,
                'stock' => 15,
            ],
            [
                'code' => 'BRG-004',
                'name' => 'Telur Ayam 1kg',
                'price' => 28000,
                'stock' => 3, // Stok menipis (< 5)
            ],
            [
                'code' => 'BRG-005',
                'name' => 'Indomie Goreng Original',
                'price' => 3500,
                'stock' => 45,
            ],
            [
                'code' => 'BRG-006',
                'name' => 'Kecap Manis Bango 520ml',
                'price' => 24000,
                'stock' => 2, // Stok menipis (< 5)
            ],
            [
                'code' => 'BRG-007',
                'name' => 'Susu Kental Manis Frisian Flag 370g',
                'price' => 12500,
                'stock' => 18,
            ],
            [
                'code' => 'BRG-008',
                'name' => 'Kopi Kapal Api Spesial Mix 10s',
                'price' => 15000,
                'stock' => 4, // Stok menipis (< 5)
            ],
            [
                'code' => 'BRG-009',
                'name' => 'Teh Celup Sariwangi 30s',
                'price' => 7000,
                'stock' => 20,
            ],
            [
                'code' => 'BRG-010',
                'name' => 'Sabun Cuci Piring Sunlight 650ml',
                'price' => 14000,
                'stock' => 10,
            ],
            [
                'code' => 'BRG-011',
                'name' => 'Deterjen Rinso Molto 770g',
                'price' => 21000,
                'stock' => 7,
            ],
            [
                'code' => 'BRG-012',
                'name' => 'Air Mineral Aqua 600ml',
                'price' => 3500,
                'stock' => 30,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['code' => $product['code']],
                $product
            );
        }
    }
}
