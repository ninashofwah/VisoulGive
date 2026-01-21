<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('donasis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('kebutuhan_id')->constrained()->onDelete('cascade');
        
        $table->string('nama_pengirim');
        $table->string('nama_barang');
        $table->integer('jumlah');
        $table->enum('tipe_donasi', ['barang', 'dana']);
        
        // Lokasi
        $table->string('kota')->nullable();
        $table->text('alamat_penjemputan')->nullable();
        
        // Status & Tracking
        $table->string('status')->default('pending');
        $table->string('status_pengiriman')->default('pending');
        $table->string('tracking_status')->default('pending');
        
        // Bukti Foto
        $table->string('bukti_transfer')->nullable();
        $table->string('foto_penjemputan')->nullable();
        $table->string('foto_lembaga')->nullable();
        $table->string('foto_lokasi')->nullable();
        
        // Koordinat Kurir
        $table->decimal('lat_kurir', 11, 8)->nullable();
        $table->decimal('lng_kurir', 11, 8)->nullable();
        $table->string('nama_kurir')->nullable();

        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('donasis');
    }
};