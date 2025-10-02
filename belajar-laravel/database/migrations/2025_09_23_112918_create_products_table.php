<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Syntax untuk membuat tabel products
        Schema::create('tb_products', function (Blueprint $table) {
            $table->id('id_products');
            $table->string('nama_products', 100); // Default 255
            $table->integer('harga_products');
            $table->text('deskripsi_products');
            $table->integer('kategori_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
