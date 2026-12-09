@extends('layouts.admin')
@section('title', 'Ubah Service Center - Admin Fixlo')
@section('breadcrumb', 'Ubah Service Center')

@section('content')
<div class="mt-5 max-w-4xl bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Ubah Service Center: {{ $item->name }}</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Perbarui alamat, nomor kontak, titik koordinat peta, atau jam operasional.</p>
        </div>
        <a
            href="{{ route('admin.service-centers.index') }}"
            class="min-h-[36px] px-3.5 py-1.5 inline-flex items-center border border-[#3a4d70] hover:border-white text-xs font-bold text-white rounded-none transition-colors"
        >
            Kembali ke daftar
        </a>
    </div>

    <form action="{{ route('admin.service-centers.update', $item->id) }}" method="POST" class="p-6 space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="brand_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Merek</label>
                <select id="brand_id" name="brand_id" required class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="">Pilih Merek</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id', $item->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="type" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Status Layanan</label>
                <select id="type" name="type" required class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="official" {{ old('type', $item->type) === 'official' ? 'selected' : '' }}>Resmi (Official Service Center)</option>
                    <option value="authorized" {{ old('type', $item->type) === 'authorized' ? 'selected' : '' }}>Authorized Service Provider</option>
                </select>
            </div>
        </div>
        <div>
            <label for="name" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Nama Service Center</label>
            <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
        </div>
        <div>
            <label for="address" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Alamat Lengkap</label>
            <textarea id="address" name="address" rows="2" required class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('address', $item->address) }}</textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="city" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Kota / Kabupaten</label>
                <input id="city" type="text" name="city" value="{{ old('city', $item->city) }}" required class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
            </div>
            <div>
                <label for="province" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Provinsi</label>
                <input id="province" type="text" name="province" value="{{ old('province', $item->province) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
            </div>
            <div>
                <label for="phone" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Telepon</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $item->phone) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="latitude" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Latitude (Koordinat Peta)</label>
                <input id="latitude" type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $item->latitude) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white font-mono text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
            </div>
            <div>
                <label for="longitude" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Longitude (Koordinat Peta)</label>
                <input id="longitude" type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $item->longitude) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white font-mono text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="opening_hours_text" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Jam Operasional</label>
                <input id="opening_hours_text" type="text" name="opening_hours_text" value="{{ old('opening_hours_text', is_array($item->opening_hours) ? ($item->opening_hours['jadwal'] ?? implode(', ', $item->opening_hours)) : '') }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
            </div>
            <div>
                <label for="verification_source" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Sumber Verifikasi</label>
                <input id="verification_source" type="text" name="verification_source" value="{{ old('verification_source', $item->verification_source) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
            </div>
        </div>
        <div>
            <label for="supported_services" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Layanan yang Didukung</label>
            <input id="supported_services" type="text" name="supported_services" value="{{ old('supported_services', $item->supported_services) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
        </div>
        <div class="flex items-center gap-2.5 pt-1">
            <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active) ? 'checked' : '' }} class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4">
            <label for="is_active" class="text-sm font-semibold text-[#101a2c]">Aktif di direktori publik</label>
        </div>
        <div class="pt-4 border-t border-[#eef1f6] flex items-center gap-3">
            <button type="submit" class="min-h-[42px] px-5 py-2.5 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                Perbarui Service Center
            </button>
            <a href="{{ route('admin.service-centers.index') }}" class="min-h-[42px] px-4 py-2.5 inline-flex items-center border border-[#cfd6e0] hover:border-[#11161d] text-xs font-bold text-[#3e4a5c] hover:text-[#101a2c] rounded-none transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
