<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Budi Santoso', '081234567801', 'Jabodetabek', 'B 1234 AP'],
            ['Siti Rahma', '081234567802', 'Jawa Barat', 'D 5678 AP'],
            ['Andi Wijaya', '081234567803', 'Jawa Timur', 'L 9012 AP'],
        ] as [$nama, $telepon, $wilayah, $plat]) {
            Courier::firstOrCreate(['telepon' => $telepon], [
                'nama' => $nama,
                'wilayah' => $wilayah,
                'nomor_kendaraan' => $plat,
                'status' => 'Aktif',
            ]);
        }
    }
}