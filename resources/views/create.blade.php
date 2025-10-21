@extends('layouts.master')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">TAMBAH DATA</h2>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('transaksi_servis.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" class="form-control" required>
                    </div>
                    
                    <div class="col-md-4">
                        <label>Keluhan</label>
                        <input type="text" name="keluhan" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label>Jenis Kendaraan</label>
                        <select name="kendaraan_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($Kendaraan as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="mb-3">
                    <label>Biaya (Rp)</label>
                    <input type="number" name="biaya" class="form-control" placeholder="Opsional, bisa diisi nanti">
                </div>

                <div class="text-end">
                    <a href="{{ route('transaksi_servis.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
