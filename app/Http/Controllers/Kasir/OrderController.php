<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $pendingOrders = Pesanan::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('kasir.orders', compact('pendingOrders'));
    }
    
    public function updateStatus(Request $request, $kode)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode)->firstOrFail();
        $pesanan->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Status pesanan berhasil diupdate');
    }
}