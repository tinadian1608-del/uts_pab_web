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
        Schema::create('bouquets', function (Blueprint $table) {
            $table->id(); // kolom id otomatis primary key
            $table->string('name'); // nama bunga
            $table->decimal('price', 10, 2); // harga bunga
            $table->string('image'); // lokasi gambar disimpan
            $table->text('description')->nullable(); // deskripsi (boleh kosong)
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bouquets');
    }
};
