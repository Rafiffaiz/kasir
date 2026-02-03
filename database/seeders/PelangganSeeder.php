<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pelanggans')->insert([
            [
                'NamaPelanggan' => 'Andi',
                'Alamat'       => 'Jl. Merdeka No. 1',
                'NoTelepon'    => '081234567890',
            ],
            [
                'NamaPelanggan' => 'Budi',
                'Alamat'       => 'Jl. Sudirman No. 2',
                'NoTelepon'    => '082233445566',
            ],
        ]);
    }
}
