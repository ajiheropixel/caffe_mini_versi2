<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CaffeMini - @yield('title', 'Admin Panel')</title>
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
        <div class="flex gap-6 flex-col md:flex-row">
            <!-- Sidebar -->
            <div class="w-full md:w-64 bg-white rounded-lg shadow p-4 h-fit">
                <div class="font-bold text-lg mb-4 text-brown border-b pb-2">Menu Admin</div>
                <ul class="space-y-2">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="block p-3 rounded-lg hover:bg-gray-100 transition">📊 Dashboard</a></li>
                    <li><a href="{{ route('admin.menu.index') }}"
                            class="block p-3 rounded-lg hover:bg-gray-100 transition">🍽️ Manajemen Menu</a></li>
                    <li><a href="{{ route('admin.tables.index') }}"
                            class="block p-3 rounded-lg hover:bg-gray-100 transition">🪑 Manajemen Meja</a></li>
                    <li><a href="{{ route('admin.users.index') }}"
                            class="block p-3 rounded-lg hover:bg-gray-100 transition">👥 Manajemen User</a></li>
                    <li><a href="{{ route('admin.settings.index') }}"
                            class="block p-3 rounded-lg hover:bg-gray-100 transition">⚙️ Pengaturan</a></li>
                    <li class="pt-4 border-t mt-4">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full text-left p-3 rounded-lg bg-red-600 text-white hover:bg-red-700 transition flex items-center gap-2 justify-center">
                                <span>🚪</span> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

            <!-- Content -->
            <div class="flex-1 bg-white rounded-lg shadow p-6">
                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
</body>

</html>
