<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';
    protected $fillable = ['nama_pelanggan'];

    // Relasi: 1 pelanggan punya banyak transaksi servis
    public function transaksiServis()
    {
        return $this->hasMany(TransaksiServis::class);
    }
}
