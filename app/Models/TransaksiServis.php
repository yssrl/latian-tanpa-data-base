<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiServis extends Model
{
    use HasFactory;

    protected $table = 'transaksi_servis';
    protected $fillable = ['pelanggan_id', 'kendaraan_id', 'keluhan', 'tanggal_servis', 'status', 'biaya'];

    // Relasi ke pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    // Relasi ke jenis kendaraan
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }
}
