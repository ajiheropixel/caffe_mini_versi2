<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CaffeMini - Pesan Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-cream {
            background-color: #fdf8f0;
        }

        .bg-coffee {
            background-color: #6F4E37;
        }

        .text-coffee {
            color: #6F4E37;
        }

        .border-coffee {
            border-color: #6F4E37;
        }

        .hover-scale:hover {
            transform: scale(102%);
            transition: transform 0.2s;
        }

        .card-shadow {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="bg-cream">

    @include('components.navbar')

    <div class="container mx-auto px-4 py-8 max-w-6xl">
        <!-- Header Hero -->
        <div class="bg-gradient-to-r from-coffee to-amber-700 text-white p-8 rounded-2xl mb-8 shadow-lg"
            style="background: linear-gradient(135deg, #6F4E37 0%, #8B5E3C 100%);">
            <h1 class="text-3xl font-bold">☕ CaffeMini</h1>
            <p class="opacity-90 mt-2">Pesan dari mana saja, bayar mudah, cetak nota instan</p>
            @if (isset($table))
                <div
                    class="mt-4 bg-amber-100 text-coffee px-4 py-2 rounded-full inline-block text-sm font-semibold shadow">
                    🪑 Pesanan untuk: {{ $table->nomor_meja }}
                </div>
            @endif
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Daftar Menu -->
            <div class="lg:col-span-2">
                <div class="flex justify-between items-center mb-5">
                    <h2 class="text-xl font-bold text-coffee">📋 Menu Kami</h2>
                    <div class="flex gap-2">
                        <button onclick="filterMenu('all')" id="filter-all"
                            class="px-3 py-1.5 rounded-full text-sm bg-coffee text-white shadow-sm">Semua</button>
                        <button onclick="filterMenu('Kopi')" id="filter-kopi"
                            class="px-3 py-1.5 rounded-full text-sm bg-amber-100 text-amber-800 hover:bg-coffee hover:text-white transition">☕
                            Kopi</button>
                        <button onclick="filterMenu('Non Kopi')" id="filter-non"
                            class="px-3 py-1.5 rounded-full text-sm bg-amber-100 text-amber-800 hover:bg-coffee hover:text-white transition">🥤
                            Non Kopi</button>
                        <button onclick="filterMenu('Makanan')" id="filter-makanan"
                            class="px-3 py-1.5 rounded-full text-sm bg-amber-100 text-amber-800 hover:bg-coffee hover:text-white transition">🍔
                            Makanan</button>
                    </div>
                </div>

                <div id="menu-container" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach ($menus as $menu)
                        <div class="menu-item bg-white rounded-xl card-shadow overflow-hidden hover:shadow-xl transition-all duration-300 hover-scale"
                            data-kategori="{{ $menu->kategori }}">
                            <div class="h-36 bg-gradient-to-br from-amber-50 to-amber-100 relative">
                                @if ($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->nama }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-5xl">
                                        @if ($menu->kategori == 'Kopi')
                                            ☕
                                        @elseif($menu->kategori == 'Makanan')
                                            🍔
                                        @else
                                            🥤
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-lg text-gray-800">{{ $menu->nama }}</h3>
                                <p class="text-amber-600 text-sm">{{ $menu->kategori }}</p>
                                <div class="flex justify-between items-center mt-3">
                                    <span class="text-coffee font-bold text-xl">Rp
                                        {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                    <button
                                        onclick="tambahKeKeranjang({{ $menu->id }}, '{{ $menu->nama }}', {{ $menu->harga }})"
                                        class="bg-coffee text-white px-4 py-2 rounded-lg hover:bg-amber-700 transition duration-300 flex items-center gap-1 shadow">
                                        <span>+</span> Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Keranjang Belanja -->
            <div class="bg-white rounded-xl card-shadow p-5 h-fit sticky top-24 border border-amber-100">
                <h2 class="font-bold text-xl text-coffee mb-4 pb-2 border-b border-amber-200">🛒 Pesanan Anda</h2>
                <div id="cart" class="min-h-[200px]"></div>

                <div class="mt-4 space-y-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tipe Pesanan</label>
                        <select id="tipe"
                            class="w-full border border-amber-200 rounded-lg p-2 focus:outline-none focus:border-coffee bg-cream">
                            <option value="dine_in">🍽️ Dine In (Makan di tempat)</option>
                            <option value="take_away">🥡 Take Away (Bungkus)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Meja (jika Dine In)</label>
                        @if (isset($table))
                            <input type="number" id="meja"
                                value="{{ str_replace('Meja ', '', $table->nomor_meja) }}"
                                class="w-full border border-amber-200 rounded-lg p-2 bg-amber-50" readonly>
                        @else
                            <input type="number" id="meja" placeholder="Contoh: 5"
                                class="w-full border border-amber-200 rounded-lg p-2 focus:outline-none focus:border-coffee">
                        @endif
                    </div>
                </div>

                <button onclick="simpanPesanan()"
                    class="mt-4 w-full bg-coffee text-white py-3 rounded-lg font-bold hover:bg-amber-700 transition duration-300 shadow-md">
                    ✅ Simpan & Lanjut Bayar
                </button>
                <button onclick="resetCart()"
                    class="mt-2 w-full bg-rose-100 text-rose-700 py-2 rounded-lg text-sm hover:bg-rose-200 transition duration-300">
                    🗑️ Reset Keranjang
                </button>
            </div>
        </div>
    </div>

    <script>
        let cart = [];

        function filterMenu(kategori) {
            const items = document.querySelectorAll('.menu-item');
            items.forEach(item => {
                if (kategori === 'all' || item.dataset.kategori === kategori) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });

            const buttons = ['all', 'Kopi', 'Non Kopi', 'Makanan'];
            buttons.forEach(k => {
                const btn = document.getElementById(`filter-${k.toLowerCase().replace(' ', '')}`);
                if (btn) {
                    if (k === kategori) {
                        btn.classList.remove('bg-amber-100', 'text-amber-800');
                        btn.classList.add('bg-coffee', 'text-white');
                    } else {
                        btn.classList.remove('bg-coffee', 'text-white');
                        btn.classList.add('bg-amber-100', 'text-amber-800');
                    }
                }
            });
        }

        function tambahKeKeranjang(id, nama, harga) {
            let exist = cart.find(item => item.id === id);
            if (exist) {
                exist.qty++;
            } else {
                cart.push({
                    id,
                    nama,
                    harga,
                    qty: 1
                });
            }
            renderCart();
            showToast(`✓ ${nama} ditambahkan`);
        }

        function renderCart() {
            if (cart.length === 0) {
                document.getElementById('cart').innerHTML =
                    '<div class="text-amber-400 text-center py-10">🛒 Belum ada pesanan</div>';
                return;
            }

            let html = '';
            let total = 0;
            cart.forEach(item => {
                let subtotal = item.harga * item.qty;
                total += subtotal;
                html += `
            <div class="border-b border-amber-100 py-3">
                <div class="flex justify-between items-start">
                    <div class="font-semibold text-gray-800">${item.nama}</div>
                    <button onclick="hapusItem(${item.id})" class="text-rose-500 text-xs hover:text-rose-700">✕ Hapus</button>
                </div>
                <div class="flex justify-between items-center mt-1">
                    <div class="flex items-center gap-2">
                        <button onclick="ubahQty(${item.id}, -1)" class="w-6 h-6 rounded-full bg-amber-100 hover:bg-amber-200">-</button>
                        <span class="w-8 text-center">${item.qty}</span>
                        <button onclick="ubahQty(${item.id}, 1)" class="w-6 h-6 rounded-full bg-amber-100 hover:bg-amber-200">+</button>
                    </div>
                    <span class="font-semibold text-coffee">Rp ${subtotal.toLocaleString()}</span>
                </div>
            </div>
        `;
            });
            html += `
        <div class="mt-4 pt-3 border-t-2 border-coffee font-bold text-lg flex justify-between">
            <span>Total</span>
            <span class="text-coffee">Rp ${total.toLocaleString()}</span>
        </div>
    `;
            document.getElementById('cart').innerHTML = html;
        }

        function ubahQty(id, delta) {
            let item = cart.find(item => item.id === id);
            if (item) {
                item.qty += delta;
                if (item.qty <= 0) {
                    hapusItem(id);
                } else {
                    renderCart();
                }
            }
        }

        function hapusItem(id) {
            cart = cart.filter(item => item.id !== id);
            renderCart();
            showToast('Item dihapus dari keranjang');
        }

        function resetCart() {
            if (confirm('Yakin ingin mengosongkan keranjang?')) {
                cart = [];
                renderCart();
                showToast('Keranjang dikosongkan');
            }
        }

        function showToast(message) {
            let toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 bg-coffee text-white px-4 py-2 rounded-lg shadow-lg z-50';
            toast.innerHTML = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        }

        async function simpanPesanan() {
            if (cart.length === 0) {
                alert('⚠️ Silakan pilih menu terlebih dahulu!');
                return;
            }

            let tipe = document.getElementById('tipe').value;
            let meja = document.getElementById('meja').value;

            let btn = event.target;
            let originalText = btn.textContent;
            btn.textContent = '⏳ Menyimpan...';
            btn.disabled = true;

            try {
                let res = await fetch('/order/store', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        items: cart,
                        tipe: tipe,
                        meja: meja || null
                    })
                });

                let data = await res.json();
                if (data.success) {
                    window.location.href = `/payment/${data.kode_pesanan}`;
                } else {
                    alert('Gagal menyimpan pesanan!');
                }
            } catch (error) {
                alert('Terjadi kesalahan: ' + error.message);
            } finally {
                btn.textContent = originalText;
                btn.disabled = false;
            }
        }
    </script>
</body>

</html>
