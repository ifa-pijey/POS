<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductUnitSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('product_units')->insert([
            [
                'product_id' => 1,
                'unit_id' => 1,
                'conversion_factor' => 1,
                'purchase_price' => 280000,
                'cost_price' => 450000,
                'price_before_discount' => 520000,
                'is_base' => true,
                'note' => 'Satuan dasar produk',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_id' => 1,
                'unit_id' => 2,
                'conversion_factor' => 12,
                'purchase_price' => 380000,
                'cost_price' => 550000,
                'price_before_discount' => 680000,
                'is_base' => false,
                'note' => '1 dus = 12 pcs',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_id' => 2,
                'unit_id' => 1,
                'conversion_factor' => 1,
                'purchase_price' => 400000,
                'cost_price' => 600000,
                'price_before_discount' => 820000,
                'is_base' => true,
                'note' => 'Satuan dasar produk lain',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
