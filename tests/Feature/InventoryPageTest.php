<?php

use App\Models\InventoryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows inventory items on the inventory page', function () {
    InventoryItem::create([
        'name' => 'Laptop ASUS',
        'sku' => 'LT-001',
        'quantity' => 10,
        'price' => 12000000,
        'status' => 'Ready',
    ]);

    $response = $this->get('/inventory');

    $response->assertStatus(200);
    $response->assertSee('Inventory');
    $response->assertSee('Laptop ASUS');
    $response->assertSee('LT-001');
});
