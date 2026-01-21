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
        Schema::table('donasis', function (Blueprint $table) {
        if (!Schema::hasColumn('donasis', 'status_pengiriman')) {
            $table->string('status_pengiriman')->default('pending');
        }
        if (!Schema::hasColumn('donasis', 'tracking_status')) {
            $table->string('tracking_status')->default('pending');
        }
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donasis', function (Blueprint $table) {
            //
        });
    }
};
