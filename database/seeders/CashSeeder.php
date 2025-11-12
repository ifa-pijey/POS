<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CashSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cashes')->insert([
            [
                'name' => 'Kas Utama',
                'amount' => 1000000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kas Cadangan',
                'amount' => 500000,
                'created_at' =>  now(),
                'updated_at' =>  now(),
            ],
            [
                'name' => 'Kas Online (QRIS)',
                'amount' => 250000,
                'created_at' =>  now(),
                'updated_at' =>  now(),
            ],
        ]);
    }
}
