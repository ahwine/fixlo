@extends('layouts.public')

@section('title', $flow->name . ' - Cek Gejala Fixlo')

@section('content')
@php
    $progressPercent = min(100, max(10, (int) round(($currentStepNumber / max($totalQuestions, 1)) * 100)));
@endphp

<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-8">

    <div class="pt-10 sm:pt-12 pb-7">
        <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('troubleshoot.index') }}" class="font-bold text-[#245cd7] hover:underline">Cek Gejala</a>
            @if($device)
                <span aria-hidden="true">/</span>
                <a href="{{ route('devices.show', $device->slug) }}" class="font-bold text-[#245cd7] hover:underline">{{ $device->name }}</a>
            @endif
        </nav>
        <h1 class="text-3xl sm:text-[38px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
            {{ $flow->name }}
        </h1>
        <p class="mt-1.5 text-sm sm:text-[15px] text-[#556070]">
            Pemeriksaan singkat{{ $device ? ' · ' . $device->name : '' }}
        </p>
    </div>

    <div class="border border-[#e4e8ee] rounded-xl p-6 sm:p-8 max-w-[750px] mx-auto bg-white">
        @if($question)
            <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2.5 py-1 rounded-[5px]">
                Pertanyaan {{ $currentStepNumber }} dari {{ $totalQuestions }}
            </span>

            <div class="h-[5px] bg-[#e8ebef] my-4 rounded">
                <div class="h-[5px] bg-[#ffad20] rounded transition-all" style="width: {{ $progressPercent }}%"></div>
            </div>

            <h2 class="text-xl sm:text-[26px] font-extrabold text-[#101a2c] tracking-tight leading-snug mb-5">
                {{ $question->question_text }}
            </h2>

            @error('option_id')
                <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-900 text-sm font-medium">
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
                            class="block w-full text-left bg-white hover:bg-[#fff8eb] border border-[#e4e8ee] hover:border-[#ffad20] rounded-[9px] p-4 min-h-[52px] text-sm sm:text-[15px] font-semibold text-[#101a2c] transition-colors"
                        >
                            {{ $opt->label }}
                        </button>
                    @endforeach
                </form>
            @else
                <div class="p-5 rounded-lg bg-[#fff8eb] border border-[#f5d491] text-[#6e4200] text-sm">
                    Pertanyaan ini belum memiliki pilihan jawaban. Tambahkan pilihan jawaban melalui panel Admin.
                </div>
            @endif

            <div class="mt-6 pt-4 border-t border-[#e4e8ee] flex flex-wrap items-center justify-between gap-3 text-xs sm:text-[13px]">
                <div class="flex items-center gap-3">
                    @if(count($answeredHistory) > 0)
                        <form action="{{ route('troubleshoot.process', $flow->slug) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="action" value="back">
                            <button type="submit" class="px-3.5 py-2 min-h-[44px] rounded-lg border border-[#cdd5df] font-bold text-[#101a2c] hover:bg-[#f5f7fa] transition-colors">
                                Pertanyaan sebelumnya
                            </button>
                        </form>
                    @else
                        <a href="{{ route('troubleshoot.index') }}" class="px-3.5 py-2 min-h-[44px] inline-flex items-center rounded-lg border border-[#cdd5df] font-bold text-[#101a2c] hover:bg-[#f5f7fa] transition-colors">
                            Daftar gejala
                        </a>
                    @endif

                    <form action="{{ route('troubleshoot.process', $flow->slug) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="action" value="restart">
                        @if($device)
                            <input type="hidden" name="device_id" value="{{ $device->id }}">
                        @endif
                        <button type="submit" class="py-2 min-h-[44px] font-semibold text-[#556070] hover:text-[#101a2c]">
                            Ulangi dari awal
                        </button>
                    </form>
                </div>

                <a href="{{ route('service-centers.index', ['brand' => $device?->brand_id]) }}" class="font-bold text-[#245cd7] hover:underline py-2">
                    Cari service center resmi
                </a>
            </div>
        @else
            <div class="text-center py-8 space-y-3">
                <h2 class="text-xl font-bold text-[#101a2c]">Alur pemeriksaan belum memiliki pertanyaan</h2>
                <p class="text-sm text-[#556070]">Lengkapi pertanyaan alur ini melalui panel Admin.</p>
                <a href="{{ route('troubleshoot.index') }}" class="inline-flex items-center px-5 py-2.5 min-h-[44px] rounded-lg bg-[#ffad20] text-[#142033] text-sm font-bold">
                    Kembali ke Cek Gejala
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
