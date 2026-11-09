@extends('layouts.public')

@section('title', 'Diagnosa: ' . $flow->name . ' - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-6">

    <!-- Breadcrumb & Navigasi Tahapan -->
    <div class="space-y-4">
        <div class="text-xs sm:text-sm text-slate-500 font-medium flex items-center gap-2">
            <a href="/devices" class="hover:text-blue-600">Perangkat</a>
            <span>/</span>
            <span class="text-slate-800 font-bold">{{ $flow->name }}</span>
        </div>

        <!-- 3 Tahapan Indikator -->
        <div class="flex items-center gap-2 sm:gap-3 text-xs sm:text-sm">
            <span class="bg-blue-600 text-white font-semibold px-4 py-1.5 rounded-full shadow-sm">
                1 Perangkat
            </span>
            <span class="bg-blue-600 text-white font-semibold px-4 py-1.5 rounded-full shadow-sm">
                2 Kenali masalah
            </span>
            <span class="bg-slate-200 text-slate-500 font-semibold px-4 py-1.5 rounded-full">
                3 Solusi
            </span>
        </div>
    </div>

    <!-- Layout 2 Kolom (Sesuai Foto 2) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

        <!-- Kolom Kiri: Pertanyaan Aktif (2 Kolom Lebar) -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-sm">
            <form action="/troubleshoot/f/{{ $flow->slug }}" method="POST">
                @csrf
                @if($device_id)
                    <input type="hidden" name="device_id" value="{{ $device_id }}">
                @endif

                @php
                    $questions = $flow->questions;
                    $hasQuestions = $questions && $questions->count() > 0;
                    $firstQuestion = $hasQuestions ? $questions->first() : null;
                @endphp

                <!-- Header Pertanyaan -->
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600 block mb-2">
                    PERTANYAAN 2 DARI 4
                </span>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-snug mb-3">
                    {{ $firstQuestion ? $firstQuestion->question_text : 'Apakah baterai tetap turun cepat saat layar mati?' }}
                </h1>

                <p class="text-sm text-slate-500 mb-8">
                    Buka Pengaturan, Baterai, lalu lihat penggunaan 24 jam terakhir.
                </p>

                <!-- Pilihan Jawaban -->
                <div class="space-y-3.5 mb-10">
                    @if($hasQuestions && $firstQuestion->options->count() > 0)
                        @foreach($firstQuestion->options as $idx => $opt)
                            <label class="flex items-center p-4 border {{ $idx == 0 ? 'border-2 border-blue-600 bg-blue-50/40' : 'border-slate-200 bg-white' }} rounded-xl cursor-pointer hover:border-blue-400 transition-all">
                                <input type="radio" name="answer" value="{{ $opt->value }}" class="text-blue-600 focus:ring-blue-500 h-4 w-4 border-slate-300" {{ $idx == 0 ? 'checked' : '' }}>
                                <span class="ml-3.5 text-sm font-semibold text-slate-900">
                                    {{ $opt->label }}
                                </span>
                            </label>
                        @endforeach
                    @else
                        <!-- Preset sesuai Foto 2 jika belum ada opsi di DB -->
                        <label class="flex items-center p-4 border-2 border-blue-600 bg-blue-50/40 rounded-xl cursor-pointer hover:border-blue-500 transition-all">
                            <input type="radio" name="answer" value="yes" class="text-blue-600 focus:ring-blue-500 h-4 w-4 border-slate-300" checked>
                            <span class="ml-3.5 text-sm font-semibold text-slate-900">
                                Ya, turun lebih dari 10% per jam
                            </span>
                        </label>

                        <label class="flex items-center p-4 border border-slate-200 bg-white rounded-xl cursor-pointer hover:border-slate-300 transition-all">
                            <input type="radio" name="answer" value="no" class="text-blue-600 focus:ring-blue-500 h-4 w-4 border-slate-300">
                            <span class="ml-3.5 text-sm font-semibold text-slate-800">
                                Tidak, hanya saat dipakai
                            </span>
                        </label>

                        <label class="flex items-center p-4 border border-slate-200 bg-white rounded-xl cursor-pointer hover:border-slate-300 transition-all">
                            <input type="radio" name="answer" value="not_sure" class="text-blue-600 focus:ring-blue-500 h-4 w-4 border-slate-300">
                            <span class="ml-3.5 text-sm font-semibold text-slate-800">
                                Saya tidak yakin cara mengeceknya
                            </span>
                        </label>
                    @endif
                </div>

                <!-- Tombol Navigasi Bawah -->
                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <a href="javascript:history.back()" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition-colors">
                        Kembali
                    </a>
                    <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-8 py-2.5 rounded-lg text-sm transition-all shadow-sm">
                        Lanjut
                    </button>
                </div>
            </form>
        </div>

        <!-- Kolom Kanan: Sidebar Bantuan & Info (1 Kolom) -->
        <div class="space-y-6">

            <!-- Card: Jawaban Kamu -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-3">Jawaban kamu</h3>
                <div class="text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                    1. Charger asli sudah dicoba: <span class="font-bold text-slate-900">Ya</span>
                </div>
            </div>

            <!-- Card: Keselamatan -->
            <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-sm font-bold text-amber-900 mb-2">Keselamatan</h3>
                <p class="text-xs sm:text-sm text-amber-900/80 leading-relaxed">
                    Matikan perangkat sebelum membongkar. Baterai yang menggembung harus ditangani teknisi.
                </p>
            </div>

            <!-- Card: Ragu atau tidak sanggup? -->
            <div class="bg-[#0c1527] text-white rounded-2xl p-6 shadow-sm">
                <h3 class="text-sm font-bold text-white mb-2">Ragu atau tidak sanggup?</h3>
                <a href="/service-centers" class="text-sm font-bold text-amber-400 hover:text-amber-300 transition-colors inline-flex items-center gap-1">
                    Cari service center resmi &rarr;
                </a>
            </div>

        </div>

    </div>

</div>
@endsection
