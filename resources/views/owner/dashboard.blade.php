<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard - CaffeMini</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>.bg-brown { background-color: #6F4E37; }</style>
</head>
<body class="bg-gray-100">

<nav class="bg-brown text-white p-4 shadow-md">
    <div class="container mx-auto flex justify-between">
        <h1 class="text-xl font-bold">☕ CaffeMini Owner</h1>
        <div>
            <span>{{ Auth::user()->name }}</span>
            <a href="{{ url('/') }}" class="ml-4 hover:underline">Home</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="ml-4 hover:underline">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
        </div>
    </div>
</nav>

<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Owner Dashboard</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-green-100 p-4 rounded-lg text-center">
            <div class="text-3xl font-bold text-green-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="text-gray-600">Total Pendapatan</div>
        </div>
        <div class="bg-blue-100 p-4 rounded-lg text-center">
            <div class="text-3xl font-bold text-blue-800">{{ $totalOrders }}</div>
            <div class="text-gray-600">Total Pesanan</div>
        </div>
        <div class="bg-yellow-100 p-4 rounded-lg text-center">
            <div class="text-3xl font-bold text-yellow-800">{{ $totalMenus }}</div>
            <div class="text-gray-600">Menu Tersedia</div>
        </div>
        <div class="bg-purple-100 p-4 rounded-lg text-center">
            <div class="text-3xl font-bold text-purple-800">{{ $totalKasir }}</div>
            <div class="text-gray-600">Total Kasir</div>
        </div>
    </div>
</div>
</body>
</html>