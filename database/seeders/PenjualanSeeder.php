<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('penjualans')->insert([
            [
                'TanggalPenjualan' => '2026-01-21',
                'TotalHarga'      => 150000,
                'PelangganID'     => 1,
            ],
        ]);
    }
}
