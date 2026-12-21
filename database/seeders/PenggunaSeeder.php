<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::updateOrCreate(
            ['email' => 'admin1@gmail.com'],
            [
                'nama' => 'odikrio1',
                'kata_sandi' => Hash::make('admin00001'),
                'peran' => 'admin',
                'status' => true,
            ]
        );
    }
}