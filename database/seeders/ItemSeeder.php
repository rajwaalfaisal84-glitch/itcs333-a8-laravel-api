<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Notebook', 'price' => 3.50, 'stock' => 30],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 50],
            ['name' => 'Eraser', 'price' => 0.75, 'stock' => 40],
            ['name' => 'Ruler', 'price' => 1.50, 'stock' => 20],
            ['name' => 'Folder', 'price' => 2.25, 'stock' => 15],
        ] as $attributes) {
            Item::firstOrCreate(['name' => $attributes['name']], $attributes);
        }
    }
}
