<?php

use App\Http\Controllers\TransaksiServisController;

Route::get('/', function () {
    return redirect()->route('transaksi_servis.index');
});

Route::resource('transaksi_servis', TransaksiServisController::class)->parameters(['transaksi_servis' => 'transaksi_servis']);
