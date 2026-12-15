@extends('layouts.admin')
@section('title', 'Kelola Perangkat - Admin Fixlo')
@section('breadcrumb', 'Kelola Perangkat')

@section('content')
<div class="space-y-8 max-w-5xl">
    <!-- Kartu 1: Informasi Utama Perangkat -->
    <div class="mt-5 bg-white border border-[#d8dee8] rounded-none shadow-sm">
        <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Kelola Perangkat: {{ $item->name }}</h1>
                <p class="text-xs text-[#bac7da] mt-0.5">Perbarui identitas model, spesifikasi teknis, gejala umum, dan skor kemudahan perbaikan.</p>
            </div>
            <a
                href="{{ route('admin.devices.index') }}"
                class="min-h-[36px] px-3.5 py-1.5 inline-flex items-center border border-[#3a4d70] hover:border-white text-xs font-bold text-white rounded-none transition-colors"
            >
                Kembali ke daftar
            </a>
        </div>

        <form action="{{ route('admin.devices.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Nama Perangkat</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="slug" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Slug URL</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white font-mono text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="device_category_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Kategori Perangkat</label>
                    <x-fixlo-select
                        id="device_category_id"
                        name="device_category_id"
                        class="mt-1.5"
                        placeholder="Pilih Kategori"
                        label="Kategori Perangkat"
                        :required="true"
                        :value="old('device_category_id', $item->device_category_id)"
                        :options="$categories"
                    />
                </div>
                <div>
                    <label for="brand_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Merek</label>
                    <x-fixlo-select
                        id="brand_id"
                        name="brand_id"
                        class="mt-1.5"
                        placeholder="Pilih Merek"
                        label="Merek"
                        :required="true"
                        :value="old('brand_id', $item->brand_id)"
                        :options="$brands"
                    />
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="series" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Seri Model (Opsional)</label>
                    <input id="series" type="text" name="series" value="{{ old('series', $item->series) }}" placeholder="Contoh: Acer Nitro" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] placeholder-[#526075] focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="model_number" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Nomor Model</label>
                    <input id="model_number" type="text" name="model_number" value="{{ old('model_number', $item->model_number) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white font-mono text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="release_year" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Tahun Rilis</label>
                    <input id="release_year" type="number" name="release_year" value="{{ old('release_year', $item->release_year) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                </div>
            </div>
            <div>
                <label for="description" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Deskripsi Perangkat</label>
                <textarea id="description" name="description" rows="3" class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('description', $item->description) }}</textarea>
            </div>
            @php
                $specsText = is_array($item->specifications)
                    ? collect($item->specifications)->map(fn ($v, $k) => "$k: $v")->implode("\n")
                    : '';
            @endphp
            <div>
                <label for="specifications_text" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Spesifikasi Ringkas (Kunci: Nilai per baris)</label>
                <textarea id="specifications_text" name="specifications_text" rows="4" class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white font-mono text-xs sm:text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('specifications_text', $specsText) }}</textarea>
            </div>
            <div>
                <label for="image" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Ganti Foto Perangkat (Opsional)</label>
                <input id="image" type="file" name="image" accept="image/*" class="mt-1.5 block w-full text-sm text-[#3e4a5c] file:mr-3 file:py-2 file:px-3.5 file:border-0 file:rounded-none file:text-xs file:font-extrabold file:bg-[#11161d] file:text-white hover:file:bg-[#1f2937]">
            </div>
            <div class="flex items-center gap-2.5 pt-1">
                <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active) ? 'checked' : '' }} class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4">
                <label for="is_active" class="text-sm font-semibold text-[#101a2c]">Aktif di katalog publik</label>
            </div>
            <div class="pt-4 border-t border-[#eef1f6]">
                <button type="submit" class="min-h-[42px] px-5 py-2.5 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                    Perbarui Perangkat
                </button>
            </div>
        </form>
    </div>

    <!-- Kartu 2: Pemetaan Masalah Umum -->
    <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm p-6">
        <div class="pb-4 border-b border-[#eef1f6]">
            <h2 class="text-base font-extrabold text-[#101a2c]">Masalah Umum pada Perangkat Ini</h2>
            <p class="text-xs text-[#526075] mt-0.5">Hubungkan gejala kerusakan yang sering muncul pada model {{ $item->name }}.</p>
        </div>
        <form action="{{ route('admin.devices.problems.sync', $item->id) }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                @foreach($problems as $prob)
                    <label class="fixlo-card-interactive flex items-center gap-2.5 p-3 text-sm">
                        <input type="checkbox" name="problem_ids[]" value="{{ $prob->id }}" {{ $item->problems->contains($prob->id) ? 'checked' : '' }} class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4">
                        <span class="font-semibold text-[#101a2c]">{{ $prob->name }}</span>
                    </label>
                @endforeach
            </div>
            <button type="submit" class="min-h-[40px] px-4 py-2 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                Simpan Masalah Perangkat
            </button>
        </form>
    </div>

    <!-- Kartu 3: Skor Kemudahan Perbaikan per Komponen (Gaya Kartu Terstruktur Referensi) -->
    <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm p-6 space-y-5">
        <div class="pb-3 border-b border-[#eef1f6]">
            <h2 class="text-base font-extrabold text-[#101a2c]">Skor Kemudahan Perbaikan per Komponen</h2>
            <p class="text-xs text-[#526075] mt-0.5">Nilai indeks keterjangkauan servis dari 0.0 (sulit dibongkar) hingga 10.0 (modular & mudah diganti).</p>
        </div>

        @if($item->repairabilityScores->isNotEmpty())
            <div class="space-y-3">
                @foreach($item->repairabilityScores as $score)
                    @php
                        $scoreVal = (float) $score->score;
                        $scorePct = min(100, max(0, (int) round($scoreVal * 10)));
                        $scoreHex = $scoreVal >= 7 ? '#047857' : ($scoreVal >= 4 ? '#ffad20' : '#be123c');
                        $scoreSummary = $scoreVal >= 7
                            ? 'Modular & mudah diganti mandiri'
                            : ($scoreVal >= 4 ? 'Butuh ketelitian & alat pembuka presisi' : 'Pembongkaran berisiko tinggi');
                    @endphp
                    <div class="p-4 bg-[#f8fafc] border border-[#dfe4ec] rounded-none flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div
                            tabindex="0"
                            data-tip-title="{{ $score->component_name }}"
                            data-tip-swatch="{{ $scoreHex }}"
                            data-tip-text="Skor Servis: {{ number_format($scoreVal, 1) }} / 10 ({{ $scorePct }}%)"
                            data-tip-sub="{{ $scoreSummary }}"
                            data-tip-pos="top"
                            class="flex-1 min-w-0 cursor-help"
                        >
                            <div class="flex items-center gap-2.5">
                                <span class="font-extrabold text-sm text-[#101a2c]">{{ $score->component_name }}</span>
                                <span class="px-2 py-0.5 bg-[#11161d] text-[#ffad20] font-mono font-extrabold text-xs rounded-none">
                                    {{ number_format($scoreVal, 1) }} / 10
                                </span>
                            </div>
                            @if($score->reason)
                                <p class="text-xs text-[#526075] mt-1">{{ $score->reason }}</p>
                            @endif
                            <div class="mt-2 w-full max-w-xs h-1.5 bg-[#dfe4ec] rounded-none overflow-hidden">
                                <div class="h-full rounded-none {{ $scoreVal >= 7 ? 'bg-emerald-700' : ($scoreVal >= 4 ? 'bg-[#ffad20]' : 'bg-rose-700') }}" style="width: {{ $scorePct }}%;"></div>
                            </div>
                        </div>
                        <form action="{{ route('admin.devices.scores.destroy', [$item->id, $score->id]) }}" method="POST" class="flex-shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus Skor</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.devices.scores.store', $item->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-4 border-t border-[#eef1f6]">
            @csrf
            <div class="sm:col-span-4">
                <label for="component_name" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Komponen</label>
                <input id="component_name" type="text" name="component_name" required placeholder="Contoh: Baterai / Layar" class="mt-1.5 block w-full px-3 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
            </div>
            <div class="sm:col-span-2">
                <label for="score" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Skor (0-10)</label>
                <input id="score" type="number" step="0.5" min="0" max="10" name="score" required placeholder="7.5" class="mt-1.5 block w-full px-3 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
            </div>
            <div class="sm:col-span-4">
                <label for="reason" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Catatan Teknis</label>
                <input id="reason" type="text" name="reason" placeholder="Perekat baterai mudah ditarik" class="mt-1.5 block w-full px-3 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
            </div>
            <div class="sm:col-span-2 flex items-end">
                <button type="submit" class="w-full min-h-[40px] px-4 py-2 bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                    Tambah
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
