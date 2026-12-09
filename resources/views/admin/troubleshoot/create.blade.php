@extends('layouts.admin')
@section('title', 'Tambah Alur Diagnosa - Admin Fixlo')
@section('breadcrumb', 'Tambah Alur Diagnosa')

@section('content')
<div class="mt-5 max-w-4xl bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Tambah Alur Diagnosa</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Buat kerangka kuesioner pemeriksaan gejala sebelum menyusun pertanyaan dan bobot hasil.</p>
        </div>
        <a
            href="{{ route('admin.troubleshoot.index') }}"
            class="min-h-[36px] px-3.5 py-1.5 inline-flex items-center border border-[#3a4d70] hover:border-white text-xs font-bold text-white rounded-none transition-colors"
        >
            Kembali ke daftar
        </a>
    </div>

    <form action="{{ route('admin.troubleshoot.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Nama Alur Diagnosa</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Diagnosa Baterai Handphone Cepat Habis" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="problem_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Masalah (Wajib)</label>
                <select id="problem_id" name="problem_id" required class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="">Pilih Masalah</option>
                    @foreach($problems as $problem)
                        <option value="{{ $problem->id }}" {{ old('problem_id') == $problem->id ? 'selected' : '' }}>{{ $problem->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="device_category_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Kategori (Opsional)</label>
                <select id="device_category_id" name="device_category_id" class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('device_category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="device_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Perangkat Khusus (Opsional)</label>
                <select id="device_id" name="device_id" class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="">Semua Perangkat</option>
                    @foreach($devices as $device)
                        <option value="{{ $device->id }}" {{ old('device_id') == $device->id ? 'selected' : '' }}>{{ $device->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="status" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Status</label>
            <select id="status" name="status" required class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Terbit (Published)</option>
                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draf</option>
            </select>
        </div>
        <div>
            <label for="description" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('description') }}</textarea>
        </div>
        <div class="pt-4 border-t border-[#eef1f6] flex items-center gap-3">
            <button type="submit" class="min-h-[42px] px-5 py-2.5 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                Simpan & Kelola Pertanyaan
            </button>
            <a href="{{ route('admin.troubleshoot.index') }}" class="min-h-[42px] px-4 py-2.5 inline-flex items-center border border-[#cfd6e0] hover:border-[#11161d] text-xs font-bold text-[#3e4a5c] hover:text-[#101a2c] rounded-none transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
