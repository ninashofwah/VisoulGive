<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bencana',
        'lokasi',
        'tingkat_genting',
        'deskripsi',
        'gambar',
    ];

    public function kebutuhans()
    {
        return $this->hasMany(Kebutuhan::class);
    }
}