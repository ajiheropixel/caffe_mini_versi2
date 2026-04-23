<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota - CaffeMini</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        @media print {
            body * { visibility: hidden; }
            #nota, #nota * { visibility: visible; }
            #nota { position: absolute; left: 0; top: 0; width: 58mm; padding: 3mm; font-family: monospace; font-size: 10pt; }
            .no-print { display: none; }
        }
        .nota-paper { width: 58mm; margin: 0 auto; background: white; font-family: monospace; font-size: 11px; padding: 10px; }
    </style>
</head>
<body class="bg-gray-100">
<div class="container mx-auto px-4 py-6 max-w-md">
    <div class="flex gap-3 mb-4 no-print">
        <button onclick="downloadNota()" class="bg-blue-600 text-white p-3 rounded-lg flex-1">📥 Download PNG</button>
        <button onclick="window.print()" class="bg-green-600 text-white p-3 rounded-lg flex-1">🖨️ Print</button>
        <a href="/" class="bg-gray-600 text-white p-3 rounded-lg flex-1 text-center">🏠 Home</a>
    </div>
    <div id="nota" class="nota-paper">
        <div style="text-align:center; border-bottom:1px dashed #000; padding-bottom:5px;">
            <h2 style="margin:0;">☕ CAFFEMINI</h2>
            <p style="margin:2px 0; font-size:9px;">Jl. Kopi No. 123</p>
        </div>
        <div style="margin:8px 0;">
            <div>Kode: {{ $pesanan->kode_pesanan }}</div>
            <div>Tanggal: {{ $pesanan->created_at->format('d/m/Y H:i') }}</div>
            <div>Tipe: {{ $pesanan->tipe == 'dine_in' ? 'Dine In' : 'Take Away' }}</div>
        </div>
        <div style="border-top:1px dashed #000; border-bottom:1px dashed #000; padding:5px 0;">
            @foreach($pesanan->details as $detail)
            <div>{{ $detail->menu->nama }} x{{ $detail->jumlah }} = Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</div>
            @endforeach
        </div>
        <div style="margin:8px 0;">
            <div><strong>TOTAL: Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong></div>
            @if($pesanan->pembayaran)
            <div>Bayar: Rp {{ number_format($pesanan->pembayaran->jumlah_bayar, 0, ',', '.') }}</div>
            <div>Kembali: Rp {{ number_format($pesanan->pembayaran->kembalian, 0, ',', '.') }}</div>
            @endif
        </div>
        <div style="text-align:center; border-top:1px dashed #000; padding-top:5px;">
            <p>Terima kasih!</p>
        </div>
    </div>
</div>
<script>
async function downloadNota() {
    const btn = event.target;
    btn.textContent = '⏳...';
    const canvas = await html2canvas(document.getElementById('nota'), { scale: 3 });
    const link = document.createElement('a');
    link.download = 'nota.png';
    link.href = canvas.toDataURL();
    link.click();
    btn.textContent = '📥 Download PNG';
}
</script>
</body>
</html>