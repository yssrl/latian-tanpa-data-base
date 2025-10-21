@extends('layouts.master')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">BENGKEL OTOMOTIF</h2>

    <div class="mb-3 text-end">
        <a href="{{ route('transaksi_servis.create') }}" class="btn btn-primary">+ Tambah Transaksi</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Jenis Kendaraan</th>
                <th>Keluhan</th>
                <th>Status</th>
                <th>Biaya</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksiServis as $index => $ts)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $ts->pelanggan->nama_pelanggan }}</td>
                    <td>{{ $ts->kendaraan->nama_jenis }}</td>
                    <td>{{ $ts->keluhan }}</td>
                    <td><span class="badge bg-info">{{ $ts->status }}</span></td>
                    <td>Rp {{ number_format($ts->biaya, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('transaksi_servis.edit', $ts->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('transaksi_servis.destroy', $ts->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
