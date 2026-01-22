<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipePembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TipePembayaran::create(['nama' => 'Tiket Reguler','nama' => 'Tiket VIP','nama' => 'Tiket Early Bird']);
        TipePembayaran::create(['nama' => 'Tiket VIP']);
        TipePembayaran::create(['nama' => 'Tiket Early Bird']);
    }
}
