<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.50, 'stock' => 100],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 250],
            ['name' => 'Backpack', 'price' => 24.99, 'stock' => 40],
            ['name' => 'Highlighter', 'price' => 2.10, 'stock' => 180],
            ['name' => 'Calculator', 'price' => 15.75, 'stock' => 60],
            ['name' => 'Desk Lamp', 'price' => 19.90, 'stock' => 25],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
