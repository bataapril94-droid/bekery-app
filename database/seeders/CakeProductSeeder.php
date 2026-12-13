<?php

namespace Database\Seeders;

use App\Models\CakeProduct;
use Illuminate\Database\Seeder;

class CakeProductSeeder extends Seeder
{
    public function run(): void
    {
        $cakes = [
            ['cake_flavor' => 'Classic Chocolate Cake', 'cake_size' => '8 inches', 'base_price' => 1800],
            ['cake_flavor' => 'Strawberry Cheesecake', 'cake_size' => '8 inches', 'base_price' => 2200],
            ['cake_flavor' => 'Vanilla Buttercream', 'cake_size' => '10 inches', 'base_price' => 2800],
            ['cake_flavor' => 'Chocolate Drip Cake', 'cake_size' => '9 inches', 'base_price' => 2400],
        ];

        foreach ($cakes as $cake) {
            CakeProduct::firstOrCreate(
                [
                    'cake_flavor' => $cake['cake_flavor'],
                    'cake_size' => $cake['cake_size'],
                ],
                ['base_price' => $cake['base_price']]
            );
        }
    }
}
