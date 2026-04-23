<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Panel - CaffeMini</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-brown {
            background-color: #6F4E37;
        }

        .active-tab {
            border-bottom-width: 2px !important;
            border-color: #6F4E37 !important;
            color: #6F4E37 !important;
        }
    </style>
</head>

<body class="bg-gray-100">

    @include('components.navbar')

    <div class="container mx-auto px-4 py-6 max-w-6xl">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold mb-6">🧾 Panel Kasir</h1>

            <!-- Statistik -->
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-yellow-100 p-4 rounded-lg text-center">
                    <div class="text-3xl font-bold text-yellow-800">{{ $stats['pending'] }}</div>
                    <div class="text-sm">⏳ Pending</div>
                </div>
                <div class="bg-blue-100 p-4 rounded-lg text-center">
                    <div class="text-3xl font-bold text-blue-800">{{ $stats['dibayar'] }}</div>
                    <div class="text-sm">✅ Dibayar</div>
                </div>
                <div class="bg-green-100 p-4 rounded-lg text-center">
                    <div class="text-3xl font-bold text-green-800">{{ $stats['selesai'] }}</div>
                    <div class="text-sm">🎉 Selesai</div>
                </div>
            </div>

            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <!-- Tab Navigation -->
            <div class="border-b mb-4">
                <ul class="flex flex-wrap -mb-px">
                    <li class="mr-2">
                        <button onclick="showTab('pending')" id="tab-pending"
                            class="inline-block p-4 border-b-2 rounded-t-lg active-tab border-brown text-brown">
                            ⏳ Pending
                        </button>
                    </li>
                    <li class="mr-2">
                        <button onclick="showTab('dibayar')" id="tab-dibayar"
                            class="inline-block p-4 border-b-2 rounded-t-lg text-gray-500 border-transparent hover:text-gray-600">
                            ✅ Dibayar
                        </button>
                    </li>
                    <li class="mr-2">
                        <button onclick="showTab('selesai')" id="tab-selesai"
                            class="inline-block p-4 border-b-2 rounded-t-lg text-gray-500 border-transparent hover:text-gray-600">
                            🎉 Selesai
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Tab Pending -->
            <div id="pendingTab" class="tab-content">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3">Kode</th>
                                <th class="p-3">Total</th>
                                <th class="p-3">Tipe</th>
                                <th class="p-3">Tanggal</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingOrders as $order)
                                <tr class="border-t">
                                    <td class="p-3">{{ $order->kode_pesanan }}</td>
                                    <td class="p-3">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="p-3">{{ $order->tipe == 'dine_in' ? '🍽️ Dine In' : '🥡 Take Away' }}
                                    </td>
                                    <td class="p-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="p-3">
                                        <form action="{{ route('kasir.orders.update-status', $order->kode_pesanan) }}"
                                            method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="dibayar">
                                            <button type="submit"
                                                class="bg-green-500 text-white px-3 py-1 rounded text-sm">💰 Proses
                                                Bayar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-gray-400">Tidak ada pesanan pending
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Dibayar -->
            <div id="dibayarTab" class="tab-content hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3">Kode</th>
                                <th class="p-3">Total</th>
                                <th class="p-3">Tipe</th>
                                <th class="p-3">Tanggal</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paidOrders as $order)
                                <tr class="border-t">
                                    <td class="p-3">{{ $order->kode_pesanan }}</td>
                                    <td class="p-3">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="p-3">{{ $order->tipe == 'dine_in' ? '🍽️ Dine In' : '🥡 Take Away' }}
                                    </td>
                                    <td class="p-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="p-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('nota', $order->kode_pesanan) }}" target="_blank"
                                                class="bg-blue-500 text-white px-2 py-1 rounded text-sm">🧾 Cetak
                                                Nota</a>
                                            <form
                                                action="{{ route('kasir.orders.update-status', $order->kode_pesanan) }}"
                                                method="POST">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="status" value="selesai">
                                                <button type="submit"
                                                    class="bg-green-500 text-white px-2 py-1 rounded text-sm">✅
                                                    Selesai</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-gray-400">Tidak ada pesanan dibayar
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Selesai -->
            <div id="selesaiTab" class="tab-content hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3">Kode</th>
                                <th class="p-3">Total</th>
                                <th class="p-3">Tipe</th>
                                <th class="p-3">Tanggal</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($completedOrders as $order)
                                <tr class="border-t">
                                    <td class="p-3">{{ $order->kode_pesanan }}</td>
                                    <td class="p-3">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="p-3">
                                        {{ $order->tipe == 'dine_in' ? '🍽️ Dine In' : '🥡 Take Away' }}</td>
                                    <td class="p-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="p-3">
                                        <a href="{{ route('nota', $order->kode_pesanan) }}" target="_blank"
                                            class="bg-blue-500 text-white px-2 py-1 rounded text-sm">🧾 Lihat Nota</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-gray-400">Belum ada pesanan selesai
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tab) {
            document.getElementById('pendingTab').classList.add('hidden');
            document.getElementById('dibayarTab').classList.add('hidden');
            document.getElementById('selesaiTab').classList.add('hidden');
            document.getElementById(tab + 'Tab').classList.remove('hidden');

            const tabs = ['pending', 'dibayar', 'selesai'];
            tabs.forEach(t => {
                const btn = document.getElementById('tab-' + t);
                if (t === tab) {
                    btn.classList.add('active-tab', 'border-brown', 'text-brown');
                    btn.classList.remove('text-gray-500', 'border-transparent');
                } else {
                    btn.classList.remove('active-tab', 'border-brown', 'text-brown');
                    btn.classList.add('text-gray-500', 'border-transparent');
                }
            });
        }
    </script>
</body>

</html>
