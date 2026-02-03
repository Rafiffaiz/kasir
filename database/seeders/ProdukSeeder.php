<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('produks')->insert([
            [
                'NamaProduk' => 'Produk A',
                'Harga'      => 10000,
                'Stok'       => 50,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'NamaProduk' => 'Produk B',
                'Harga'      => 15000,
                'Stok'       => 30,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
        ]);
    }
}
