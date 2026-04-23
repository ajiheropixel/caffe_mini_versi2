<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;

class NotaController extends Controller
{
    public function show($kode)
    {
        $pesanan = Pesanan::with(['details.menu', 'pembayaran'])
            ->where('kode_pesanan', $kode)
            ->firstOrFail();
            
        return view('nota', compact('pesanan'));
    }
}