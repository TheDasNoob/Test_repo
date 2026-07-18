<?php

namespace Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->setupInventoryTestDatabase();
    }

    protected function setupInventoryTestDatabase(): void
    {
        if (! Schema::hasTable('kategori_alat')) {
            Schema::create('kategori_alat', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kategori');
                $table->text('deskripsi')->nullable();
            });

            DB::table('kategori_alat')->insert([
                ['id' => 1, 'nama_kategori' => 'Bedah', 'deskripsi' => 'Peralatan bedah'],
                ['id' => 2, 'nama_kategori' => 'Diagnostik', 'deskripsi' => 'Peralatan diagnostik'],
            ]);
        }

        if (! Schema::hasTable('lokasi_penyimpanan')) {
            Schema::create('lokasi_penyimpanan', function (Blueprint $table) {
                $table->id();
                $table->string('nama_ruangan');
                $table->string('gedung')->nullable();
                $table->string('lantai')->nullable();
                $table->text('keterangan')->nullable();
            });

            DB::table('lokasi_penyimpanan')->insert([
                ['id' => 1, 'nama_ruangan' => 'Ruang Operasi', 'gedung' => 'A', 'lantai' => '1'],
                ['id' => 2, 'nama_ruangan' => 'Ruang Rawat', 'gedung' => 'B', 'lantai' => '2'],
            ]);
        }

        if (! Schema::hasTable('supplier')) {
            Schema::create('supplier', function (Blueprint $table) {
                $table->id();
                $table->string('nama_supplier');
                $table->text('alamat')->nullable();
                $table->string('no_telp')->nullable();
                $table->string('email')->nullable();
                $table->string('kontak_person')->nullable();
            });

            DB::table('supplier')->insert([
                ['id' => 1, 'nama_supplier' => 'PT Medical Indo', 'alamat' => 'Jakarta', 'no_telp' => '021-1111'],
                ['id' => 2, 'nama_supplier' => 'CV HealthTech', 'alamat' => 'Surabaya', 'no_telp' => '031-2222'],
            ]);
        }

        if (! Schema::hasTable('inventory_items')) {
            Schema::create('inventory_items', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('sku')->unique();
                $table->integer('quantity')->default(0);
                $table->bigInteger('price')->default(0);
                $table->string('status')->default('Ready');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('data_alat')) {
            Schema::create('data_alat', function (Blueprint $table) {
                $table->id();
                $table->string('nama_alat');
                $table->string('merk');
                $table->string('tipe')->nullable();
                $table->string('SN')->unique();
                $table->unsignedInteger('kategori_id')->nullable();
                $table->unsignedInteger('lokasi_id')->nullable();
                $table->unsignedInteger('supplier_id')->nullable();
                $table->year('tahun_pembelian')->nullable();
                $table->decimal('harga', 15, 2)->nullable();
                $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Tidak Berfungsi'])->default('Baik');
                $table->enum('status', ['Tersedia', 'Dipinjam', 'Maintenance', 'Hilang'])->default('Tersedia');
            });

            DB::table('data_alat')->insert([
                ['id' => 1, 'nama_alat' => 'RF Cutter', 'merk' => 'Dr.Oppel', 'tipe' => 'ST-501', 'SN' => 'DOPL-24I-033', 'kategori_id' => 1, 'lokasi_id' => 1, 'supplier_id' => 1, 'tahun_pembelian' => 2024, 'harga' => 45000000.00, 'kondisi' => 'Baik', 'status' => 'Tersedia'],
            ]);
        }

        if (! Schema::hasTable('user')) {
            Schema::create('user', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('role');
                $table->string('departemen')->nullable();
                $table->string('no_telp')->nullable();
            });

            DB::table('user')->insert([
                ['id' => 1, 'nama' => 'Admin System', 'email' => 'admin@hospital.com', 'password' => 'secret', 'role' => 'Admin', 'departemen' => 'IT', 'no_telp' => '081234567890'],
            ]);
        }

        if (! Schema::hasTable('maintenance')) {
            Schema::create('maintenance', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('alat_id');
                $table->date('tgl_maintenance');
                $table->string('jenis_maintenance');
                $table->string('teknisi')->nullable();
                $table->decimal('biaya', 15, 2)->nullable();
                $table->text('hasil')->nullable();
                $table->date('tgl_selesai')->nullable();
            });
        }

        if (! Schema::hasTable('peminjaman')) {
            Schema::create('peminjaman', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('alat_id');
                $table->unsignedInteger('user_id');
                $table->date('tgl_pinjam');
                $table->date('tgl_kembali_rencana');
                $table->date('tgl_kembali_aktual')->nullable();
                $table->string('status')->default('Dipinjam');
                $table->string('keperluan')->nullable();
                $table->text('keterangan')->nullable();
            });
        }
    }
}
