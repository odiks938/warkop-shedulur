<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, kategori, harga, stok]
        $daftar = [
            ['Nasi Goreng', 'Makanan', 18000, 24],
            ['Mie Goreng', 'Makanan', 16000, 3],
            ['Ayam Geprek', 'Makanan', 22000, 18],
            ['Sate Ayam', 'Makanan', 25000, 12],
            ['Telur Dadar', 'Makanan', 7000, 0],
            ['Es Teh', 'Minuman', 5000, 50],
            ['Kopi Susu', 'Minuman', 15000, 20],
            ['Es Jeruk', 'Minuman', 8000, 35],
            ['Jus Alpukat', 'Minuman', 14000, 15],
            ['Air Mineral', 'Minuman', 4000, 60],
            ['Keripik', 'Camilan', 8000, 22],
            ['Roti Bakar', 'Camilan', 12000, 4],
        ];

        foreach ($daftar as $index => [$nama, $kategori, $harga, $stok]) {
            $kode = 'BRG-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);

            Barang::updateOrCreate(
                ['nama' => $nama],
                [
                    'kode' => $kode,
                    'kategori' => $kategori,
                    'harga' => $harga,
                    'stok' => $stok,
                ]
            );
        }
    }
}