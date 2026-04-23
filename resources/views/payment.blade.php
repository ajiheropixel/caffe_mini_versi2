<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pembayaran - CaffeMini</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @php
        use SimpleSoftwareIO\QrCode\Facades\QrCode;
        use App\Models\Setting;
        $whatsappNumber = Setting::get('whatsapp_number', '6281234567890');
        $qrisNumber = Setting::get('qris_number', '081234567890');
        $message =
            "Saya akan membayar pesanan {$pesanan->kode_pesanan} sebesar Rp " .
            number_format($pesanan->total, 0, ',', '.');
        $qrisUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);
    @endphp
</head>

<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-6 max-w-2xl">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold mb-4">💰 Pembayaran</h1>

            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <p>Kode Pesanan: <strong>{{ $pesanan->kode_pesanan }}</strong></p>
                <p class="text-2xl font-bold text-brown mt-2">Total: Rp
                    {{ number_format($pesanan->total, 0, ',', '.') }}</p>
            </div>

            <form action="{{ route('payment.process') }}" method="POST" id="paymentForm">
                @csrf
                <input type="hidden" name="kode" value="{{ $pesanan->kode_pesanan }}">
                <input type="hidden" name="jumlah_bayar" id="finalJumlahBayar" value="">

                <div class="mb-4">
                    <label class="block font-bold mb-2">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-3">
                        <button type="button" onclick="selectMethod('tunai')" id="btn-tunai"
                            class="p-3 border rounded-lg hover:bg-gray-50 transition border-brown bg-brown text-white">
                            💵 Tunai
                        </button>
                        <button type="button" onclick="selectMethod('qris')" id="btn-qris"
                            class="p-3 border rounded-lg hover:bg-gray-50 transition">
                            📱 QRIS
                        </button>
                        <button type="button" onclick="selectMethod('debit')" id="btn-debit"
                            class="p-3 border rounded-lg hover:bg-gray-50 transition">
                            💳 Debit
                        </button>
                    </div>
                    <input type="hidden" name="metode" id="selectedMethod" value="tunai">
                </div>

                <!-- Form Tunai -->
                <div id="tunaiForm" class="mb-4">
                    <label class="block font-bold mb-2">Jumlah Bayar (Tunai)</label>
                    <input type="number" id="jumlah_tunai" class="w-full border rounded-lg p-3 text-lg"
                        placeholder="Masukkan nominal pembayaran">
                    <div id="kembalian_info" class="hidden mt-2 p-2 bg-green-100 rounded text-green-700">
                        Kembalian: Rp <span id="kembalian_text">0</span>
                    </div>
                </div>

                <!-- QRIS Payment -->
                <div id="qrisForm" class="hidden mb-4 text-center">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="font-bold mb-2">Scan QR Code untuk Membayar</p>
                        <div class="flex justify-center">
                            {!! QrCode::size(200)->generate(
                                "https://wa.me/6281234567890?text=Saya%20akan%20membayar%20pesanan%20{$pesanan->kode_pesanan}%20sebesar%20Rp%20{$pesanan->total}",
                            ) !!}
                        </div>
                        <p class="text-sm text-gray-500 mt-2">Scan QR Code untuk membayar via Qris</p>
                        <p class="text-xs text-gray-400">Nomor QRIS: {{ $qrisNumber }}</p>
                        <button type="button" onclick="confirmQRIS()"
                            class="mt-3 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                            ✅ Konfirmasi Pembayaran QRIS
                        </button>
                    </div>
                </div>

                <!-- Debit Form -->
                <div id="debitForm" class="hidden mb-4">
                    <label class="block font-bold mb-2">Jumlah Bayar (Debit)</label>
                    <input type="number" id="jumlah_debit" class="w-full border rounded-lg p-3 text-lg"
                        placeholder="Masukkan nominal" value="{{ $pesanan->total }}">
                    <p class="text-sm text-gray-500 mt-1">Silakan swipe kartu di EDC</p>
                </div>

                <button type="submit" id="submitBtn"
                    class="w-full bg-green-600 text-white p-3 rounded-lg font-bold hover:bg-green-700 transition">
                    ✅ Proses Pembayaran
                </button>
            </form>

            <div class="mt-4 text-center">
                <a href="/" class="text-blue-600 hover:underline">← Kembali ke Menu</a>
            </div>
        </div>
    </div>

    <script>
        const total = {{ $pesanan->total }};
        let selectedMethod = 'tunai';

        function selectMethod(method) {
            selectedMethod = method;
            document.getElementById('selectedMethod').value = method;

            // Reset button styles
            const buttons = ['tunai', 'qris', 'debit'];
            buttons.forEach(btn => {
                const el = document.getElementById(`btn-${btn}`);
                el.classList.remove('border-brown', 'bg-brown', 'text-white');
                el.classList.add('border');
            });

            // Highlight selected
            document.getElementById(`btn-${method}`).classList.add('border-brown', 'bg-brown', 'text-white');

            // Show/hide forms
            document.getElementById('tunaiForm').classList.add('hidden');
            document.getElementById('qrisForm').classList.add('hidden');
            document.getElementById('debitForm').classList.add('hidden');

            if (method === 'tunai') {
                document.getElementById('tunaiForm').classList.remove('hidden');
            } else if (method === 'qris') {
                document.getElementById('qrisForm').classList.remove('hidden');
            } else if (method === 'debit') {
                document.getElementById('debitForm').classList.remove('hidden');
            }
        }

        // Hitung kembalian untuk tunai
        document.getElementById('jumlah_tunai').addEventListener('input', function() {
            let bayar = parseInt(this.value) || 0;
            if (bayar >= total) {
                let kembali = bayar - total;
                document.getElementById('kembalian_text').innerText = kembali.toLocaleString('id-ID');
                document.getElementById('kembalian_info').classList.remove('hidden');
            } else {
                document.getElementById('kembalian_info').classList.add('hidden');
            }
        });

        function confirmQRIS() {
            if (confirm('Apakah pembayaran QRIS sudah berhasil?')) {
                document.getElementById('finalJumlahBayar').value = total;
                document.getElementById('submitBtn').click();
            }
        }

        // Handle form submit
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            let jumlahBayar = 0;

            if (selectedMethod === 'tunai') {
                jumlahBayar = document.getElementById('jumlah_tunai').value;
                if (jumlahBayar < total) {
                    e.preventDefault();
                    alert('Jumlah bayar kurang!');
                    return false;
                }
            } else if (selectedMethod === 'debit') {
                jumlahBayar = document.getElementById('jumlah_debit').value;
                if (jumlahBayar < total) {
                    e.preventDefault();
                    alert('Jumlah bayar kurang!');
                    return false;
                }
            } else if (selectedMethod === 'qris') {
                jumlahBayar = total;
            }

            document.getElementById('finalJumlahBayar').value = jumlahBayar;
        });
    </script>
</body>

</html>
