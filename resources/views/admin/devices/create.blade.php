@extends('layouts.admin')
@section('title', 'Tambah Perangkat - Admin Fixlo')
@section('breadcrumb', 'Tambah Perangkat')

@section('content')
<div class="mt-5 max-w-4xl bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Tambah Model Perangkat</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Tambahkan model perangkat keras resmi ke dalam struktur katalog Fixlo.</p>
        </div>
        <a
            href="{{ route('admin.devices.index') }}"
            class="min-h-[36px] px-3.5 py-1.5 inline-flex items-center border border-[#3a4d70] hover:border-white text-xs font-bold text-white rounded-none transition-colors"
        >
            Kembali ke daftar
        </a>
    </div>

    <form action="{{ route('admin.devices.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Nama Perangkat</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: iPhone 13" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="device_category_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Kategori Perangkat</label>
                <x-fixlo-select
                    id="device_category_id"
                    name="device_category_id"
                    class="mt-1.5"
                    placeholder="Pilih Kategori"
                    label="Kategori Perangkat"
                    :required="true"
                    :value="old('device_category_id')"
                    :options="$categories"
                />
            </div>
            <div>
                <label for="brand_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Merek</label>
                <x-fixlo-select
                    id="brand_id"
                    name="brand_id"
                    class="mt-1.5"
                    placeholder="Pilih Merek"
                    label="Merek"
                    :required="true"
                    :value="old('brand_id')"
                    :options="$brands"
                />
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="series" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Seri Model (Opsional)</label>
                <input id="series" type="text" name="series" value="{{ old('series') }}" placeholder="Contoh: Acer Nitro (kosongkan jika tanpa seri)" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">
            </div>
            <div>
                <label for="model_number" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Nomor Model</label>
                <input id="model_number" type="text" name="model_number" value="{{ old('model_number') }}" placeholder="Contoh: A2633" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white font-mono text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">
            </div>
            <div>
                <label for="release_year" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Tahun Rilis</label>
                <input id="release_year" type="number" name="release_year" value="{{ old('release_year') }}" placeholder="2023" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">
            </div>
        </div>
        <div>
            <label for="description" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Deskripsi Perangkat</label>
            <textarea id="description" name="description" rows="3" class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('description') }}</textarea>
        </div>
        <div>
            <label for="specifications_text" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Spesifikasi Ringkas (Kunci: Nilai per baris)</label>
            <textarea id="specifications_text" name="specifications_text" rows="4" placeholder="Layar: 6.1 inci OLED&#10;Baterai: 3240 mAh&#10;Port: Lightning" class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white font-mono text-xs sm:text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">{{ old('specifications_text') }}</textarea>
        </div>
        <div>
            <label for="image" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Foto Perangkat (Opsional)</label>
            <input id="image" type="file" name="image" accept="image/*" class="mt-1.5 block w-full text-sm text-[#3e4a5c] file:mr-3 file:py-2 file:px-3.5 file:border-0 file:rounded-none file:text-xs file:font-extrabold file:bg-[#11161d] file:text-white hover:file:bg-[#1f2937]">
        </div>
        <div class="flex items-center gap-2.5 pt-1">
            <input id="is_active" type="checkbox" name="is_active" value="1" checked class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4">
            <label for="is_active" class="text-sm font-semibold text-[#101a2c]">Aktif di katalog publik</label>
        </div>
        <div class="pt-4 border-t border-[#eef1f6] flex items-center gap-3">
            <button type="submit" class="min-h-[42px] px-5 py-2.5 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                Simpan Perangkat
            </button>
            <a href="{{ route('admin.devices.index') }}" class="min-h-[42px] px-4 py-2.5 inline-flex items-center border border-[#cfd6e0] hover:border-[#11161d] text-xs font-bold text-[#3e4a5c] hover:text-[#101a2c] rounded-none transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
