<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\Branch;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();

        foreach ($branches as $branch) {
            for ($i = 0; $i < 10; $i++) {
                Sale::create([
                    'branch_id' => $branch->id,
                    'total_amount' => 0, // will be updated after SaleItems are inserted
                    'payment_method' => ['Cash', 'Card', 'GCash'][array_rand(['Cash', 'Card', 'GCash'])],
                    'created_at' => now()->subDays(rand(0, 30)),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
