@extends('layouts.admin')
@section('title', 'Ubah Pengguna - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Ubah Pengguna</h1>
    <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600">Kembali ke daftar</a>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-6 max-w-2xl">
    <form action="{{ route('admin.users.update', $item->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $item->email) }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label for="role" class="block text-sm font-semibold text-slate-700">Peran</label>
            <select id="role" name="role" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="user" {{ old('role', $item->role) === 'user' ? 'selected' : '' }}>Pengguna Biasa</option>
                <option value="admin" {{ old('role', $item->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
            </select>
        </div>
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
            <input id="password" type="password" name="password" minlength="8" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div class="pt-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Perbarui Pengguna</button>
        </div>
    </form>
</div>
@endsection
