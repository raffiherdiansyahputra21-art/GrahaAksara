<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        // Try to populate categories from existing books table
        if (Schema::hasTable('books')) {
            $categories = DB::table('books')
                ->select('kategori')
                ->distinct()
                ->pluck('kategori')
                ->filter()
                ->values();

            foreach ($categories as $cat) {
                DB::table('kategoris')->updateOrInsert(
                    ['nama' => $cat],
                    ['nama' => $cat, 'created_at' => now(), 'updated_at' => now()]
                );
            }
        }

        // Fallback defaults if none were found
        $defaults = ['Fiksi', 'Non-Fiksi', 'Sejarah', 'Agama', 'Komik'];

        foreach ($defaults as $d) {
            DB::table('kategoris')->updateOrInsert(
                ['nama' => $d],
                ['nama' => $d, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
