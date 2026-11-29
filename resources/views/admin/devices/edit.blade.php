@extends('layouts.admin')
@section('title', 'Kelola Perangkat - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Kelola Perangkat: {{ $item->name }}</h1>
    <a href="{{ route('admin.devices.index') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600">Kembali ke daftar</a>
</div>

<div class="space-y-8 max-w-4xl">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Informasi Utama Perangkat</h2>
        <form action="{{ route('admin.devices.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700">Nama Perangkat</label>
                <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="slug" class="block text-sm font-semibold text-slate-700">Slug URL</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="device_category_id" class="block text-sm font-semibold text-slate-700">Kategori Perangkat</label>
                    <select id="device_category_id" name="device_category_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $opt)
                            <option value="{{ $opt->id }}" {{ old('device_category_id', $item->device_category_id) == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="brand_id" class="block text-sm font-semibold text-slate-700">Merek</label>
                    <select id="brand_id" name="brand_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Merek</option>
                        @foreach($brands as $opt)
                            <option value="{{ $opt->id }}" {{ old('brand_id', $item->brand_id) == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="model_number" class="block text-sm font-semibold text-slate-700">Nomor Model</label>
                    <input id="model_number" type="text" name="model_number" value="{{ old('model_number', $item->model_number) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="release_year" class="block text-sm font-semibold text-slate-700">Tahun Rilis</label>
                    <input id="release_year" type="number" name="release_year" value="{{ old('release_year', $item->release_year) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi Perangkat</label>
                <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $item->description) }}</textarea>
            </div>
            @php
                $specsText = is_array($item->specifications)
                    ? collect($item->specifications)->map(fn($v, $k) => "$k: $v")->implode("\n")
                    : '';
            @endphp
            <div>
                <label for="specifications_text" class="block text-sm font-semibold text-slate-700">Spesifikasi Ringkas (Kunci: Nilai per baris)</label>
                <textarea id="specifications_text" name="specifications_text" rows="4" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('specifications_text', $specsText) }}</textarea>
            </div>
            <div>
                <label for="image" class="block text-sm font-semibold text-slate-700">Ganti Foto Perangkat (Opsional)</label>
                <input id="image" type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-slate-600">
            </div>
            <div class="flex items-center gap-2">
                <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <label for="is_active" class="text-sm text-slate-700">Aktif di katalog publik</label>
            </div>
            <div class="pt-2">
                <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Perbarui Perangkat</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-lg font-bold text-slate-900 mb-3">Masalah Umum pada Perangkat Ini</h2>
        <form action="{{ route('admin.devices.problems.sync', $item->id) }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                @foreach($problems as $prob)
                    <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-sm">
                        <input type="checkbox" name="problem_ids[]" value="{{ $prob->id }}" {{ $item->problems->contains($prob->id) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                        <span class="font-medium text-slate-800">{{ $prob->name }}</span>
                    </label>
                @endforeach
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-sm font-semibold rounded-lg hover:bg-slate-800">Simpan Masalah Perangkat</button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Skor Kemudahan Perbaikan (Referensi iFixit)</h2>
            <p class="text-xs text-slate-500 mt-1">Nilai per komponen dari 0.0 (sangat sulit) hingga 10.0 (sangat mudah diperbaiki).</p>
        </div>
        @if($item->repairabilityScores->isNotEmpty())
            <div class="divide-y divide-slate-200 border border-slate-200 rounded-lg">
                @foreach($item->repairabilityScores as $score)
                    <div class="p-3.5 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <span class="font-bold text-slate-900">{{ $score->component_name }}</span>
                            <span class="ml-2 px-2 py-0.5 bg-blue-50 text-blue-700 font-bold rounded text-xs">{{ number_format((float) $score->score, 1) }}/10</span>
                            @if($score->reason)
                                <p class="text-xs text-slate-600 mt-1">{{ $score->reason }}</p>
                            @endif
                        </div>
                        <form action="{{ route('admin.devices.scores.destroy', [$item->id, $score->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.devices.scores.store', $item->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-2 border-t border-slate-100">
            @csrf
            <div class="sm:col-span-4">
                <label for="component_name" class="block text-xs font-semibold text-slate-700">Komponen</label>
                <input id="component_name" type="text" name="component_name" required placeholder="Contoh: Baterai / Layar" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label for="score" class="block text-xs font-semibold text-slate-700">Skor (0-10)</label>
                <input id="score" type="number" step="0.5" min="0" max="10" name="score" required placeholder="7.5" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="sm:col-span-4">
                <label for="reason" class="block text-xs font-semibold text-slate-700">Alasan</label>
                <input id="reason" type="text" name="reason" placeholder="Perekat mudah ditarik" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="sm:col-span-2 flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700">Tambah</button>
            </div>
        </form>
    </div>
</div>
@endsection
