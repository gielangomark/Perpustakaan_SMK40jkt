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
    Schema::create('book_loans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Terhubung ke tabel users
        $table->foreignId('book_id')->constrained()->onDelete('cascade'); // Terhubung ke tabel books
        $table->timestamp('borrowed_at'); // Tanggal saat buku dipinjam
        $table->timestamp('returned_at')->nullable(); // Tanggal kembali (bisa kosong)
        $table->enum('status', ['DIPINJAM', 'DIKEMBALIKAN'])->default('DIPINJAM');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_loans');
    }
};
