<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Album', 'description' => 'Album fisik K-Pop dari berbagai artis'],
            ['name' => 'Lightstick', 'description' => 'Official lightstick dari grup idol favoritmu'],
            ['name' => 'Merchandise', 'description' => 'Barang-barang resmi seperti hoodie, totebag, dan keychain'],
            ['name' => 'Photocard', 'description' => 'Koleksi photocard eksklusif dan random pack'],
            ['name' => 'Poster', 'description' => 'Poster official berbagai era dan comeback'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
