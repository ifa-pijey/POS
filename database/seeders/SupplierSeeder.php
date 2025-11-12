<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('suppliers')->insert([
            [
                'name' => 'HYBE Merchandise Supplier',
                'email' => 'hybe_merch@example.com',
                'phone' => '081212345678',
                'address' => 'Seoul, South Korea',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Weverse Global Store',
                'email' => 'support@weverseshop.com',
                'phone' => '081234567899',
                'address' => 'Gangnam-gu, Seoul',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Kpop Album Distributor',
                'email' => 'albumdist@example.com',
                'phone' => '081333444555',
                'address' => 'Busan, South Korea',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
