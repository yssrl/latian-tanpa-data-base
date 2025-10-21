@extends('layouts.master')

@section('content')

<div class="container mt-5">
    <h2 class="text-center mb-4">EDIT DATA</h2>
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('transaksi_servis.update', ['transaksi_servis' => $transaksiServis->id]) }}" method="POST">
                @csrf
                @method('PUT')


                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" class="form-control" value="{{ $transaksiServis->pelanggan->nama_pelanggan }}" required>
                    </div>
                    
                    <div class="col-md-4">
                        <label>Keluhan</label>
                        <input type="text" name="keluhan" class="form-control" value="{{ $transaksiServis->keluhan }}" required>
                    </div>

                    <div class="col-md-4">
                        <label>Jenis Kendaraan</label>
                        <select name="kendaraan_id" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach($Kendaraan as $k)
                                <option value="{{ $k->id }}" {{ $transaksiServis->kendaraan_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_jenis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Status</label>
                        <select name="status" class="form-select" required>
                            <option value="menunggu" {{ $transaksiServis->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="dalam proses" {{ $transaksiServis->status == 'dalam proses' ? 'selected' : '' }}>Dalam Proses</option>
                            <option value="selesai" {{ $transaksiServis->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Biaya (Rp)</label>
                        <input type="number" name="biaya" class="form-control" value="{{ $transaksiServis->biaya }}">
                    </div>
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