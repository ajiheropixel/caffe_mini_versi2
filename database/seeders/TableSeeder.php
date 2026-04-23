<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;
use Illuminate\Support\Str;

class TableSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 5; $i++) {
            Table::create([
                'nomor_meja' => 'Meja ' . $i,
                'kapasitas' => 4,
                'qr_token' => (string) Str::uuid(),
                'status' => 'available'
            ]);
        }
    }
}