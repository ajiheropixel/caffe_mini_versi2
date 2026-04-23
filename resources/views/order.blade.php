<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CaffeMini - Pesan Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>.bg-brown { background-color: #6F4E37; }</style>
</head>
<body class="bg-gray-100">

<nav class="bg-white shadow-md p-4">
    <div class="container mx-auto flex justify-between">
        <a href="/" class="text-xl font-bold text-brown">☕ CaffeMini</a>
        <div class="space-x-4">
            @auth
                <span>{{ Auth::user()->name }}</span>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container mx-auto px-4 py-6 max-w-6xl">
    <div class="bg-brown text-white p-4 rounded-lg mb-6">
        <h1 class="text-3xl font-bold">☕ CaffeMini</h1>
        <p>Pesan dari mana saja, bayar mudah, cetak nota instan</p>
    </div>
    
    <div class="grid md:grid-cols-3 gap-6">
        <div class="md:col-span-2">
            <h2 class="text-xl font-bold mb-4">📋 Menu Kami</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($menus as $menu)
                <div class="bg-white p-4 rounded-lg shadow">
                    <h3 class="font-bold">{{ $menu->nama }}</h3>
                    <p class="text-gray-600 text-sm">{{ $menu->kategori }}</p>
                    <p class="text-brown font-bold mt-2">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                    <button onclick="tambahKeKeranjang({{ $menu->id }}, '{{ $menu->nama }}', {{ $menu->harga }})" 
                            class="mt-3 bg-blue-600 text-white px-3 py-2 rounded-lg w-full">+ Tambah</button>
                </div>
                @endforeach
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow h-fit sticky top-4">
            <h2 class="font-bold text-xl mb-4">🛒 Pesanan Anda</h2>
            <div id="cart" class="min-h-[200px]"></div>
            <div class="mt-4">
                <select id="tipe" class="w-full border rounded-lg p-2 mb-2">
                    <option value="dine_in">Dine In</option>
                    <option value="take_away">Take Away</option>
                </select>
                <input type="number" id="meja" placeholder="Nomor Meja" class="w-full border rounded-lg p-2">
            </div>
            <button onclick="simpanPesanan()" class="mt-4 bg-green-600 text-white p-3 rounded-lg w-full font-bold">✅ Simpan & Lanjut Bayar</button>
        </div>
    </div>
</div>

<script>
let cart = [];

function tambahKeKeranjang(id, nama, harga) {
    let exist = cart.find(item => item.id === id);
    if(exist) exist.qty++;
    else cart.push({id, nama, harga, qty: 1});
    renderCart();
}

function renderCart() {
    if(cart.length === 0) {
        document.getElementById('cart').innerHTML = '<p class="text-gray-400 text-center py-8">Belum ada pesanan</p>';
        return;
    }
    let html = '', total = 0;
    cart.forEach(item => {
        total += item.harga * item.qty;
        html += `<div class="border-b py-2"><b>${item.nama}</b> x${item.qty} = Rp ${(item.harga * item.qty).toLocaleString()}<button onclick="hapusItem(${item.id})" class="float-right text-red-500">Hapus</button></div>`;
    });
    html += `<div class="mt-2 font-bold">Total: Rp ${total.toLocaleString()}</div>`;
    document.getElementById('cart').innerHTML = html;
}

function hapusItem(id) {
    cart = cart.filter(item => item.id !== id);
    renderCart();
}

async function simpanPesanan() {
    if(cart.length === 0) return alert('Pilih menu dulu!');
    let res = await fetch('/order/store', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
        body: JSON.stringify({items: cart, tipe: document.getElementById('tipe').value, meja: document.getElementById('meja').value})
    });
    let data = await res.json();
    if(data.success) window.location.href = `/payment/${data.kode_pesanan}`;
}
</script>
</body>
</html>