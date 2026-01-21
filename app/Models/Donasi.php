<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'kebutuhan_id', 
        'nama_pengirim', 
        'nama_barang', 
        'jumlah', 
        'tipe_donasi', 
        'berat', 
        'kota', 
        'alamat_penjemputan', 
        'metode_pembayaran', 
        'bukti_transfer', 
        'status_pengiriman', 
        'foto_pickup', 
        'foto_warehouse', 
        'foto_delivered', 
        'tracking_status', 
        'status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function kebutuhan() {
        return $this->belongsTo(Kebutuhan::class);
    }
}