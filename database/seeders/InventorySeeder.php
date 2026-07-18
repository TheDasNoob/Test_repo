<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Laptop ASUS',
                'sku' => 'LT-001',
                'quantity' => 10,
                'price' => 12000000,
                'status' => 'Ready',
            ],
            [
                'name' => 'Monitor Dell',
                'sku' => 'MN-002',
                'quantity' => 6,
                'price' => 3500000,
                'status' => 'Ready',
            ],
            [
                'name' => 'Keyboard Logitech',
                'sku' => 'KB-003',
                'quantity' => 15,
                'price' => 450000,
                'status' => 'Low Stock',
            ],
        ];

        foreach ($items as $item) {
            InventoryItem::updateOrCreate(
                ['sku' => $item['sku']],
                $item
            );
        }
    }
}
