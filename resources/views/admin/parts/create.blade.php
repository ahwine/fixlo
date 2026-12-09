@extends('layouts.admin')
@section('title', 'Tambah Suku Cadang - Admin Fixlo')
@section('breadcrumb', 'Tambah Suku Cadang')

@section('content')
<div class="mt-5 max-w-3xl bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Tambah Suku Cadang</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Tambahkan komponen pengganti untuk dirujuk dalam panduan perbaikan perangkat.</p>
        </div>
        <a
            href="{{ route('admin.parts.index') }}"
            class="min-h-[36px] px-3.5 py-1.5 inline-flex items-center border border-[#3a4d70] hover:border-white text-xs font-bold text-white rounded-none transition-colors"
        >
            Kembali ke daftar
        </a>
    </div>

    <form action="{{ route('admin.parts.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Nama Suku Cadang</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Modul Baterai Lithium-Ion iPhone 13" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">
        </div>
        <div>
            <label for="description" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Spesifikasi / Keterangan</label>
            <textarea id="description" name="description" rows="3" class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('description') }}</textarea>
        </div>
        <div>
            <label for="image" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Foto Suku Cadang (Opsional)</label>
            <input id="image" type="file" name="image" accept="image/*" class="mt-1.5 block w-full text-sm text-[#3e4a5c] file:mr-3 file:py-2 file:px-3.5 file:border-0 file:rounded-none file:text-xs file:font-extrabold file:bg-[#11161d] file:text-white hover:file:bg-[#1f2937]">
        </div>
        <div class="flex items-center gap-2.5 pt-1">
            <input id="is_active" type="checkbox" name="is_active" value="1" checked class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4">
            <label for="is_active" class="text-sm font-semibold text-[#101a2c]">Aktif</label>
        </div>
        <div class="pt-4 border-t border-[#eef1f6] flex items-center gap-3">
            <button type="submit" class="min-h-[42px] px-5 py-2.5 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                Simpan Suku Cadang
            </button>
            <a href="{{ route('admin.parts.index') }}" class="min-h-[42px] px-4 py-2.5 inline-flex items-center border border-[#cfd6e0] hover:border-[#11161d] text-xs font-bold text-[#3e4a5c] hover:text-[#101a2c] rounded-none transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
