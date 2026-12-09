@extends('layouts.public')

@section('title', 'Tulis Panduan - Fixlo')

@section('content')
<div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-10 sm:py-12">
    <div class="max-w-3xl space-y-6">

    <header class="space-y-2">
        <span class="inline-block px-3 py-1 rounded-none bg-[#11161d] text-[#ffad20] text-xs font-extrabold uppercase tracking-[1px]">
            Kontribusi Komunitas
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Tulis Panduan Servis Baru</h1>
        <p class="text-sm text-slate-700 leading-relaxed">
            Bagikan pengalamanmu memperbaiki gadget pada model yang sudah terdaftar. Panduanmu akan berstatus <strong>Menunggu Persetujuan Admin (Pending)</strong> sebelum tampil ke publik agar keamanan langkah tetap terjaga.
        </p>
    </header>

    <div class="bg-white border border-slate-200 rounded-none p-6 sm:p-8">
        <form action="{{ route('community.guides.store') }}" method="POST" class="space-y-5">
            @csrf

            @php
                $deviceSelectOptions = $devices->map(function ($dev) {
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
                <label for="device_id" class="block text-sm font-bold text-slate-800">Pilih Model Perangkat (Wajib)</label>
                <x-fixlo-select
                    id="device_id"
                    name="device_id"
                    class="mt-1.5"
                    placeholder="Pilih kategori / merek / model perangkat"
                    label="Model Perangkat"
                    :required="true"
                    :value="old('device_id', $selectedDeviceId)"
                    :options="$deviceSelectOptions"
                />
                <p class="text-xs text-slate-600 mt-1">Data model dan kategori dikelola oleh Admin untuk mencegah duplikasi.</p>
            </div>

            <div>
                <label for="title" class="block text-sm font-bold text-slate-800">Judul Panduan</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Cara Membersihkan Kipas Nintendo Switch OLED" class="mt-1.5 block w-full rounded-none border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
            </div>

            <div>
                <label for="problem_id" class="block text-sm font-bold text-slate-800">Masalah / Gejala Terkait (Opsional)</label>
                <x-fixlo-select
                    id="problem_id"
                    name="problem_id"
                    class="mt-1.5"
                    placeholder="Pilih gejala yang paling sesuai"
                    label="Masalah / Gejala Terkait"
                    :value="old('problem_id')"
                    :options="$problems"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="difficulty" class="block text-sm font-bold text-slate-800">Tingkat Kesulitan</label>
                    <x-fixlo-select
                        id="difficulty"
                        name="difficulty"
                        class="mt-1.5"
                        label="Tingkat Kesulitan"
                        :required="true"
                        :value="old('difficulty', 'moderate')"
                        :options="[
                            'easy' => 'Mudah',
                            'moderate' => 'Sedang',
                            'advanced' => 'Sulit',
                        ]"
                    />
                </div>
                <div>
                    <label for="risk_level" class="block text-sm font-bold text-slate-800">Tingkat Risiko</label>
                    <x-fixlo-select
                        id="risk_level"
                        name="risk_level"
                        class="mt-1.5"
                        label="Tingkat Risiko"
                        :required="true"
                        :value="old('risk_level', 'low')"
                        :options="[
                            'low' => 'Rendah',
                            'medium' => 'Sedang',
                            'high' => 'Tinggi',
                        ]"
                    />
                </div>
                <div>
                    <label for="estimated_minutes" class="block text-sm font-bold text-slate-800">Estimasi (Menit)</label>
                    <input id="estimated_minutes" type="number" min="5" max="1440" name="estimated_minutes" value="{{ old('estimated_minutes', 45) }}" class="mt-1.5 block w-full rounded-none border-[#cfd6e0] text-sm">
                </div>
            </div>

            <div>
                <label for="summary" class="block text-sm font-bold text-slate-800">Ringkasan Panduan</label>
                <textarea id="summary" name="summary" rows="3" required placeholder="Jelaskan apa yang diperbaiki dan hasil akhir dari panduan ini." class="mt-1.5 block w-full rounded-none border-[#cfd6e0] text-sm">{{ old('summary') }}</textarea>
            </div>

            <div>
                <label for="prerequisites" class="block text-sm font-bold text-slate-800">Persiapan Sebelum Mulai (Opsional)</label>
                <textarea id="prerequisites" name="prerequisites" rows="2" placeholder="Contoh: Matikan perangkat, cadangkan data, kosongkan baterai di bawah 25%." class="mt-1.5 block w-full rounded-none border-[#cfd6e0] text-sm">{{ old('prerequisites') }}</textarea>
            </div>

            <div>
                <label for="warnings" class="block text-sm font-bold text-slate-800">Peringatan Keselamatan (Opsional)</label>
                <textarea id="warnings" name="warnings" rows="2" placeholder="Contoh: Jangan mencongkel baterai lithium dengan benda logam tajam." class="mt-1.5 block w-full rounded-none border-[#cfd6e0] text-sm">{{ old('warnings') }}</textarea>
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Batal</a>
                <button type="submit" class="px-6 py-2.5 min-h-[44px] bg-[#11161d] hover:bg-[#1f2937] text-white font-extrabold uppercase tracking-[0.8px] rounded-none text-xs transition-colors">
                    Simpan &amp; Lanjut Tambah Langkah
                </button>
            </div>
        </form>
    </div>

    </div>
</div>
@endsection
