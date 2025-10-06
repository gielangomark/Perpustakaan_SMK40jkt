<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Modify the role column to have default value 'user'
            $table->string('role')->default('user')->change();
        });

        // Add a default penjaga user
        DB::table('users')->insert([
            'name' => 'Penjaga Perpustakaan',
            'email' => 'penjaga@perpus.test',
            'password' => bcrypt('password'),
            'role' => 'penjaga',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        DB::table('users')->where('role', 'penjaga')->delete();
        
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default(null)->change();
        });
    }
};