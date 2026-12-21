<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    // TODO: seed at least 5 items (used by the autograder).
    public function run(): void
    {
        //
        $items = [
    ['name' => 'Notebook', 'price' => 3.50, 'stock' => 20],
    ['name' => 'Pen', 'price' => 1.25, 'stock' => 100],
    ['name' => 'Eraser', 'price' => 0.50, 'stock' => 60],
    ['name' => 'Ruler', 'price' => 0.75, 'stock' => 40],
    ['name' => 'Backpack', 'price' => 12.00, 'stock' => 10],
];

foreach ($items as $item) {
    Item::create($item);
}
    }
}
