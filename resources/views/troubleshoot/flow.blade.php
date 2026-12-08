@extends('layouts.public')

@section('title', $flow->name . ' - Cek Gejala Fixlo')

@section('content')
@php
    $progressPercent = min(100, max(10, (int) round(($currentStepNumber / max($totalQuestions, 1)) * 100)));
@endphp

<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-7 sm:py-9">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3 flex flex-wrap items-center gap-1.5 font-semibold">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('troubleshoot.index') }}" class="font-bold text-[#245cd7] hover:underline">Cek Gejala</a>
            @if($device)
                <span aria-hidden="true">/</span>
                <a href="{{ route('devices.show', $device->slug) }}" class="font-bold text-[#245cd7] hover:underline">{{ $device->name }}</a>
            @endif
        </nav>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
            {{ $flow->name }}
        </h1>
        <p class="mt-1.5 text-sm text-[#4b5668]">
            Pemeriksaan gejala bertahap{{ $device ? ' · ' . $device->name : '' }}
        </p>
    </div>
</div>

<!-- Workspace 2 Kolom Menyebar (Tidak Menumpuk di Tengah) -->
<div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-8 sm:py-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

    <div class="lg:col-span-8 border border-[#dfe4ec] rounded-[3px] p-6 sm:p-8 bg-white">
        @if($question)
            <div class="flex items-center justify-between gap-2">
                <span class="inline-block bg-[#f1f4f8] border border-[#dfe4ec] text-[#3e4a5c] text-[11px] font-extrabold px-2.5 py-0.5 rounded-[2px]">
                    Pertanyaan {{ $currentStepNumber }} dari {{ $totalQuestions }}
                </span>
                <span class="text-xs font-mono font-bold text-[#4b5668]">{{ $progressPercent }}%</span>
            </div>

            <div class="h-1.5 bg-[#e5e9f0] my-4 rounded-none">
                <div class="h-1.5 bg-[#ffad20] transition-all" style="width: {{ $progressPercent }}%"></div>
            </div>

            <h2 class="text-xl sm:text-[26px] font-extrabold text-[#101a2c] tracking-tight leading-snug mb-5">
                {{ $question->question_text }}
            </h2>

            @error('option_id')
                <div class="mb-4 p-3 rounded-[3px] bg-rose-50 border border-rose-300 text-rose-900 text-sm font-semibold">
                    {{ $message }}
                </div>
            @enderror

            @if($question->options->isNotEmpty())
                <form action="{{ route('troubleshoot.process', $flow->slug) }}" method="POST" class="space-y-2.5">
                    @csrf
                    <input type="hidden" name="action" value="next">
                    <input type="hidden" name="question_id" value="{{ $question->id }}">
                    @if($device)
                        <input type="hidden" name="device_id" value="{{ $device->id }}">
                    @endif

                    @foreach($question->options as $opt)
                        <button
                            type="submit"
                            name="option_id"
                            value="{{ $opt->id }}"
                            class="block w-full text-left bg-white hover:bg-[#fff8eb] border border-[#cfd6e0] hover:border-[#101a2c] rounded-[3px] p-4 min-h-[52px] text-sm sm:text-[15px] font-bold text-[#101a2c] transition-colors"
                        >
                            {{ $opt->label }}
                        </button>
                    @endforeach
                </form>
            @else
                <div class="p-5 rounded-[3px] bg-[#fff8eb] border border-[#e5c174] text-[#6e4200] text-sm">
                    Pertanyaan ini belum memiliki pilihan jawaban. Tambahkan pilihan jawaban melalui panel Admin.
                </div>
            @endif

            <div class="mt-6 pt-4 border-t border-[#dfe4ec] flex flex-wrap items-center justify-between gap-3 text-xs sm:text-[13px]">
                <div class="flex items-center gap-3">
                    @if(count($answeredHistory) > 0)
                        <form action="{{ route('troubleshoot.process', $flow->slug) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="action" value="back">
                            <button type="submit" class="px-3.5 py-2 min-h-[44px] rounded-[3px] border border-[#cfd6e0] font-extrabold text-[#101a2c] hover:bg-[#f4f6f9] transition-colors">
                                Pertanyaan sebelumnya
                            </button>
                        </form>
                    @else
                        <a href="{{ route('troubleshoot.index') }}" class="px-3.5 py-2 min-h-[44px] inline-flex items-center rounded-[3px] border border-[#cfd6e0] font-extrabold text-[#101a2c] hover:bg-[#f4f6f9] transition-colors">
                            Daftar gejala
                        </a>
                    @endif

                    <form action="{{ route('troubleshoot.process', $flow->slug) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="action" value="restart">
                        @if($device)
                            <input type="hidden" name="device_id" value="{{ $device->id }}">
                        @endif
                        <button type="submit" class="py-2 min-h-[44px] font-bold text-[#4b5668] hover:text-[#101a2c]">
                            Ulangi dari awal
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="py-8 space-y-3">
                <h2 class="text-xl font-extrabold text-[#101a2c]">Alur pemeriksaan belum memiliki pertanyaan</h2>
                <p class="text-sm text-[#4b5668]">Lengkapi pertanyaan alur ini melalui panel Admin.</p>
                <a href="{{ route('troubleshoot.index') }}" class="inline-flex items-center px-5 py-2.5 min-h-[44px] rounded-[3px] bg-[#ffad20] text-[#101a2c] text-sm font-extrabold">
                    Kembali ke Cek Gejala
                </a>
            </div>
        @endif
    </div>

    <aside class="lg:col-span-4 space-y-5">
        <div class="bg-[#f4f6f9] border border-[#dfe4ec] rounded-[3px] p-5 space-y-3">
            <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Riwayat Jawaban</h2>
            @if(!empty($answeredHistory))
                <ol class="space-y-2.5 text-xs sm:text-[13px] border-t border-[#dfe4ec] pt-3">
                    @foreach($answeredHistory as $index => $entry)
                        <li>
                            <span class="text-[#4b5668]">{{ $index + 1 }}. {{ $entry['question']->question_text }}</span>
                            <span class="block font-extrabold text-[#101a2c] mt-0.5">{{ $entry['option']->label }}</span>
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="text-xs text-[#4b5668] border-t border-[#dfe4ec] pt-3">
                    Pilih jawaban pada panel kiri untuk merekam jejak pemeriksaan awal.
                </p>
            @endif
        </div>

        <div class="bg-[#fff8eb] border border-[#e5c174] rounded-[3px] p-5 space-y-2">
            <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#6e4200]">Batas Keselamatan</h2>
            <p class="text-xs sm:text-[13px] text-[#6e4200] leading-relaxed">
                Hentikan penggunaan dan jangan membongkar sendiri jika baterai menggembung, muncul asap, bau terbakar, atau perangkat baru terkena cairan.
            </p>
            <a href="{{ route('service-centers.index', ['brand' => $device?->brand_id]) }}" class="inline-block pt-1 text-xs font-extrabold text-[#245cd7] hover:underline">
                Cari service center resmi
            </a>
        </div>
    </aside>

</div>
@endsection
