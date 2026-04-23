@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">📊 Dashboard Admin</h1>
        <div class="text-sm text-gray-500">{{ now()->format('d F Y H:i') }}</div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-blue-100 p-4 rounded-lg text-center">
            <div class="text-3xl font-bold text-blue-800">{{ $totalOrders }}</div>
            <div class="text-gray-600">Total Pesanan</div>
        </div>
        <div class="bg-green-100 p-4 rounded-lg text-center">
            <div class="text-3xl font-bold text-green-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="text-gray-600">Total Pendapatan</div>
        </div>
        <div class="bg-yellow-100 p-4 rounded-lg text-center">
            <div class="text-3xl font-bold text-yellow-800">{{ $totalMenus }}</div>
            <div class="text-gray-600">Menu Tersedia</div>
        </div>
        <div class="bg-purple-100 p-4 rounded-lg text-center">
            <div class="text-3xl font-bold text-purple-800">{{ $totalTables }}</div>
            <div class="text-gray-600">Total Meja</div>
        </div>
    </div>

    <div class="border-t pt-4">
        <h2 class="font-bold mb-4">📋 Pesanan Terbaru</h2>
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2">Kode</th>
                    <th class="p-2">Total</th>
                    <th class="p-2">Status</th>
                    <th class="p-2">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentOrders as $order)
                    <tr class="border-t">
                        <td class="p-2">{{ $order->kode_pesanan }}</td>
                        <td class="p-2">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="p-2">{{ $order->status }}</td>
                        <td class="p-2">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="{{ route('admin.menu.index') }}"
            class="bg-blue-600 text-white p-4 rounded-lg text-center hover:bg-blue-700 transition">
            🍽️ Kelola Menu
        </a>
        <a href="{{ route('admin.tables.index') }}"
            class="bg-green-600 text-white p-4 rounded-lg text-center hover:bg-green-700 transition">
            🪑 Kelola Meja
        </a>
    </div>
@endsection
