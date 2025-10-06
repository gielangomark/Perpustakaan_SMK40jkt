<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Dalam file ..._create_books_table.php
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('publisher')->nullable();
            $table->integer('year')->nullable();
            $table->string('category')->nullable();
            $table->text('sinopsis')->nullable();
            $table->string('image_path')->nullable(); // Path untuk menyimpan gambar sampul
            $table->enum('status', ['Tersedia', 'Dipinjam', 'Dipesan'])->default('Tersedia');
            $table->timestamps(); // otomatis membuat kolom created_at dan updated_at
        });
    }
};
