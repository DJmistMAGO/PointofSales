<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert(
            [
                [
                    'name' => 'Coca-Cola 1L',
                    'barcode' => '123456789012',
                    'price' => 45.00,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'name' => 'Lucky Me Pancit Canton',
                    'barcode' => '234567890123',
                    'price' => 17.50,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'name' => 'Oreo Cookies',
                    'barcode' => '345678901234',
                    'price' => 39.00,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'name' => 'Milo Sachet',
                    'barcode' => '456789012345',
                    'price' => 12.00,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'name' => 'Bear Brand 150g',
                    'barcode' => '567890123456',
                    'price' => 55.00,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
        ]);
    }
}
