<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::insert([
            [
                'name' => 'Main Branch',
                'address' => 'Downtown City Center',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'North Branch',
                'address' => 'North Avenue, Metro City',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'East Branch',
                'address' => 'Sunrise Blvd., Eastside',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
