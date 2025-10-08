<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\ProductStock;

class SaleItemSeeder extends Seeder
{
    public function run(): void
    {
        $sales = Sale::all();
        $products = Product::all();

        foreach ($sales as $sale) {
            $selectedProducts = $products->random(rand(1, 4));

            $total = 0;

            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 5);
                $price = $product->price;
                $subtotal = $price * $quantity;

                // Create Sale Item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;

                // Update Product Stock
                $stock = ProductStock::where('branch_id', $sale->branch_id)
                    ->where('product_id', $product->id)
                    ->first();

                if ($stock) {
                    $stock->decrement('quantity', $quantity);
                }
            }

            // Update Sale total
            $sale->update(['total_amount' => $total]);
        }
    }
}
