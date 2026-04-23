@extends('layouts.admin')

@section('content')
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">⚙️ Pengaturan Pembayaran</h1>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">📱 QRIS / E-Wallet</h3>
                    <div class="mb-4">
                        <label class="block font-bold mb-2">Nomor QRIS / E-Wallet</label>
                        <input type="text" name="qris_number" value="{{ $settings['qris_number'] }}"
                            class="w-full border rounded-lg p-2">
                        <p class="text-xs text-gray-500 mt-1">Nomor yang akan ditampilkan di QR Code</p>
                    </div>
                    <div class="mb-4">
                        <label class="block font-bold mb-2">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] }}"
                            class="w-full border rounded-lg p-2">
                        <p class="text-xs text-gray-500 mt-1">Untuk notifikasi pesanan via WhatsApp</p>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">🏦 Rekening Bank</h3>
                    <div class="mb-4">
                        <label class="block font-bold mb-2">Nama Bank</label>
                        <input type="text" name="bank_name" value="{{ $settings['bank_name'] }}"
                            class="w-full border rounded-lg p-2">
                    </div>
                    <div class="mb-4">
                        <label class="block font-bold mb-2">Nomor Rekening</label>
                        <input type="text" name="account_number" value="{{ $settings['account_number'] }}"
                            class="w-full border rounded-lg p-2">
                    </div>
                    <div class="mb-4">
                        <label class="block font-bold mb-2">Atas Nama</label>
                        <input type="text" name="account_name" value="{{ $settings['account_name'] }}"
                            class="w-full border rounded-lg p-2">
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                    💾 Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <div class="mt-6 bg-blue-50 p-4 rounded-lg">
        <h3 class="font-bold mb-2">📝 Informasi</h3>
        <ul class="text-sm text-gray-600 space-y-1">
            <li>• QR Code pembayaran akan menggunakan nomor QRIS yang diisi di atas</li>
            <li>• Customer akan diarahkan ke WhatsApp untuk konfirmasi pembayaran QRIS</li>
            <li>• Data rekening akan ditampilkan untuk pembayaran transfer</li>
        </ul>
    </div>
@endsection
