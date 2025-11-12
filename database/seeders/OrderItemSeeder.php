<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('order_items')->insert([
            [
                'order_id' => 1, // ORD-001
                'product_id' => 1, // TXT Light Stick
                'quantity' => 1,
                'order_price' => 720000,
                'total_price' => 720000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'order_id' => 2, // ORD-002
                'product_id' => 2, // Album NewJeans
                'quantity' => 1,
                'order_price' => 280000,
                'total_price' => 280000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
