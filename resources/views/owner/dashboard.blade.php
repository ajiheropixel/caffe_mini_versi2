<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard - CaffeMini</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-brown {
            background-color: #6F4E37;
        }
    </style>
</head>

<body class="bg-gray-100">

    @include('components.navbar')

    <div class="container mx-auto px-4 py-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">📊 Owner Dashboard</h1>
                <!-- Tombol Logout di sini sebagai cadangan -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center gap-2 shadow-md">
                        <span class="text-lg">🚪</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-green-100 p-4 rounded-lg text-center">
                    <div class="text-3xl font-bold text-green-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </div>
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                <a href="{{ route('admin.menu.index') }}"
                    class="bg-blue-600 text-white p-4 rounded-lg text-center hover:bg-blue-700 transition">
                    🍽️ Kelola Menu
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="bg-green-600 text-white p-4 rounded-lg text-center hover:bg-green-700 transition">
                    👥 Kelola Karyawan
                </a>
            </div>
        </div>
    </div>
</body>

</html>
