<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'donatur', 'relawan'])->default('donatur')->after('password');
            $table->string('lembaga')->nullable()->after('role'); 
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom jika migration dibatalkan (rollback)
            $table->dropColumn(['role', 'lembaga']);
        });
    }
};