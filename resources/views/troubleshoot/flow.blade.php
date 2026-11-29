@extends('layouts.public')

@section('title', 'Diagnosa: ' . $flow->name . ' - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-6">

    <div class="space-y-4">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-slate-600 font-medium flex flex-wrap items-center gap-2">
            <a href="{{ route('troubleshoot.index') }}" class="hover:text-blue-600">Diagnosa</a>
            <span>/</span>
            @if($device)
                <a href="{{ route('devices.show', $device->slug) }}" class="hover:text-blue-600">{{ $device->name }}</a>
                <span>/</span>
            @endif
            <span class="text-slate-900 font-bold">{{ $flow->name }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs sm:text-sm">
            <span class="bg-slate-200 text-slate-800 font-semibold px-4 py-1.5 rounded-full">
                1 Perangkat{{ $device ? ': ' . $device->name : '' }}
            </span>
            <span class="bg-blue-600 text-white font-semibold px-4 py-1.5 rounded-full">
                2 Kenali masalah
            </span>
            <span class="bg-slate-200 text-slate-700 font-semibold px-4 py-1.5 rounded-full">
                3 Kemungkinan solusi
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-6 sm:p-10">
            @if($question)
                <form action="{{ route('troubleshoot.process', $flow->slug) }}" method="POST">
                    @csrf
                    @if($device)
                        <input type="hidden" name="device_id" value="{{ $device->id }}">
                    @endif
                    <input type="hidden" name="question_id" value="{{ $question->id }}">

                    <span class="text-xs font-bold uppercase tracking-wider text-blue-700 block mb-2">
                        Pertanyaan {{ $currentStepNumber }} dari {{ $totalQuestions }}
                    </span>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-snug mb-6">
                        {{ $question->question_text }}
                    </h1>

                    @error('option_id')
                        <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
                            {{ $message }}
                        </div>
                    @enderror

                    @if($question->options->isNotEmpty())
                        <fieldset class="space-y-3 mb-8">
                            <legend class="sr-only">Pilih jawaban yang paling sesuai</legend>
                            @foreach($question->options as $idx => $opt)
                                <label for="opt-{{ $opt->id }}" class="flex items-center p-4 min-h-[52px] border border-slate-300 rounded-xl hover:border-blue-500 has-[:checked]:border-2 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/50 transition-colors">
                                    <input
                                        id="opt-{{ $opt->id }}"
                                        type="radio"
                                        name="option_id"
                                        value="{{ $opt->id }}"
                                        class="text-blue-600 focus:ring-blue-500 h-4 w-4 border-slate-400"
                                        {{ $idx === 0 ? 'checked' : '' }}
                                    >
                                    <span class="ml-3.5 text-sm font-semibold text-slate-900">
                                        {{ $opt->label }}
                                    </span>
                                </label>
                            @endforeach
                        </fieldset>
                    @else
                        <div class="p-6 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm mb-8">
                            Pertanyaan ini belum memiliki pilihan jawaban. Tambahkan pilihan jawaban melalui panel Admin.
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-5 border-t border-slate-200">
                        <div class="flex items-center gap-3">
                            @if(count($answeredHistory) > 0)
                                <button type="submit" name="action" value="back" formnovalidate class="px-4 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                                    Kembali
                                </button>
                            @else
                                <a href="{{ route('troubleshoot.index') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-lg border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                                    Daftar Diagnosa
                                </a>
                            @endif

                            <button type="submit" name="action" value="restart" formnovalidate class="px-3 py-2.5 min-h-[44px] text-sm font-semibold text-slate-600 hover:text-slate-900">
                                Ulangi
                            </button>
                        </div>

                        @if($question->options->isNotEmpty())
                            <button type="submit" name="action" value="next" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-8 py-2.5 min-h-[44px] rounded-lg text-sm transition-colors">
                                Lanjut
                            </button>
                        @endif
                    </div>
                </form>
            @else
                <div class="text-center py-10 space-y-3">
                    <h1 class="text-xl font-bold text-slate-900">Alur diagnosa belum memiliki pertanyaan</h1>
                    <p class="text-sm text-slate-600">Silakan lengkapi pertanyaan alur diagnosa ini melalui panel Admin.</p>
                    <a href="{{ route('troubleshoot.index') }}" class="inline-block px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-bold">Kembali ke Daftar Diagnosa</a>
                </div>
            @endif
        </div>

        <aside class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-3">
                <h2 class="text-sm font-bold text-slate-900">Jawaban Kamu</h2>
                @if(!empty($answeredHistory))
                    <ol class="space-y-2.5 text-xs sm:text-sm text-slate-700 border-t border-slate-100 pt-3">
                        @foreach($answeredHistory as $index => $entry)
                            <li>
                                <span class="text-slate-600">{{ $index + 1 }}. {{ $entry['question']->question_text }}</span>
                                <span class="block font-bold text-slate-900 mt-0.5">{{ $entry['option']->label }}</span>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="text-xs text-slate-600 border-t border-slate-100 pt-3">Belum ada jawaban tercatat. Jawab pertanyaan di sebelah kiri untuk memulai.</p>
                @endif
            </div>

            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 space-y-2">
                <h2 class="text-sm font-bold text-amber-950">Catatan Keselamatan</h2>
                <p class="text-xs sm:text-sm text-amber-900 leading-relaxed">
                    Matikan perangkat dan cabut kabel daya sebelum memeriksa bagian dalam. Jika baterai menggembung atau tercium bau terbakar, jangan lanjutkan pembongkaran sendiri.
                </p>
            </div>

            <div class="bg-[#0c1527] text-white rounded-2xl p-6 space-y-3">
                <h2 class="text-sm font-bold text-white">Butuh pemeriksaan langsung?</h2>
                <a href="{{ route('service-centers.index', ['brand' => $device?->brand_id]) }}" class="inline-flex items-center text-sm font-bold text-amber-400 hover:text-amber-300 transition-colors">
                    Cari service center resmi
                </a>
            </div>
        </aside>

    </div>

</div>
@endsection
