@extends('layouts.admin')

@section('content')
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">🪑 Manajemen Meja</h1>
        <a href="{{ route('admin.tables.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Tambah Meja</a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">No Meja</th>
                    <th class="p-2 border">Kapasitas</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">QR Code</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tables as $table)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-2 border text-center font-bold">{{ $table->nomor_meja }}</td>
                        <td class="p-2 border text-center">{{ $table->kapasitas }} orang</td>
                        <td class="p-2 border text-center">
                            <span
                                class="px-2 py-1 rounded text-xs {{ $table->status == 'available' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                {{ $table->status == 'available' ? '🟢 Tersedia' : '🔴 Terisi' }}
                            </span>
                        </td>
                        <td class="p-2 border text-center">
                            @if ($table->qr_token)
                                <div class="flex flex-col items-center">
                                    @php
                                        $qrUrl = route('menu.table', $table->qr_token);
                                    @endphp
                                    {!! QrCode::size(80)->generate($qrUrl) !!}
                                    <span class="text-xs text-gray-500 mt-1">Scan untuk pesan</span>
                                    <a href="{{ $qrUrl }}" target="_blank" class="text-xs text-blue-500 mt-1">🔗 Link
                                        Pesan</a>
                                </div>
                            @else
                                <span class="text-gray-400">Belum ada QR</span>
                                <form action="{{ route('admin.tables.regenerate-qr', $table) }}" method="POST"
                                    class="mt-2">
                                    @csrf
                                    <button type="submit" class="bg-blue-500 text-white px-2 py-1 rounded text-xs">Generate
                                        QR</button>
                                </form>
                            @endif
                        </td>
                        <td class="p-2 border text-center">
                            <a href="{{ route('admin.tables.edit', $table) }}"
                                class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 ml-2 hover:underline"
                                    onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                            @if ($table->qr_token)
                                <form action="{{ route('admin.tables.regenerate-qr', $table) }}" method="POST"
                                    class="inline ml-2">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:underline">Regen QR</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <style>
        svg {
            display: block;
            margin: 0 auto;
        }
    </style>
@endsection
