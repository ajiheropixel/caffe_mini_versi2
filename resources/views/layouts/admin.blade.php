<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CaffeMini - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>.bg-brown { background-color: #6F4E37; }</style>
</head>
<body class="bg-gray-100">

<nav class="bg-brown text-white p-4 shadow-md">
    <div class="container mx-auto flex justify-between items-center">
        <a href="{{ url('/') }}" class="text-xl font-bold">☕ CaffeMini</a>
        <div class="space-x-4">
            <span>{{ Auth::user()->name ?? 'Admin' }}</span>
            <a href="{{ url('/') }}" class="hover:underline">Home</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="hover:underline">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
        </div>
    </div>
</nav>

<div class="container mx-auto px-4 py-6">
    <div class="flex gap-6">
        <div class="w-64 bg-white rounded-lg shadow p-4 h-fit">
            <ul class="space-y-2">
                <li><a href="{{ route('admin.dashboard') }}" class="block p-2 rounded hover:bg-gray-100">📊 Dashboard</a></li>
                <li><a href="{{ route('admin.menu.index') }}" class="block p-2 rounded hover:bg-gray-100">🍽️ Manajemen Menu</a></li>
                <li><a href="{{ route('admin.tables.index') }}" class="block p-2 rounded hover:bg-gray-100">🪑 Manajemen Meja</a></li>
            </ul>
        </div>
        <div class="flex-1 bg-white rounded-lg shadow p-6">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>