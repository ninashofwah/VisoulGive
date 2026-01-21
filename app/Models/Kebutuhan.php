<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kebutuhan extends Model
{
    protected $guarded = [];

    public function user() {
    return $this->belongsTo(User::class);
}

    // Relasi balik ke Campaign
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    // Relasi ke Donasi
    public function donasis()
    {
        return $this->hasMany(Donasi::class);
    }
}