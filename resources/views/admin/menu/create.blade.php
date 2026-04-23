@extends('layouts.admin')

@section('content')
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">➕ Tambah Menu Baru</h1>
        <a href="{{ route('admin.menu.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">← Kembali</a>
    </div>

    <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <div class="mb-4">
                    <label class="block font-bold mb-2">Nama Menu <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" class="w-full border rounded-lg p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">Kategori</label>
                    <select name="kategori" class="w-full border rounded-lg p-2">
                        <option value="Kopi">☕ Kopi</option>
                        <option value="Non Kopi">🥤 Non Kopi</option>
                        <option value="Makanan">🍔 Makanan</option>
                        <option value="Snack">🍿 Snack</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" class="w-full border rounded-lg p-2" required>
                </div>
            </div>

            <div>
                <div class="mb-4">
                    <label class="block font-bold mb-2">Gambar Menu</label>
                    <input type="file" name="image" id="imageInput" class="w-full border rounded-lg p-2"
                        accept="image/*">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Max 2MB</p>
                </div>
                <div class="mb-4">
                    <div id="imagePreview" class="hidden">
                        <label class="block font-bold mb-2">Preview Gambar</label>
                        <img id="preview" class="w-32 h-32 object-cover rounded-lg border">
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                💾 Simpan Menu
            </button>
        </div>
    </form>

    <script>
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('preview').src = event.target.result;
                    document.getElementById('imagePreview').classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
