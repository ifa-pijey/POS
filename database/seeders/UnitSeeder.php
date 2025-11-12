<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('units')->insert([
            ['name' => 'pcs'],
            ['name' => 'set'],
            ['name' => 'bundle'],
            ['name' => 'box'],
            ['name' => 'pack'],
        ]);
    }
}
