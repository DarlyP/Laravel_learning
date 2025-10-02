<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Query menambahkan data ke tabel products

        DB::table('tb_products')->insert([
        [
            'nama_products' => 'Smart TV Samsung 24 Inch',
            'harga_products' => 4000000,
            'deskripsi_products' => 'Deskripsi Produk A',
            'kategori_id' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'nama_products' => 'Lenovo Legion 5',
            'harga_products' => 13000000,
            'deskripsi_products' => 'Deskripsi Produk B',
            'kategori_id' => 2,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'nama_products' => 'iPhone 13 Pro Max',
            'harga_products' => 20000000,
            'deskripsi_products' => 'Deskripsi Produk C',
            'kategori_id' => 3,
            'created_at' => now(),
            'updated_at' => now()
        ]
        ]);
    }
}
