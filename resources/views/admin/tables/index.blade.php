@extends('layouts.admin')

@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-2xl font-bold">Manajemen Meja</h1>
    <a href="{{ route('admin.tables.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Tambah Meja</a>
</div>

<table class="w-full border">
    <thead class="bg-gray-100">
        <tr><th class="p-2">No Meja</th><th class="p-2">Kapasitas</th><th class="p-2">Status</th><th class="p-2">Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($tables as $table)
        <tr class="border-t">
            <td class="p-2">{{ $table->nomor_meja }}</td>
            <td class="p-2">{{ $table->kapasitas }} orang</td>
            <td class="p-2">{{ $table->status == 'available' ? 'Tersedia' : 'Terisi' }}</td>
            <td class="p-2">
                <a href="{{ route('admin.tables.edit', $table) }}" class="text-blue-600">Edit</a>
                <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 ml-2" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection