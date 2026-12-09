@extends('layouts.admin')
@section('title', 'Ubah Masalah - Admin Fixlo')
@section('breadcrumb', 'Ubah Masalah')

@section('content')
<div class="mt-5 max-w-3xl bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Ubah Masalah: {{ $item->name }}</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Perbarui cakupan kategori, tingkat keparahan, atau keterangan gejala kerusakan.</p>
        </div>
        <a
            href="{{ route('admin.problems.index') }}"
            class="min-h-[36px] px-3.5 py-1.5 inline-flex items-center border border-[#3a4d70] hover:border-white text-xs font-bold text-white rounded-none transition-colors"
        >
            Kembali ke daftar
        </a>
    </div>

    <form action="{{ route('admin.problems.update', $item->id) }}" method="POST" class="p-6 space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Nama Masalah / Gejala</label>
                <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
            </div>
            <div>
                <label for="slug" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Slug URL</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white font-mono text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="device_category_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Kategori Perangkat</label>
                <select id="device_category_id" name="device_category_id" class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="">Berlaku untuk semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('device_category_id', $item->device_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="severity_default" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Tingkat Keparahan Default</label>
                <select id="severity_default" name="severity_default" class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="low" {{ old('severity_default', $item->severity_default) == 'low' ? 'selected' : '' }}>Rendah</option>
                    <option value="medium" {{ old('severity_default', $item->severity_default) == 'medium' ? 'selected' : '' }}>Sedang</option>
                    <option value="high" {{ old('severity_default', $item->severity_default) == 'high' ? 'selected' : '' }}>Tinggi</option>
                </select>
            </div>
        </div>
        <div>
            <label for="short_description" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Deskripsi Singkat</label>
            <textarea id="short_description" name="short_description" rows="3" class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('short_description', $item->short_description) }}</textarea>
        </div>
        <div class="flex items-center gap-2.5 pt-1">
            <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active) ? 'checked' : '' }} class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4">
            <label for="is_active" class="text-sm font-semibold text-[#101a2c]">Aktif</label>
        </div>
        <div class="pt-4 border-t border-[#eef1f6] flex items-center gap-3">
            <button type="submit" class="min-h-[42px] px-5 py-2.5 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                Perbarui Masalah
            </button>
            <a href="{{ route('admin.problems.index') }}" class="min-h-[42px] px-4 py-2.5 inline-flex items-center border border-[#cfd6e0] hover:border-[#11161d] text-xs font-bold text-[#3e4a5c] hover:text-[#101a2c] rounded-none transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
