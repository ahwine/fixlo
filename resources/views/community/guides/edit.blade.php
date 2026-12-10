@extends('layouts.public')

@section('title', 'Edit Panduan - Fixlo')

@section('content')
<div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-10 sm:py-12">
    <div class="max-w-4xl space-y-8">

    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1.5">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="px-2.5 py-0.5 rounded-none bg-[#11161d] text-[#ffad20] font-extrabold uppercase tracking-wider">Kontribusi Komunitas</span>
                @if($guide->status === 'published')
                    <span class="px-2.5 py-0.5 rounded-none bg-emerald-700 text-white font-extrabold uppercase tracking-wider">Terbit (Disetujui)</span>
                @elseif($guide->status === 'pending')
                    <span class="px-2.5 py-0.5 rounded-none bg-[#ffad20] text-[#11161d] font-extrabold uppercase tracking-wider">Menunggu Persetujuan Admin</span>
                @elseif($guide->status === 'rejected')
                    <span class="px-2.5 py-0.5 rounded-none bg-rose-700 text-white font-extrabold uppercase tracking-wider">Perlu Revisi</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-none bg-slate-200 text-slate-800 font-extrabold uppercase tracking-wider">{{ ucfirst($guide->status) }}</span>
                @endif
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $guide->title }}</h1>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('repair-guides.show', $guide->slug) }}" class="px-4 py-2 min-h-[44px] inline-flex items-center rounded-none border border-[#cfd6e0] hover:border-[#11161d] bg-white text-xs font-extrabold uppercase tracking-[0.7px] text-[#101a2c] hover:bg-[#f2f4f8]">
                Pratinjau Panduan
            </a>
            <a href="{{ route('dashboard') }}" class="text-xs font-bold text-blue-700 hover:underline">Akun Saya</a>
        </div>
    </header>

    @if($guide->moderation_notes)
        <div class="p-4 rounded-none bg-amber-50 border border-amber-200 text-amber-950 text-sm">
            <p class="font-bold">Catatan Moderator Admin:</p>
            <p class="mt-1">{{ $guide->moderation_notes }}</p>
        </div>
    @endif

    <!-- Form Informasi Utama -->
    <section class="bg-white border border-slate-200 rounded-none p-6 space-y-4">
        <h2 class="text-lg font-bold text-slate-900">1. Informasi Utama Panduan</h2>
        <form action="{{ route('community.guides.update', $guide->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            @php
                $editDeviceOptions = $devices->map(function ($dev) {
                    $brandName = trim((string) ($dev->brand?->name ?? ''));
                    $devName = trim((string) $dev->name);
                    $display = ($brandName !== '' && ! str_starts_with(strtolower($devName), strtolower($brandName)))
                        ? $brandName.' - '.$devName
                        : $devName;

                    return [
                        'value' => (string) $dev->id,
                        'label' => $display.($dev->model_number ? ' ('.$dev->model_number.')' : ''),
                        'icon' => $dev->category?->slug ?? $dev->category?->name ?? 'handphone',
                        'keywords' => trim(($dev->category?->name ?? '').' '.$brandName),
                    ];
                })->all();
            @endphp

            <div>
                <label for="device_id" class="block text-sm font-bold text-slate-800">Model Perangkat</label>
                <x-fixlo-select
                    id="device_id"
                    name="device_id"
                    class="mt-1"
                    label="Model Perangkat"
                    :required="true"
                    :value="old('device_id', $guide->device_id)"
                    :options="$editDeviceOptions"
                />
            </div>

            <div>
                <label for="title" class="block text-sm font-bold text-slate-800">Judul Panduan</label>
                <input id="title" type="text" name="title" value="{{ old('title', $guide->title) }}" required class="mt-1 block w-full rounded-none border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="problem_id" class="block text-sm font-bold text-slate-800">Gejala</label>
                    <x-fixlo-select
                        id="problem_id"
                        name="problem_id"
                        class="mt-1"
                        placeholder="Opsional"
                        label="Gejala"
                        :value="old('problem_id', $guide->problem_id)"
                        :options="$problems"
                    />
                </div>
                <div>
                    <label for="difficulty" class="block text-sm font-bold text-slate-800">Kesulitan</label>
                    <x-fixlo-select
                        id="difficulty"
                        name="difficulty"
                        class="mt-1"
                        label="Kesulitan"
                        :required="true"
                        :value="old('difficulty', $guide->difficulty)"
                        :options="[
                            'easy' => 'Mudah',
                            'moderate' => 'Sedang',
                            'advanced' => 'Sulit',
                        ]"
                    />
                </div>
                <div>
                    <label for="risk_level" class="block text-sm font-bold text-slate-800">Risiko</label>
                    <x-fixlo-select
                        id="risk_level"
                        name="risk_level"
                        class="mt-1"
                        label="Risiko"
                        :required="true"
                        :value="old('risk_level', $guide->risk_level)"
                        :options="[
                            'low' => 'Rendah',
                            'medium' => 'Sedang',
                            'high' => 'Tinggi',
                        ]"
                    />
                </div>
                <div>
                    <label for="estimated_minutes" class="block text-sm font-bold text-slate-800">Menit</label>
                    <input id="estimated_minutes" type="number" min="5" max="1440" name="estimated_minutes" value="{{ old('estimated_minutes', $guide->estimated_minutes) }}" class="mt-1 block w-full rounded-none border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
            </div>

            <div>
                <label for="summary" class="block text-sm font-bold text-slate-800">Ringkasan</label>
                <textarea id="summary" name="summary" rows="3" required class="mt-1 block w-full rounded-none border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">{{ old('summary', $guide->summary) }}</textarea>
            </div>
            <div>
                <label for="prerequisites" class="block text-sm font-bold text-slate-800">Persiapan Awal</label>
                <textarea id="prerequisites" name="prerequisites" rows="2" class="mt-1 block w-full rounded-none border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">{{ old('prerequisites', $guide->prerequisites) }}</textarea>
            </div>
            <div>
                <label for="warnings" class="block text-sm font-bold text-slate-800">Peringatan Keselamatan</label>
                <textarea id="warnings" name="warnings" rows="2" class="mt-1 block w-full rounded-none border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">{{ old('warnings', $guide->warnings) }}</textarea>
            </div>

            <button type="submit" class="px-5 py-2.5 min-h-[44px] bg-[#11161d] hover:bg-[#1f2937] text-white font-extrabold text-xs uppercase tracking-[0.8px] rounded-none">
                Simpan Perubahan Panduan
            </button>
        </form>
    </section>

    <!-- Perkakas & Suku Cadang -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-none p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900">2. Perkakas yang Dibutuhkan</h2>
            <form action="{{ route('community.guides.tools.sync', $guide->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="max-h-56 overflow-y-auto space-y-2 pr-1">
                    @foreach($tools as $tool)
                        <label class="fixlo-card-interactive flex items-center gap-2.5 p-2.5 text-sm text-[#101a2c]">
                            <input type="checkbox" name="tool_ids[]" value="{{ $tool->id }}" {{ $guide->tools->contains($tool->id) ? 'checked' : '' }} class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4">
                            <span class="font-semibold">{{ $tool->name }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="px-4 py-2 min-h-[44px] bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.7px] rounded-none">Simpan Perkakas</button>
            </form>
        </div>

        <div class="bg-white border border-slate-200 rounded-none p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900">3. Suku Cadang (Sparepart)</h2>
            <form action="{{ route('community.guides.parts.sync', $guide->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="max-h-56 overflow-y-auto space-y-2 pr-1">
                    @foreach($parts as $part)
                        <label class="fixlo-card-interactive flex items-center gap-2.5 p-2.5 text-sm text-[#101a2c]">
                            <input type="checkbox" name="part_ids[]" value="{{ $part->id }}" {{ $guide->parts->contains($part->id) ? 'checked' : '' }} class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4">
                            <span class="font-semibold">{{ $part->name }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="px-4 py-2 min-h-[44px] bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.7px] rounded-none">Simpan Suku Cadang</button>
            </form>
        </div>
    </section>

    <!-- Langkah Perbaikan -->
    <section class="bg-white border border-slate-200 rounded-none p-6 space-y-5">
        <h2 class="text-lg font-bold text-slate-900">4. Langkah-Langkah Perbaikan ({{ $guide->steps->count() }})</h2>
        @if($guide->steps->isNotEmpty())
            <div class="space-y-3">
                @foreach($guide->steps as $step)
                    <div class="p-4 border border-slate-200 rounded-none flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <p class="font-bold text-slate-900 text-sm">Langkah {{ $step->step_number }}: {{ $step->title }}</p>
                            <p class="text-sm text-slate-700">{{ $step->content }}</p>
                            @if($step->warning)
                                <p class="text-xs text-amber-900 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-none">Perhatian: {{ $step->warning }}</p>
                            @endif
                        </div>
                        <form action="{{ route('community.guides.steps.destroy', [$guide->id, $step->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-700 hover:underline font-bold">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('community.guides.steps.store', $guide->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 pt-4 border-t border-slate-200">
            @csrf
            <h3 class="text-sm font-bold text-slate-900">Tambah Langkah Baru</h3>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="step_number" class="block text-xs font-bold text-slate-700">Nomor Langkah</label>
                    <input id="step_number" type="number" name="step_number" min="1" value="{{ $guide->steps->count() + 1 }}" required class="mt-1 block w-full rounded-none border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
                <div class="sm:col-span-3">
                    <label for="step_title" class="block text-xs font-bold text-slate-700">Judul Langkah</label>
                    <input id="step_title" type="text" name="title" required placeholder="Contoh: Lepas sekrup penutup belakang" class="mt-1 block w-full rounded-none border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
            </div>
            <div>
                <label for="step_content" class="block text-xs font-bold text-slate-700">Instruksi Detail</label>
                <textarea id="step_content" name="content" rows="3" required class="mt-1 block w-full rounded-none border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0"></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="step_warning" class="block text-xs font-bold text-slate-700">Peringatan (Opsional)</label>
                    <input id="step_warning" type="text" name="warning" class="mt-1 block w-full rounded-none border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="step_image" class="block text-xs font-bold text-slate-700">Foto Langkah (Opsional)</label>
                    <input id="step_image" type="file" name="image" accept="image/*" class="mt-1 block w-full text-xs text-slate-700">
                </div>
            </div>
            <button type="submit" class="px-5 py-2.5 min-h-[44px] bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none">
                Tambah Langkah
            </button>
        </form>
    </section>

    </div>
</div>
@endsection
