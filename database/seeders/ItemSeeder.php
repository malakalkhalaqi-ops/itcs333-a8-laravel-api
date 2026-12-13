<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook',    'price' => 3.50,  'stock' => 100],
            ['name' => 'Pen',         'price' => 1.25,  'stock' => 250],
            ['name' => 'Backpack',    'price' => 24.99, 'stock' => 40],
            ['name' => 'Calculator',  'price' => 12.00, 'stock' => 60],
            ['name' => 'Highlighter', 'price' => 2.10,  'stock' => 180],
            ['name' => 'Stapler',     'price' => 6.75,  'stock' => 35],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}