@extends('layouts.admin')
@section('title', 'Tambah Panduan Servis - Admin Fixlo')
@section('breadcrumb', 'Tambah Panduan Servis')

@section('content')
<div class="mt-5 max-w-4xl bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Tambah Panduan Servis Resmi</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Susun metadata utama prosedur perbaikan sebelum menambahkan urutan langkah pembongkaran.</p>
        </div>
        <a
            href="{{ route('admin.guides.index') }}"
            class="min-h-[36px] px-3.5 py-1.5 inline-flex items-center border border-[#3a4d70] hover:border-white text-xs font-bold text-white rounded-none transition-colors"
        >
            Kembali ke daftar
        </a>
    </div>

    <form action="{{ route('admin.guides.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
        <div>
            <label for="title" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Judul Panduan</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Cara Mengganti Baterai iPhone 13" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="device_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Perangkat Terkait (Opsional)</label>
                <select id="device_id" name="device_id" class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="">Berlaku umum</option>
                    @foreach($devices as $opt)
                        <option value="{{ $opt->id }}" {{ old('device_id') == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="problem_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Masalah Terkait (Opsional)</label>
                <select id="problem_id" name="problem_id" class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="">Pilih Masalah</option>
                    @foreach($problems as $prob)
                        <option value="{{ $prob->id }}" {{ old('problem_id') == $prob->id ? 'selected' : '' }}>{{ $prob->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <label for="difficulty" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Kesulitan</label>
                <select id="difficulty" name="difficulty" required class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="easy" {{ old('difficulty') === 'easy' ? 'selected' : '' }}>Mudah</option>
                    <option value="moderate" {{ old('difficulty', 'moderate') === 'moderate' ? 'selected' : '' }}>Sedang</option>
                    <option value="advanced" {{ old('difficulty') === 'advanced' ? 'selected' : '' }}>Sulit</option>
                </select>
            </div>
            <div>
                <label for="risk_level" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Risiko</label>
                <select id="risk_level" name="risk_level" required class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="low" {{ old('risk_level', 'low') === 'low' ? 'selected' : '' }}>Rendah</option>
                    <option value="medium" {{ old('risk_level') === 'medium' ? 'selected' : '' }}>Sedang</option>
                    <option value="high" {{ old('risk_level') === 'high' ? 'selected' : '' }}>Tinggi</option>
                </select>
            </div>
            <div>
                <label for="estimated_minutes" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Estimasi (Menit)</label>
                <input id="estimated_minutes" type="number" name="estimated_minutes" min="1" value="{{ old('estimated_minutes', 45) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
            </div>
            <div>
                <label for="status" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Status</label>
                <select id="status" name="status" required class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                    <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Terbit (Published)</option>
                    <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draf</option>
                    <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Arsip</option>
                </select>
            </div>
        </div>
        <div>
            <label for="summary" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Ringkasan Panduan</label>
            <textarea id="summary" name="summary" rows="3" required class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('summary') }}</textarea>
        </div>
        <div>
            <label for="prerequisites" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Persiapan Awal (Opsional)</label>
            <textarea id="prerequisites" name="prerequisites" rows="2" placeholder="Cadangkan data dan turunkan daya baterai di bawah 25% sebelum membuka casing." class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">{{ old('prerequisites') }}</textarea>
        </div>
        <div>
            <label for="warnings" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Peringatan Keselamatan (Opsional)</label>
            <textarea id="warnings" name="warnings" rows="2" placeholder="Jangan menusuk baterai lithium-ion dengan benda logam tajam." class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">{{ old('warnings') }}</textarea>
        </div>
        <div class="pt-4 border-t border-[#eef1f6] flex items-center gap-3">
            <button type="submit" class="min-h-[42px] px-5 py-2.5 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                Simpan & Lanjut Kelola Langkah
            </button>
            <a href="{{ route('admin.guides.index') }}" class="min-h-[42px] px-4 py-2.5 inline-flex items-center border border-[#cfd6e0] hover:border-[#11161d] text-xs font-bold text-[#3e4a5c] hover:text-[#101a2c] rounded-none transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
