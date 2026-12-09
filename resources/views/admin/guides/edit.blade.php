@extends('layouts.admin')
@section('title', 'Kelola Panduan Servis - Admin Fixlo')
@section('breadcrumb', 'Kelola Panduan Servis')

@section('content')
<div class="space-y-8 max-w-5xl">
    @if($item->status === 'pending')
        <div class="p-4 bg-[#fff8e6] border-l-4 border-[#ffad20] border-y border-r border-[#e8c676] rounded-none flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-wider text-[#7a4b00]">Moderasi Kontribusi Komunitas</p>
                <p class="text-sm font-bold text-[#101a2c] mt-0.5">Panduan ini menunggu tinjauan sebelum ditayangkan pada katalog publik.</p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <form action="{{ route('admin.guides.approve', $item->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="min-h-[38px] px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold uppercase tracking-[0.7px] rounded-none transition-colors">
                        Setujui & Terbitkan
                    </button>
                </form>
                <form action="{{ route('admin.guides.reject', $item->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="min-h-[38px] px-4 py-2 bg-rose-700 hover:bg-rose-800 text-white text-xs font-extrabold uppercase tracking-[0.7px] rounded-none transition-colors">
                        Minta Revisi
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- Kartu 1: Informasi Utama Panduan -->
    <div class="mt-5 bg-white border border-[#d8dee8] rounded-none shadow-sm">
        <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Kelola Panduan: {{ $item->title }}</h1>
                <p class="text-xs text-[#bac7da] mt-0.5">Atur metadata prosedur, daftar perkakas, suku cadang, dan urutan langkah perbaikan.</p>
            </div>
            <a
                href="{{ route('admin.guides.index') }}"
                class="min-h-[36px] px-3.5 py-1.5 inline-flex items-center border border-[#3a4d70] hover:border-white text-xs font-bold text-white rounded-none transition-colors"
            >
                Kembali ke daftar
            </a>
        </div>

        <form action="{{ route('admin.guides.update', $item->id) }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Judul Panduan</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $item->title) }}" required class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="slug" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Slug URL</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white font-mono text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="device_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Perangkat Terkait</label>
                    <select id="device_id" name="device_id" class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                        <option value="">Berlaku umum</option>
                        @foreach($devices as $opt)
                            <option value="{{ $opt->id }}" {{ old('device_id', $item->device_id) == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="problem_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Masalah Terkait</label>
                    <select id="problem_id" name="problem_id" class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                        <option value="">Pilih Masalah</option>
                        @foreach($problems as $prob)
                            <option value="{{ $prob->id }}" {{ old('problem_id', $item->problem_id) == $prob->id ? 'selected' : '' }}>{{ $prob->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label for="difficulty" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Kesulitan</label>
                    <select id="difficulty" name="difficulty" required class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                        <option value="easy" {{ old('difficulty', $item->difficulty) === 'easy' ? 'selected' : '' }}>Mudah</option>
                        <option value="moderate" {{ old('difficulty', $item->difficulty) === 'moderate' ? 'selected' : '' }}>Sedang</option>
                        <option value="advanced" {{ old('difficulty', $item->difficulty) === 'advanced' ? 'selected' : '' }}>Sulit</option>
                    </select>
                </div>
                <div>
                    <label for="risk_level" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Risiko</label>
                    <select id="risk_level" name="risk_level" required class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                        <option value="low" {{ old('risk_level', $item->risk_level) === 'low' ? 'selected' : '' }}>Rendah</option>
                        <option value="medium" {{ old('risk_level', $item->risk_level) === 'medium' ? 'selected' : '' }}>Sedang</option>
                        <option value="high" {{ old('risk_level', $item->risk_level) === 'high' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>
                <div>
                    <label for="estimated_minutes" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Estimasi (Menit)</label>
                    <input id="estimated_minutes" type="number" name="estimated_minutes" min="1" value="{{ old('estimated_minutes', $item->estimated_minutes) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="status" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Status</label>
                    <select id="status" name="status" required class="mt-1.5 block w-full pl-3.5 pr-10 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                        <option value="published" {{ old('status', $item->status) === 'published' ? 'selected' : '' }}>Terbit (Published)</option>
                        <option value="pending" {{ old('status', $item->status) === 'pending' ? 'selected' : '' }}>Menunggu Persetujuan (Pending)</option>
                        <option value="rejected" {{ old('status', $item->status) === 'rejected' ? 'selected' : '' }}>Perlu Revisi (Rejected)</option>
                        <option value="draft" {{ old('status', $item->status) === 'draft' ? 'selected' : '' }}>Draf</option>
                        <option value="archived" {{ old('status', $item->status) === 'archived' ? 'selected' : '' }}>Arsip</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="summary" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Ringkasan Panduan</label>
                <textarea id="summary" name="summary" rows="3" required class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('summary', $item->summary) }}</textarea>
            </div>
            <div>
                <label for="prerequisites" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Persiapan Awal</label>
                <textarea id="prerequisites" name="prerequisites" rows="2" class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('prerequisites', $item->prerequisites) }}</textarea>
            </div>
            <div>
                <label for="warnings" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Peringatan Keselamatan</label>
                <textarea id="warnings" name="warnings" rows="2" class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('warnings', $item->warnings) }}</textarea>
            </div>
            <div class="pt-4 border-t border-[#eef1f6]">
                <button type="submit" class="min-h-[42px] px-5 py-2.5 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                    Perbarui Panduan
                </button>
            </div>
        </form>
    </div>

    <!-- Kartu 2 & 3: Perkakas & Suku Cadang -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm p-6">
            <div class="pb-3 border-b border-[#eef1f6] mb-4">
                <h2 class="text-base font-extrabold text-[#101a2c]">Perkakas yang Dibutuhkan</h2>
                <p class="text-xs text-[#526075] mt-0.5">Centang alat kerja standar yang wajib disiapkan teknisi atau pengguna.</p>
            </div>
            <form action="{{ route('admin.guides.tools.sync', $item->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="max-h-56 overflow-y-auto space-y-2 pr-1">
                    @foreach($tools as $tool)
                        <label class="flex items-center gap-2.5 p-2.5 bg-[#f8fafc] border border-[#dfe4ec] hover:border-[#11161d] rounded-none text-sm text-[#101a2c] transition-colors">
                            <input type="checkbox" name="tool_ids[]" value="{{ $tool->id }}" {{ $item->tools->contains($tool->id) ? 'checked' : '' }} class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4">
                            <span class="font-semibold">{{ $tool->name }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="min-h-[38px] px-4 py-2 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.7px] rounded-none transition-colors">
                    Simpan Perkakas
                </button>
            </form>
        </div>

        <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm p-6">
            <div class="pb-3 border-b border-[#eef1f6] mb-4">
                <h2 class="text-base font-extrabold text-[#101a2c]">Suku Cadang yang Dibutuhkan</h2>
                <p class="text-xs text-[#526075] mt-0.5">Tautkan komponen pengganti yang berkaitan dengan prosedur ini.</p>
            </div>
            <form action="{{ route('admin.guides.parts.sync', $item->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="max-h-56 overflow-y-auto space-y-2 pr-1">
                    @foreach($parts as $part)
                        <label class="flex items-center gap-2.5 p-2.5 bg-[#f8fafc] border border-[#dfe4ec] hover:border-[#11161d] rounded-none text-sm text-[#101a2c] transition-colors">
                            <input type="checkbox" name="part_ids[]" value="{{ $part->id }}" {{ $item->parts->contains($part->id) ? 'checked' : '' }} class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4">
                            <span class="font-semibold">{{ $part->name }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="min-h-[38px] px-4 py-2 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.7px] rounded-none transition-colors">
                    Simpan Suku Cadang
                </button>
            </form>
        </div>
    </div>

    <!-- Kartu 4: Langkah-Langkah Perbaikan (Gaya Kartu Terstruktur Referensi) -->
    <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm p-6 space-y-5">
        <div class="pb-3 border-b border-[#eef1f6]">
            <h2 class="text-base font-extrabold text-[#101a2c]">Langkah-Langkah Perbaikan ({{ $item->steps->count() }})</h2>
            <p class="text-xs text-[#526075] mt-0.5">Urutan prosedur pembongkaran, penggantian komponen, dan perakitan ulang.</p>
        </div>

        @if($item->steps->isNotEmpty())
            <div class="space-y-3">
                @foreach($item->steps as $step)
                    <div class="p-4 bg-[#f8fafc] border border-[#dfe4ec] rounded-none flex items-start justify-between gap-4">
                        <div class="space-y-1.5 flex-1 min-w-0">
                            <div class="flex items-center gap-2.5">
                                <span class="px-2 py-0.5 bg-[#11161d] text-[#ffad20] font-mono text-xs font-extrabold rounded-none">
                                    #{{ str_pad((string) $step->step_number, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <p class="font-extrabold text-[#101a2c] text-sm">Langkah {{ $step->step_number }}: {{ $step->title }}</p>
                            </div>
                            <p class="text-sm text-[#3e4a5c] leading-relaxed">{{ $step->content }}</p>
                            @if($step->warning)
                                <p class="text-xs font-semibold text-[#7a4b00] bg-[#fff4d6] border-l-2 border-[#ffad20] px-3 py-1.5 rounded-none">
                                    Perhatian: {{ $step->warning }}
                                </p>
                            @endif
                        </div>
                        <form action="{{ route('admin.guides.steps.destroy', [$item->id, $step->id]) }}" method="POST" class="flex-shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.guides.steps.store', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 pt-4 border-t border-[#eef1f6]">
            @csrf
            <h3 class="text-xs font-extrabold uppercase tracking-[1px] text-[#101a2c]">Tambah Langkah Baru</h3>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="step_number" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Urutan</label>
                    <input id="step_number" type="number" name="step_number" min="1" value="{{ $item->steps->count() + 1 }}" required class="mt-1.5 block w-full px-3.5 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
                <div class="sm:col-span-3">
                    <label for="step_title" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Judul Langkah</label>
                    <input id="step_title" type="text" name="title" required placeholder="Contoh: Lepaskan dua baut Pentalobe di sisi bawah" class="mt-1.5 block w-full px-3.5 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
            </div>
            <div>
                <label for="step_content" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Instruksi Detail</label>
                <textarea id="step_content" name="content" rows="3" required class="mt-1.5 block w-full px-3.5 py-2 rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0"></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="step_warning" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Peringatan Langkah (Opsional)</label>
                    <input id="step_warning" type="text" name="warning" class="mt-1.5 block w-full px-3.5 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="step_image" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Foto Instruksi (Opsional)</label>
                    <input id="step_image" type="file" name="image" accept="image/*" class="mt-1.5 block w-full text-xs text-[#3e4a5c] file:mr-3 file:py-2 file:px-3 file:border-0 file:rounded-none file:text-xs file:font-extrabold file:bg-[#11161d] file:text-white hover:file:bg-[#1f2937]">
                </div>
            </div>
            <button type="submit" class="min-h-[40px] px-5 py-2 bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                Tambah Langkah
            </button>
        </form>
    </div>
</div>
@endsection
