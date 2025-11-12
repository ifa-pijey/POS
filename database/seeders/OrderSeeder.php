<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('orders')->insert([
            [
                'order_date' => Carbon::now(), // timestamp otomatis
                'order_number' => 'ORD-001',
                'customer_id' => 1, // contoh: Choi Soobin
                'cash_id' => 1, // kas utama
                'total_cost_before' => 720000,
                'percent_discount' => 0,
                'amount_discount' => 0,
                'input_payment' => 720000,
                'return_payment' => 0,
                'total_cost' => 720000,
                'status' => 'paid',
                'image' => null,
                'description' => 'Penjualan TXT Official Light Stick Ver.2',
                'type_payment' => 'cash',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'order_date' => Carbon::now(),
                'order_number' => 'ORD-002',
                'customer_id' => 2, // contoh: Yeonjun
                'cash_id' => 1,
                'total_cost_before' => 280000,
                'percent_discount' => 10,
                'amount_discount' => 28000,
                'input_payment' => 252000,
                'return_payment' => 0,
                'total_cost' => 252000,
                'status' => 'paid',
                'image' => null,
                'description' => 'Penjualan Album NewJeans 2nd EP',
                'type_payment' => 'cash',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
