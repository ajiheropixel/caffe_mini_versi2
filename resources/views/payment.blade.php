<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pembayaran - CaffeMini</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="container mx-auto px-4 py-6 max-w-2xl">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-4">💰 Pembayaran</h1>
        <p>Kode Pesanan: <strong>{{ $pesanan->kode_pesanan }}</strong></p>
        <p>Total: <strong class="text-brown">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong></p>
        
        <form action="{{ route('payment.process') }}" method="POST" class="mt-6">
            @csrf
            <input type="hidden" name="kode" value="{{ $pesanan->kode_pesanan }}">
            <div class="mb-4">
                <label>Metode Pembayaran</label>
                <select name="metode" class="w-full border rounded p-2">
                    <option value="tunai">Tunai</option>
                    <option value="qris">QRIS</option>
                    <option value="debit">Debit</option>
                </select>
            </div>
            <div class="mb-4">
                <label>Jumlah Bayar</label>
                <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="w-full border rounded p-2" required>
            </div>
            <div id="kembalian_info" class="hidden mb-4 p-2 bg-green-100 rounded">Kembalian: Rp <span id="kembalian_text">0</span></div>
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded w-full">Bayar Sekarang</button>
        </form>
    </div>
</div>
<script>
    const total = {{ $pesanan->total }};
    document.getElementById('jumlah_bayar').addEventListener('input', function() {
        let bayar = parseInt(this.value) || 0;
        if(bayar >= total) {
            document.getElementById('kembalian_text').innerText = (bayar - total).toLocaleString();
            document.getElementById('kembalian_info').classList.remove('hidden');
        } else {
            document.getElementById('kembalian_info').classList.add('hidden');
        }
    });
</script>
</body>
</html>