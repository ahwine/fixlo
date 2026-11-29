@extends('layouts.admin')
@section('title', 'Ubah Suku Cadang - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Ubah Suku Cadang</h1>
    <a href="{{ route('admin.parts.index') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600">Kembali ke daftar</a>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-6 max-w-2xl">
    <form action="{{ route('admin.parts.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700">Nama Suku Cadang</label>
            <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label for="slug" class="block text-sm font-semibold text-slate-700">Slug URL</label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700">Spesifikasi / Keterangan</label>
            <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $item->description) }}</textarea>
        </div>
        <div>
            <label for="image" class="block text-sm font-semibold text-slate-700">Ganti Foto (Opsional)</label>
            <input id="image" type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-slate-600">
        </div>
        <div class="flex items-center gap-2">
            <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <label for="is_active" class="text-sm text-slate-700">Aktif</label>
        </div>
        <div class="pt-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Perbarui Suku Cadang</button>
        </div>
    </form>
</div>
@endsection
