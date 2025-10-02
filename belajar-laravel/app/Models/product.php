<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    // Inisialisasi model untuk tabel 'tb_products'
    protected $table = 'tb_products';

    // Insialisasi primary key tabel
    protected $primaryKey = 'id_products'; // Primary key tabel

    // Data apa saja yang boleh diisi
    protected $fillable = [
        'nama_products',
        'deskripsi_products',
        'harga_products',
        'stok_products',
        'kategori_id'
    ];

    // Data apa saja yang tidak boleh diisi
    protected $guarded = [
        'id_products'
    ];
}
