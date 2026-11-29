@extends('layouts.admin')
@section('title', 'Tambah Perangkat - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Tambah Perangkat</h1>
    <a href="{{ route('admin.devices.index') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600">Kembali ke daftar</a>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-6 max-w-3xl">
    <form action="{{ route('admin.devices.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700">Nama Perangkat</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: iPhone 13" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="device_category_id" class="block text-sm font-semibold text-slate-700">Kategori Perangkat</label>
                <select id="device_category_id" name="device_category_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $opt)
                        <option value="{{ $opt->id }}" {{ old('device_category_id') == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="brand_id" class="block text-sm font-semibold text-slate-700">Merek</label>
                <select id="brand_id" name="brand_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Pilih Merek</option>
                    @foreach($brands as $opt)
                        <option value="{{ $opt->id }}" {{ old('brand_id') == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="model_number" class="block text-sm font-semibold text-slate-700">Nomor Model</label>
                <input id="model_number" type="text" name="model_number" value="{{ old('model_number') }}" placeholder="Contoh: A2633" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="release_year" class="block text-sm font-semibold text-slate-700">Tahun Rilis</label>
                <input id="release_year" type="number" name="release_year" value="{{ old('release_year') }}" placeholder="2023" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
        </div>
        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi Perangkat</label>
            <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
        </div>
        <div>
            <label for="specifications_text" class="block text-sm font-semibold text-slate-700">Spesifikasi Ringkas (format: Kunci: Nilai per baris)</label>
            <textarea id="specifications_text" name="specifications_text" rows="4" placeholder="Layar: 6.1 inci OLED&#10;Baterai: 3240 mAh&#10;Port: Lightning" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('specifications_text') }}</textarea>
        </div>
        <div>
            <label for="image" class="block text-sm font-semibold text-slate-700">Foto Perangkat (Opsional)</label>
            <input id="image" type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-slate-600">
        </div>
        <div class="flex items-center gap-2">
            <input id="is_active" type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <label for="is_active" class="text-sm text-slate-700">Aktif di katalog publik</label>
        </div>
        <div class="pt-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Simpan Perangkat</button>
        </div>
    </form>
</div>
@endsection
