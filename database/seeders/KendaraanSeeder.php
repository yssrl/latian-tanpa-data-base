<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Kendaraan;

class KendaraanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('kendaraan')->insert([
            ['nama_jenis' => 'Motor', 'created_at' => now(), 'updated_at' => now()],
            ['nama_jenis' => 'Mobil', 'created_at' => now(), 'updated_at' => now()],
            ['nama_jenis' => 'Truk', 'created_at' => now(), 'updated_at' => now()], 
            ['nama_jenis' => 'Bus', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
