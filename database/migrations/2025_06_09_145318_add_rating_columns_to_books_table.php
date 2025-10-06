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
    Schema::table('books', function (Blueprint $table) {
        // Kolom untuk menyimpan rating rata-rata (bisa desimal, misal 4.5)
        $table->decimal('average_rating', 2, 1)->default(0);
        // Kolom untuk menghitung berapa banyak ulasan yang sudah masuk
        $table->integer('reviews_count')->default(0);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            //
        });
    }
};
