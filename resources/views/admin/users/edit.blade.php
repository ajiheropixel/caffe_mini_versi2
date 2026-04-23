@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">✏️ Edit User: {{ $user->name }}</h1>
    <a href="{{ route('admin.users.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
        ← Kembali
    </a>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-bold mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ $user->name }}" class="w-full border rounded-lg p-2" required>
            </div>
            <div>
                <label class="block font-bold mb-2">Email</label>
                <input type="email" name="email" value="{{ $user->email }}" class="w-full border rounded-lg p-2" required>
            </div>
            <div>
                <label class="block font-bold mb-2">Role</label>
                <select name="role" class="w-full border rounded-lg p-2" required>
                    <option value="customer" {{ $user->role == 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="kasir" {{ $user->role == 'kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="owner" {{ $user->role == 'owner' ? 'selected' : '' }}>Owner</option>
                </select>
            </div>
            <div>
                <label class="block font-bold mb-2">Password (kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="w-full border rounded-lg p-2">
            </div>
        </div>
        
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                🔄 Update User
            </button>
        </div>
    </form>
</div>
@endsection