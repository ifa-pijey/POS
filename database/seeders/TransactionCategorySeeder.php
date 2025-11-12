<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('transaction_categories')->insert([
            [
                'name' => 'Penjualan',
                'parent_type' => 'income',
                'description' => 'Pendapatan dari hasil penjualan barang',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pembelian',
                'parent_type' => 'expense',
                'description' => 'Pengeluaran untuk membeli barang dari supplier',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Gaji Karyawan',
                'parent_type' => 'expense',
                'description' => 'Biaya pengeluaran rutin untuk karyawan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Operasional',
                'parent_type' => 'expense',
                'description' => 'Biaya operasional seperti listrik, air, atau sewa tempat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pendapatan Lain',
                'parent_type' => 'income',
                'description' => 'Pendapatan tambahan di luar penjualan utama',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
