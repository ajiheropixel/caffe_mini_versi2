@extends('layouts.admin')

@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-2xl font-bold">Tambah Meja</h1>
    <a href="{{ route('admin.tables.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
</div>

<form action="{{ route('admin.tables.store') }}" method="POST">
    @csrf
    <div class="mb-4">
        <label class="block font-bold mb-2">Nomor Meja</label>
        <input type="text" name="nomor_meja" class="w-full border rounded p-2" required>
    </div>
    <div class="mb-4">
        <label class="block font-bold mb-2">Kapasitas (orang)</label>
        <input type="number" name="kapasitas" value="4" class="w-full border rounded p-2" required>
    </div>
    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection