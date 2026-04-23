<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Panel - CaffeMini</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>.bg-brown { background-color: #6F4E37; }</style>
</head>
<body class="bg-gray-100">

<nav class="bg-brown text-white p-4 shadow-md">
    <div class="container mx-auto flex justify-between">
        <h1 class="text-xl font-bold">☕ CaffeMini Kasir</h1>
        <div>
            <span>{{ Auth::user()->name }}</span>
            <a href="{{ url('/') }}" class="ml-4 hover:underline">Home</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="ml-4 hover:underline">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
        </div>
    </div>
</nav>

<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Daftar Pesanan Pending</h1>
    
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif
    
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr><th class="p-3">Kode</th><th class="p-3">Total</th><th class="p-3">Tanggal</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($pendingOrders as $order)
                <tr class="border-t">
                    <td class="p-3">{{ $order->kode_pesanan }}</td>
                    <td class="p-3">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="p-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3">
                        <form action="{{ route('kasir.orders.update-status', $order->kode_pesanan) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="dibayar">
                            <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded">Proses Bayar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="p-8 text-center text-gray-400">Tidak ada pesanan pending</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>