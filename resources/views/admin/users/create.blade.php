@extends('layouts.admin')
@section('title', 'Tambah Pengguna - Admin Fixlo')
@section('breadcrumb', 'Tambah Pengguna')

@section('content')
<div class="mt-5 max-w-3xl bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Tambah Akun Pengguna</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Buat akun pengguna baru atau berikan hak akses pengelola administrator.</p>
        </div>
        <a
            href="{{ route('admin.users.index') }}"
            class="min-h-[36px] px-3.5 py-1.5 inline-flex items-center border border-[#3a4d70] hover:border-white text-xs font-bold text-white rounded-none transition-colors"
        >
            Kembali ke daftar
        </a>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
            </div>
            <div>
                <label for="role" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Peran</label>
                <select id="role" name="role" required class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="user" {{ old('role', 'user') === 'user' ? 'selected' : '' }}>Pengguna Biasa</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
            </div>
        </div>
        <div>
            <label for="password" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Kata Sandi</label>
            <input id="password" type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">
        </div>
        <div class="pt-4 border-t border-[#eef1f6] flex items-center gap-3">
            <button type="submit" class="min-h-[42px] px-5 py-2.5 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                Simpan Pengguna
            </button>
            <a href="{{ route('admin.users.index') }}" class="min-h-[42px] px-4 py-2.5 inline-flex items-center border border-[#cfd6e0] hover:border-[#11161d] text-xs font-bold text-[#3e4a5c] hover:text-[#101a2c] rounded-none transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
