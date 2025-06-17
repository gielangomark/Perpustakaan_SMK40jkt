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
    Schema::table('book_loans', function (Blueprint $table) {
        // Tanggal buku seharusnya dikembalikan
        $table->date('due_date')->after('borrowed_at'); 
        // Kolom untuk menyimpan jumlah denda
        $table->integer('fine_amount')->default(0)->after('status');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('book_loans', function (Blueprint $table) {
            //
        });
    }
};
