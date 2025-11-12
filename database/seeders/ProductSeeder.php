<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Contoh produk K-Pop store
        $products = [
            [
                'product_code' => 'TXT-LS-V2',
                'barcode' => '880000000001',
                'name' => 'TXT Official Light Stick Ver.2',
                'slug' => Str::slug('TXT Official Light Stick Ver.2'),
                'category_id' => DB::table('categories')->where('name', 'Lightstick')->value('id') ?? 2,
                'description' => 'Light stick resmi TXT versi terbaru dengan desain futuristik.',
                'image' => null,
                'status_active' => 1,
                'status_discount' => 0,
                'status_display' => 1,
                'note' => null,
                'position' => 0,
                'reminder' => 0,
                'link' => null,
                'expire_date' => null,
                'sold' => 0,
                'base_unit_id' => DB::table('units')->where('name', 'pcs')->value('id') ?? 1,
                'base_stock' => 30,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'product_code' => 'NEWJ-GU-WV',
                'barcode' => '880000000002',
                'name' => 'NewJeans 2nd EP "Get Up" (Weverse Album Ver.)',
                'slug' => Str::slug('NewJeans Get Up Weverse Album'),
                'category_id' => DB::table('categories')->where('name', 'Album')->value('id') ?? 1,
                'description' => 'Album mini kedua NewJeans versi Weverse dengan photocard random.',
                'image' => null,
                'status_active' => 1,
                'status_discount' => 0,
                'status_display' => 1,
                'note' => null,
                'position' => 0,
                'reminder' => 0,
                'link' => null,
                'expire_date' => null,
                'sold' => 0,
                'base_unit_id' => DB::table('units')->where('name', 'box')->value('id') ?? 4,
                'base_stock' => 50,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'product_code' => 'ENHP-HOOD-BLK',
                'barcode' => '880000000003',
                'name' => 'Enhypen Official Hoodie (Black Ver.)',
                'slug' => Str::slug('Enhypen Official Hoodie Black'),
                'category_id' => DB::table('categories')->where('name', 'Merchandise')->value('id') ?? 3,
                'description' => 'Hoodie resmi Enhypen warna hitam, ukuran oversize.',
                'image' => null,
                'status_active' => 1,
                'status_discount' => 0,
                'status_display' => 1,
                'note' => null,
                'position' => 0,
                'reminder' => 0,
                'link' => null,
                'expire_date' => null,
                'sold' => 0,
                'base_unit_id' => DB::table('units')->where('name', 'pcs')->value('id') ?? 1,
                'base_stock' => 20,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'product_code' => 'SVT-PC-PACK5',
                'barcode' => '880000000004',
                'name' => 'Seventeen "Heaven" Photocard Pack (Random 5 pcs)',
                'slug' => Str::slug('Seventeen Heaven Photocard Pack'),
                'category_id' => DB::table('categories')->where('name', 'Photocard')->value('id') ?? 4,
                'description' => 'Isi 5 photocard acak dari album terbaru Seventeen “Heaven”.',
                'image' => null,
                'status_active' => 1,
                'status_discount' => 0,
                'status_display' => 1,
                'note' => null,
                'position' => 0,
                'reminder' => 0,
                'link' => null,
                'expire_date' => null,
                'sold' => 0,
                'base_unit_id' => DB::table('units')->where('name', 'pack')->value('id') ?? 5,
                'base_stock' => 100,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'product_code' => 'SKZ-KEYRING',
                'barcode' => '880000000005',
                'name' => 'Stray Kids Official Keyring',
                'slug' => Str::slug('Stray Kids Official Keyring'),
                'category_id' => DB::table('categories')->where('name', 'Merchandise')->value('id') ?? 3,
                'description' => 'Gantungan kunci resmi Stray Kids dari tour "5-STAR".',
                'image' => null,
                'status_active' => 1,
                'status_discount' => 0,
                'status_display' => 1,
                'note' => null,
                'position' => 0,
                'reminder' => 0,
                'link' => null,
                'expire_date' => null,
                'sold' => 0,
                'base_unit_id' => DB::table('units')->where('name', 'pcs')->value('id') ?? 1,
                'base_stock' => 80,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        // insert products
        $productIds = [];
        foreach ($products as $p) {
            $productIds[] = DB::table('products')->insertGetId($p);
        }

        // insert product_units (price, purchase_cost, is_base)
        // harga contoh (rupiah)
        $productUnits = [
            // TXT Lightstick — pcs
            [
                'product_id' => $productIds[0],
                'unit_id' => DB::table('units')->where('name', 'pcs')->value('id') ?? 1,
                'conversion_factor' => 1,
                'purchase_price' => 580000,
                'cost_price' => 580000,
                'price_before_discount' => 720000,
                'is_base' => 1,
                'note' => null,
                'created_at' => $now,
                'updated_at' => $now
            ],
            // NewJeans Album — box
            [
                'product_id' => $productIds[1],
                'unit_id' => DB::table('units')->where('name', 'box')->value('id') ?? 4,
                'conversion_factor' => 1,
                'purchase_price' => 200000,
                'cost_price' => 200000,
                'price_before_discount' => 280000,
                'is_base' => 1,
                'note' => null,
                'created_at' => $now,
                'updated_at' => $now
            ],
            // Enhypen Hoodie — pcs
            [
                'product_id' => $productIds[2],
                'unit_id' => DB::table('units')->where('name', 'pcs')->value('id') ?? 1,
                'conversion_factor' => 1,
                'purchase_price' => 650000,
                'cost_price' => 650000,
                'price_before_discount' => 950000,
                'is_base' => 1,
                'note' => null,
                'created_at' => $now,
                'updated_at' => $now
            ],
            // Seventeen Photocard — pack
            [
                'product_id' => $productIds[3],
                'unit_id' => DB::table('units')->where('name', 'pack')->value('id') ?? 5,
                'conversion_factor' => 1,
                'purchase_price' => 120000,
                'cost_price' => 120000,
                'price_before_discount' => 180000,
                'is_base' => 1,
                'note' => null,
                'created_at' => $now,
                'updated_at' => $now
            ],
            // Stray Kids Keyring — pcs
            [
                'product_id' => $productIds[4],
                'unit_id' => DB::table('units')->where('name', 'pcs')->value('id') ?? 1,
                'conversion_factor' => 1,
                'purchase_price' => 70000,
                'cost_price' => 70000,
                'price_before_discount' => 120000,
                'is_base' => 1,
                'note' => null,
                'created_at' => $now,
                'updated_at' => $now
            ],
        ];

        DB::table('product_units')->insert($productUnits);
    }
}
