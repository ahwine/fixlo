@extends('layouts.admin')
@section('title', 'Tambah Alur Diagnosa - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Tambah Alur Diagnosa</h1>
    <a href="{{ route('admin.troubleshoot.index') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600">Kembali ke daftar</a>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-6 max-w-3xl">
    <form action="{{ route('admin.troubleshoot.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700">Nama Alur Diagnosa</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Diagnosa Baterai Handphone Cepat Habis" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="problem_id" class="block text-sm font-semibold text-slate-700">Masalah (Wajib)</label>
                <select id="problem_id" name="problem_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Pilih Masalah</option>
                    @foreach($problems as $problem)
                        <option value="{{ $problem->id }}" {{ old('problem_id') == $problem->id ? 'selected' : '' }}>{{ $problem->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="device_category_id" class="block text-sm font-semibold text-slate-700">Kategori (Opsional)</label>
                <select id="device_category_id" name="device_category_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('device_category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="device_id" class="block text-sm font-semibold text-slate-700">Perangkat Khusus (Opsional)</label>
                <select id="device_id" name="device_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Perangkat</option>
                    @foreach($devices as $device)
                        <option value="{{ $device->id }}" {{ old('device_id') == $device->id ? 'selected' : '' }}>{{ $device->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="status" class="block text-sm font-semibold text-slate-700">Status</label>
            <select id="status" name="status" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Terbit (Published)</option>
                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draf</option>
            </select>
        </div>
        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
        </div>
        <div class="pt-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Simpan & Kelola Pertanyaan</button>
        </div>
    </form>
</div>
@endsection
