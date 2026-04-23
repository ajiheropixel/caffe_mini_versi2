@extends('layouts.admin')

@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-2xl font-bold">Edit Menu: {{ $menu->nama }}</h1>
    <a href="{{ route('admin.menu.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
</div>

<form action="{{ route('admin.menu.update', $menu) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="mb-4">
        <label class="block font-bold mb-2">Nama Menu</label>
        <input type="text" name="nama" value="{{ $menu->nama }}" class="w-full border rounded p-2" required>
    </div>
    <div class="mb-4">
        <label class="block font-bold mb-2">Kategori</label>
        <select name="kategori" class="w-full border rounded p-2">
            <option value="Kopi" {{ $menu->kategori == 'Kopi' ? 'selected' : '' }}>Kopi</option>
            <option value="Non Kopi" {{ $menu->kategori == 'Non Kopi' ? 'selected' : '' }}>Non Kopi</option>
            <option value="Makanan" {{ $menu->kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
        </select>
    </div>
    <div class="mb-4">
        <label class="block font-bold mb-2">Harga</label>
        <input type="number" name="harga" value="{{ $menu->harga }}" class="w-full border rounded p-2" required>
    </div>
    <div class="mb-4">
        <label class="block font-bold mb-2">Gambar Baru</label>
        <input type="file" name="image" class="w-full border rounded p-2" accept="image/*">
        @if($menu->image)
            <p class="text-sm text-gray-500 mt-1">Gambar saat ini: {{ $menu->image }}</p>
        @endif
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection