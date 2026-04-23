<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - CaffeMini</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-brown {
            background-color: #6F4E37;
        }
    </style>
</head>

<body class="bg-gray-100">

    @include('components.navbar')

    <div class="container mx-auto px-4 py-6 max-w-5xl">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold mb-6">📋 Riwayat Pesanan</h1>

            @if ($orders->count() > 0)
                <div class="space-y-4">
                    @foreach ($orders as $order)
                        <div class="border rounded-lg p-4 hover:shadow transition">
                            <div class="flex justify-between items-start flex-wrap gap-4">
                                <div>
                                    <p class="font-bold text-lg">{{ $order->kode_pesanan }}</p>
                                    <p class="text-gray-600 text-sm">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                                    <p class="text-sm mt-1">
                                        Tipe: {{ $order->tipe == 'dine_in' ? 'Dine In' : 'Take Away' }}
                                        @if ($order->meja)
                                            | Meja: {{ $order->meja }}
                                        @endif
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-brown text-xl">Rp
                                        {{ number_format($order->total, 0, ',', '.') }}</p>
                                    <p class="text-sm mt-1">
                                        <span
                                            class="px-2 py-1 rounded text-xs 
                                    {{ $order->status == 'dibayar'
                                        ? 'bg-green-200 text-green-800'
                                        : ($order->status == 'pending'
                                            ? 'bg-yellow-200 text-yellow-800'
                                            : 'bg-gray-200 text-gray-800') }}">
                                            {{ $order->status == 'dibayar' ? '✅ Dibayar' : ($order->status == 'pending' ? '⏳ Pending' : '📦 Selesai') }}
                                        </span>
                                    </p>
                                    @if ($order->status == 'dibayar')
                                        <a href="{{ route('nota', $order->kode_pesanan) }}" target="_blank"
                                            class="text-blue-600 text-sm hover:underline mt-2 inline-block">
                                            🧾 Lihat Nota
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <details class="mt-3">
                                <summary class="text-sm text-gray-500 cursor-pointer hover:text-brown">Detail Item
                                </summary>
                                <div class="mt-2 pl-4 border-l-2 border-brown">
                                    @foreach ($order->details as $detail)
                                        <div class="flex justify-between text-sm py-1">
                                            <span>{{ $detail->menu->nama }} x {{ $detail->jumlah }}</span>
                                            <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </details>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-6xl mb-4">📭</p>
                    <p class="text-gray-400 mb-4">Belum ada riwayat pesanan</p>
                    <a href="{{ url('/') }}"
                        class="inline-block bg-brown text-white px-6 py-2 rounded-lg hover:bg-opacity-90">
                        Mulai Pesan Sekarang
                    </a>
                </div>
            @endif
        </div>
    </div>
</body>

</html>
