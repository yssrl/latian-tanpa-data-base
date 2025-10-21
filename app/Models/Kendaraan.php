<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    protected $table = 'kendaraan';
    protected $fillable = ['nama_jenis'];

    // Relasi: 1 jenis kendaraan punya banyak transaksi servis
    public function transaksiServis()
    {
        return $this->hasMany(TransaksiServis::class);
    }
}
