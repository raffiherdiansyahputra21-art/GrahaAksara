<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WhyFeatureSeeder extends Seeder
{
    public function run()
    {
        DB::table('why_features')->insert([
            [
                'title' => 'Koleksi Lengkap',
                'description' => 'Akses ribuan e-book dalam satu platform.',
                'image' => '/aset/1.png',
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Konten Terkurasi',
                'description' => 'Konten dipilih dengan kualitas terbaik.',
                'image' => '/aset/2.png',
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Akses Mudah',
                'description' => 'Bisa diakses kapan saja dan di mana saja.',
                'image' => '/aset/3.png',
                'order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
