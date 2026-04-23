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
        
        $paidOrders = Pesanan::where('status', 'dibayar')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $completedOrders = Pesanan::where('status', 'selesai')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        $stats = [
            'pending' => $pendingOrders->count(),
            'dibayar' => $paidOrders->count(),
            'selesai' => $completedOrders->count(),
        ];
        
        return view('kasir.orders', compact('pendingOrders', 'paidOrders', 'completedOrders', 'stats'));
    }
    
    public function updateStatus(Request $request, $kode)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode)->firstOrFail();
        $oldStatus = $pesanan->status;
        $newStatus = $request->status;
        
        $pesanan->update([
            'status' => $newStatus,
            'completed_at' => $newStatus == 'selesai' ? now() : $pesanan->completed_at
        ]);
        
        $statusMessages = [
            'pending' => '⏳ Pending',
            'dibayar' => '✅ Dibayar',
            'selesai' => '🎉 Selesai'
        ];
        
        return redirect()->back()->with('success', 
            "Status pesanan {$pesanan->kode_pesanan} diubah dari {$statusMessages[$oldStatus]} menjadi {$statusMessages[$newStatus]}"
        );
    }
}