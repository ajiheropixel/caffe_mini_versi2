<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Menu;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Pesanan::where('status', 'dibayar')->sum('total');
        $totalOrders = Pesanan::count();
        $totalMenus = Menu::count();
        $totalKasir = User::where('role', 'kasir')->count();
        
        return view('owner.dashboard', compact(
            'totalRevenue', 'totalOrders', 'totalMenus', 'totalKasir'
        ));
    }
}