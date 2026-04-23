@extends('layouts.admin')

@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-2xl font-bold">Manajemen Menu</h1>
    <a href="{{ route('admin.menu.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Tambah Menu</a>
</div>

<table class="w-full border">
    <thead class="bg-gray-100">
        <tr><th class="p-2">ID</th><th class="p-2">Nama</th><th class="p-2">Kategori</th><th class="p-2">Harga</th><th class="p-2">Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($menus as $menu)
        <tr class="border-t">
            <td class="p-2">{{ $menu->id }}</td>
            <td class="p-2">{{ $menu->nama }}</td>
            <td class="p-2">{{ $menu->kategori }}</td>
            <td class="p-2">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
            <td class="p-2">
                <a href="{{ route('admin.menu.edit', $menu) }}" class="text-blue-600">Edit</a>
                <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 ml-2" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection