<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('transactions')->insert([
            [
                'date' => Carbon::now(),
                'transaction_category_id' => 1, // Penjualan
                'cash_id' => 1, // ID kas utama
                'name' => 'Penjualan Produk TXT Lightstick',
                'amount' => 720000,
                'description' => 'Penerimaan uang dari hasil penjualan TXT Lightstick',
                'image' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'date' => Carbon::now(),
                'transaction_category_id' => 2, // Pembelian
                'cash_id' => 1,
                'name' => 'Pembelian Stok Album NewJeans',
                'amount' => 280000,
                'description' => 'Pengeluaran untuk membeli album NewJeans dari supplier',
                'image' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'date' => Carbon::now(),
                'transaction_category_id' => 3, // Gaji Karyawan
                'cash_id' => 1,
                'name' => 'Pembayaran Gaji Bulanan',
                'amount' => 2000000,
                'description' => 'Gaji bulanan karyawan toko',
                'image' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
