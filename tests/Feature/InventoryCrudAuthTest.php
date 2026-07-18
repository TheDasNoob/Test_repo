<?php

use Illuminate\Support\Facades\DB;

it('redirects guests to login page', function () {
    $response = $this->get('/inventory');

    $response->assertRedirect('/login');
});

it('allows login with default credentials and shows inventory data', function () {
    $response = $this->post('/login', [
        'id' => 'admin',
        'password' => 'admin123',
    ]);

    $response->assertRedirect('/inventory');

    $this->get('/inventory')
        ->assertStatus(200)
        ->assertSee('Inventory');
});

it('can create a new inventory record', function () {
    $this->withSession(['auth_user' => 'admin'])->post('/login', [
        'id' => 'admin',
        'password' => 'admin123',
    ]);

    $sn = 'TEST-' . uniqid();

    $response = $this->post('/inventory', [
        'nama_alat' => 'Test Alat',
        'merk' => 'Test Merk',
        'tipe' => 'TM-1',
        'SN' => $sn,
        'kategori_id' => 1,
        'lokasi_id' => 1,
        'supplier_id' => 1,
        'tahun_pembelian' => 2026,
        'harga' => 1000000,
        'kondisi' => 'Baik',
        'status' => 'Tersedia',
    ]);

    $response->assertRedirect('/inventory');
    $this->assertDatabaseHas('data_alat', ['SN' => $sn]);
});
