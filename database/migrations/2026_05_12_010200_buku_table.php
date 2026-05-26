<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            // Data buku
            $table->string('judul');
            $table->string('penulis');
            $table->string('penerbit')->nullable();
            $table->year('tahun_terbit')->nullable();

            // Kategori & identitas
            $table->string('kategori')->nullable();
            $table->string('isbn')->unique()->nullable();

            // Stok perpustakaan
            $table->integer('stok')->default(0);

            // Deskripsi & cover
            $table->text('deskripsi')->nullable();
            $table->string('cover')->nullable();

            // Status buku (opsional modern feature)
            $table->enum('status', ['tersedia', 'dipinjam'])->default('tersedia');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};