@extends('layouts.admin')
@section('title', 'Ubah Masalah - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Ubah Masalah Umum</h1>
    <a href="{{ route('admin.problems.index') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600">Kembali ke daftar</a>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-6 max-w-2xl">
    <form action="{{ route('admin.problems.update', $item->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700">Nama Masalah / Gejala</label>
            <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label for="slug" class="block text-sm font-semibold text-slate-700">Slug URL</label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label for="device_category_id" class="block text-sm font-semibold text-slate-700">Kategori Perangkat</label>
            <select id="device_category_id" name="device_category_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Berlaku untuk semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('device_category_id', $item->device_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="severity_default" class="block text-sm font-semibold text-slate-700">Tingkat Keparahan Default</label>
            <select id="severity_default" name="severity_default" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="low" {{ old('severity_default', $item->severity_default) == 'low' ? 'selected' : '' }}>Rendah</option>
                <option value="medium" {{ old('severity_default', $item->severity_default) == 'medium' ? 'selected' : '' }}>Sedang</option>
                <option value="high" {{ old('severity_default', $item->severity_default) == 'high' ? 'selected' : '' }}>Tinggi</option>
            </select>
        </div>
        <div>
            <label for="short_description" class="block text-sm font-semibold text-slate-700">Deskripsi Singkat</label>
            <textarea id="short_description" name="short_description" rows="3" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('short_description', $item->short_description) }}</textarea>
        </div>
        <div class="flex items-center gap-2">
            <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <label for="is_active" class="text-sm text-slate-700">Aktif</label>
        </div>
        <div class="pt-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Perbarui Masalah</button>
        </div>
    </form>
</div>
@endsection
