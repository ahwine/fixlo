@extends('layouts.admin')
@section('title', 'Ubah Service Center - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Ubah Service Center</h1>
    <a href="{{ route('admin.service-centers.index') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600">Kembali ke daftar</a>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-6 max-w-3xl">
    <form action="{{ route('admin.service-centers.update', $item->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="brand_id" class="block text-sm font-semibold text-slate-700">Merek</label>
                <select id="brand_id" name="brand_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Pilih Merek</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id', $item->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="type" class="block text-sm font-semibold text-slate-700">Status Layanan</label>
                <select id="type" name="type" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="official" {{ old('type', $item->type) === 'official' ? 'selected' : '' }}>Resmi (Official Service Center)</option>
                    <option value="authorized" {{ old('type', $item->type) === 'authorized' ? 'selected' : '' }}>Authorized Service Provider</option>
                </select>
            </div>
        </div>
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700">Nama Service Center</label>
            <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label for="address" class="block text-sm font-semibold text-slate-700">Alamat Lengkap</label>
            <textarea id="address" name="address" rows="2" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('address', $item->address) }}</textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="city" class="block text-sm font-semibold text-slate-700">Kota / Kabupaten</label>
                <input id="city" type="text" name="city" value="{{ old('city', $item->city) }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="province" class="block text-sm font-semibold text-slate-700">Provinsi</label>
                <input id="province" type="text" name="province" value="{{ old('province', $item->province) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="phone" class="block text-sm font-semibold text-slate-700">Telepon</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $item->phone) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="latitude" class="block text-sm font-semibold text-slate-700">Latitude (Koordinat Peta)</label>
                <input id="latitude" type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $item->latitude) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="longitude" class="block text-sm font-semibold text-slate-700">Longitude (Koordinat Peta)</label>
                <input id="longitude" type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $item->longitude) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="opening_hours_text" class="block text-sm font-semibold text-slate-700">Jam Operasional</label>
                <input id="opening_hours_text" type="text" name="opening_hours_text" value="{{ old('opening_hours_text', is_array($item->opening_hours) ? ($item->opening_hours['jadwal'] ?? implode(', ', $item->opening_hours)) : '') }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="verification_source" class="block text-sm font-semibold text-slate-700">Sumber Verifikasi</label>
                <input id="verification_source" type="text" name="verification_source" value="{{ old('verification_source', $item->verification_source) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
        </div>
        <div>
            <label for="supported_services" class="block text-sm font-semibold text-slate-700">Layanan yang Didukung</label>
            <input id="supported_services" type="text" name="supported_services" value="{{ old('supported_services', $item->supported_services) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div class="flex items-center gap-2">
            <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <label for="is_active" class="text-sm text-slate-700">Aktif di direktori publik</label>
        </div>
        <div class="pt-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Perbarui Service Center</button>
        </div>
    </form>
</div>
@endsection
