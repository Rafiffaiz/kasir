<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DetailPenjualanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('detailpenjualans')->insert([
            [
                'PenjualanID'  => 1,
                'ProdukId'     => 1,
                'JumlahProduk'=> 2,
                'Subtotal'    => 20000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'PenjualanID'  => 1,
                'ProdukId'     => 2,
                'JumlahProduk'=> 1,
                'Subtotal'    => 15000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
