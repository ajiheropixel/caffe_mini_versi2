@extends('layouts.admin')

@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-2xl font-bold">Tambah Menu</h1>
    <a href="{{ route('admin.menu.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
</div>

<form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-4">
        <label class="block font-bold mb-2">Nama Menu</label>
        <input type="text" name="nama" class="w-full border rounded p-2" required>
    </div>
    <div class="mb-4">
        <label class="block font-bold mb-2">Kategori</label>
        <select name="kategori" class="w-full border rounded p-2">
            <option value="Kopi">Kopi</option>
            <option value="Non Kopi">Non Kopi</option>
            <option value="Makanan">Makanan</option>
        </select>
    </div>
    <div class="mb-4">
        <label class="block font-bold mb-2">Harga</label>
        <input type="number" name="harga" class="w-full border rounded p-2" required>
    </div>
    <div class="mb-4">
        <label class="block font-bold mb-2">Gambar</label>
        <input type="file" name="image" class="w-full border rounded p-2" accept="image/*">
    </div>
    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection