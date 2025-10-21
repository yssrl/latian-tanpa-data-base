<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Kendaraan;
use App\Models\TransaksiServis;

class TransaksiServisController extends Controller
{
    // Menampilkan daftar transaksi servis
    public function index()
    {
        $transaksiServis = TransaksiServis::with('pelanggan', 'Kendaraan')->get();
        return view('index', compact('transaksiServis'));
    }

    // Form tambah transaksi servis
    public function create()
    {
        $Kendaraan = Kendaraan::all();
        return view('create', compact('Kendaraan'));
    }

    // Simpan transaksi servis baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'kendaraan_id' => 'required|exists:kendaraan,id',
            'keluhan' => 'required|string|max:255',
        ]);

        // Buat atau ambil pelanggan berdasarkan nama
        $pelanggan = Pelanggan::firstOrCreate(
            ['nama_pelanggan' => $request->nama_pelanggan],
            ['telepon' => $request->telepon ?? null]
        );

        // Simpan transaksi servis
        TransaksiServis::create([
            'pelanggan_id' => $pelanggan->id,
            'kendaraan_id' => $request->kendaraan_id,
            'keluhan' => $request->keluhan,
            'status' => 'menunggu',
            'tanggal_servis' => now(),
            'biaya' => $request->biaya ?? 0,
        ]);

        return redirect()->route('transaksi_servis.index')->with('success', 'Transaksi servis berhasil ditambahkan.');
    }

    // Edit transaksi (ubah status/biaya/keluhan)
    public function edit(TransaksiServis $transaksiServis)
    {
        $Kendaraan = Kendaraan::all();
        return view('edit', compact('transaksiServis', 'Kendaraan'));
    }

    // Update transaksi
    public function update(Request $request, TransaksiServis $transaksiServis)
    {
        $request->validate([
            'kendaraan_id' => 'required|exists:kendaraan,id',
            'keluhan' => 'required|string|max:255',
            'status' => 'required|string|max:20',
            'biaya' => 'nullable|numeric|min:0',
        ]);

        $transaksiServis->update([
            'kendaraan_id' => $request->kendaraan_id,
            'keluhan' => $request->keluhan,
            'status' => $request->status,
            'biaya' => $request->biaya ?? $transaksiServis->biaya,
        ]);

        return redirect()->route('transaksi_servis.index')->with('success', 'Transaksi servis berhasil diperbarui.');
    }

    // Hapus transaksi
    public function destroy(TransaksiServis $transaksiServis)
    {
        $transaksiServis->delete();
        return redirect()->route('transaksi_servis.index')->with('success', 'Transaksi servis berhasil dihapus.');
    }
}
