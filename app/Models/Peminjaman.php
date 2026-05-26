<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'book_id',
        'nama_peminjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'alamat',
        'status',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * Relasi ke Book
     */
    public function book()
    {
        return $this->belongsTo(\App\Models\Buku::class, 'book_id');
    }
}