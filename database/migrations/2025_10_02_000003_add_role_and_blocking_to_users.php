<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'penjaga', 'user'])->default('user')->after('is_admin');
            $table->boolean('is_blocked')->default(false)->after('remember_token');
            $table->string('blocked_reason')->nullable()->after('is_blocked');
            $table->timestamp('blocked_until')->nullable()->after('blocked_reason');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_blocked', 'blocked_reason', 'blocked_until']);
        });
    }
};