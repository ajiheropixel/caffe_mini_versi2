@extends('layouts.admin')

@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-2xl font-bold">Edit Meja: {{ $table->nomor_meja }}</h1>
    <a href="{{ route('admin.tables.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
</div>

<form action="{{ route('admin.tables.update', $table) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-4">
        <label class="block font-bold mb-2">Nomor Meja</label>
        <input type="text" name="nomor_meja" value="{{ $table->nomor_meja }}" class="w-full border rounded p-2" required>
    </div>
    <div class="mb-4">
        <label class="block font-bold mb-2">Kapasitas (orang)</label>
        <input type="number" name="kapasitas" value="{{ $table->kapasitas }}" class="w-full border rounded p-2" required>
    </div>
    <div class="mb-4">
        <label class="block font-bold mb-2">Status</label>
        <select name="status" class="w-full border rounded p-2">
            <option value="available" {{ $table->status == 'available' ? 'selected' : '' }}>Tersedia</option>
            <option value="occupied" {{ $table->status == 'occupied' ? 'selected' : '' }}>Terisi</option>
        </select>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection