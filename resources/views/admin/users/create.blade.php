@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">➕ Tambah User Baru</h1>
        <a href="{{ route('admin.users.index') }}"
            class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
            ← Kembali
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="name" class="w-full border rounded-lg p-2" required>
                </div>
                <div>
                    <label class="block font-bold mb-2">Email</label>
                    <input type="email" name="email" class="w-full border rounded-lg p-2" required>
                </div>
                <div>
                    <label class="block font-bold mb-2">Role</label>
                    <select name="role" class="w-full border rounded-lg p-2" required>
                        <option value="customer">Customer</option>
                        <option value="kasir">Kasir</option>
                        <option value="admin">Admin</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold mb-2">Password</label>
                    <input type="password" name="password" class="w-full border rounded-lg p-2" required>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                    💾 Simpan User
                </button>
            </div>
        </form>
    </div>
@endsection
