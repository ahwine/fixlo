@extends('layouts.admin')
@section('title', 'Kelola Alur Diagnosa - Admin Fixlo')
@section('breadcrumb', 'Kelola Alur Diagnosa')

@section('content')
<div class="space-y-8 max-w-5xl">
    <!-- Kartu 1: Pengaturan Alur -->
    <div class="mt-5 bg-white border border-[#d8dee8] rounded-none shadow-sm">
        <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Kelola Diagnosa: {{ $item->name }}</h1>
                <p class="text-xs text-[#bac7da] mt-0.5">Konfigurasikan parameter alur, kemungkinan penyebab kerusakan, serta cabang pertanyaan.</p>
            </div>
            <a
                href="{{ route('admin.troubleshoot.index') }}"
                class="min-h-[36px] px-3.5 py-1.5 inline-flex items-center border border-[#3a4d70] hover:border-white text-xs font-bold text-white rounded-none transition-colors"
            >
                Kembali ke daftar
            </a>
        </div>

        <form action="{{ route('admin.troubleshoot.update', $item->id) }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Nama Alur Diagnosa</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="slug" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Slug URL</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1.5 block w-full px-3.5 py-2.5 min-h-[42px] rounded-none border border-[#cfd6e0] bg-white font-mono text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label for="problem_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Masalah</label>
                    <x-fixlo-select
                        id="problem_id"
                        name="problem_id"
                        class="mt-1.5"
                        label="Masalah"
                        :required="true"
                        :value="old('problem_id', $item->problem_id)"
                        :options="$problems"
                    />
                </div>
                <div>
                    <label for="device_category_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Kategori</label>
                    <x-fixlo-select
                        id="device_category_id"
                        name="device_category_id"
                        class="mt-1.5"
                        placeholder="Semua Kategori"
                        label="Kategori"
                        :value="old('device_category_id', $item->device_category_id)"
                        :options="$categories"
                    />
                </div>
                <div>
                    <label for="device_id" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Perangkat</label>
                    <x-fixlo-select
                        id="device_id"
                        name="device_id"
                        class="mt-1.5"
                        placeholder="Semua Perangkat"
                        label="Perangkat"
                        :value="old('device_id', $item->device_id)"
                        :options="$devices"
                    />
                </div>
                <div>
                    <label for="status" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Status</label>
                    <x-fixlo-select
                        id="status"
                        name="status"
                        class="mt-1.5"
                        label="Status"
                        :required="true"
                        :value="old('status', $item->status)"
                        :options="[
                            'published' => 'Terbit (Published)',
                            'draft' => 'Draf',
                        ]"
                    />
                </div>
            </div>
            <div>
                <label for="description" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Deskripsi</label>
                <textarea id="description" name="description" rows="2" class="mt-1.5 block w-full px-3.5 py-2.5 rounded-none border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0">{{ old('description', $item->description) }}</textarea>
            </div>
            <div class="pt-4 border-t border-[#eef1f6]">
                <button type="submit" class="min-h-[42px] px-5 py-2.5 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                    Perbarui Alur
                </button>
            </div>
        </form>
    </div>

    <!-- Kartu 2: Daftar Hasil Diagnosa -->
    <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm p-6 space-y-5">
        <div class="pb-3 border-b border-[#eef1f6]">
            <h2 class="text-base font-extrabold text-[#101a2c]">1. Daftar Hasil Diagnosa ({{ $item->results->count() }})</h2>
            <p class="text-xs text-[#526075] mt-0.5">Kemungkinan penyebab kerusakan yang akan direkomendasikan berdasarkan skor jawaban.</p>
        </div>

        @if($item->results->isNotEmpty())
            <div class="space-y-3">
                @foreach($item->results as $res)
                    <div class="p-4 bg-[#f8fafc] border border-[#dfe4ec] rounded-none flex items-start justify-between gap-4 text-sm">
                        <div class="space-y-1">
                            <p class="font-extrabold text-[#101a2c]">
                                {{ $res->name }}
                                <span class="ml-1.5 px-2 py-0.5 bg-[#11161d] text-[#ffad20] text-xs font-mono rounded-none">{{ $res->slug }}</span>
                            </p>
                            <p class="text-[#3e4a5c]">{{ $res->summary }}</p>
                            <p class="text-xs text-[#526075]">
                                Komponen: <strong class="text-[#101a2c]">{{ $res->affected_component ?? '-' }}</strong> · Panduan terkait: {{ $res->guides->pluck('title')->implode(', ') ?: '-' }}
                            </p>
                        </div>
                        <form action="{{ route('admin.troubleshoot.results.destroy', [$item->id, $res->id]) }}" method="POST" class="flex-shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.troubleshoot.results.store', $item->id) }}" method="POST" class="space-y-3.5 pt-4 border-t border-[#eef1f6]">
            @csrf
            <h3 class="text-xs font-extrabold uppercase tracking-[1px] text-[#101a2c]">Tambah Hasil Diagnosa</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label for="res_name" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Nama Kemungkinan Penyebab</label>
                    <input id="res_name" type="text" name="name" required placeholder="Contoh: Kesehatan Baterai Menurun" class="mt-1.5 block w-full px-3.5 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="res_component" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Komponen Terkait</label>
                    <input id="res_component" type="text" name="affected_component" placeholder="Baterai" class="mt-1.5 block w-full px-3.5 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="res_severity" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Tingkat Kerusakan</label>
                    <x-fixlo-select
                        id="res_severity"
                        name="severity"
                        class="mt-1.5"
                        label="Tingkat Kerusakan"
                        :required="true"
                        value="medium"
                        :options="[
                            'low' => 'Rendah',
                            'medium' => 'Sedang',
                            'high' => 'Tinggi',
                        ]"
                    />
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                <div>
                    <label for="res_minutes" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Estimasi Menit</label>
                    <input id="res_minutes" type="number" name="estimated_minutes" value="45" class="mt-1.5 block w-full px-3.5 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="res_cost_min" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Biaya Min (Rp)</label>
                    <input id="res_cost_min" type="number" name="estimated_cost_min" value="150000" class="mt-1.5 block w-full px-3.5 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="res_cost_max" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Biaya Max (Rp)</label>
                    <input id="res_cost_max" type="number" name="estimated_cost_max" value="450000" class="mt-1.5 block w-full px-3.5 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
                <div>
                    <label for="res_score" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Skor Kemudahan (0-10)</label>
                    <input id="res_score" type="number" step="0.5" min="0" max="10" name="repairability_score" value="7.0" class="mt-1.5 block w-full px-3.5 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
                </div>
            </div>
            <div>
                <label for="res_summary" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Penjelasan Diagnosa</label>
                <textarea id="res_summary" name="summary" rows="2" required class="mt-1.5 block w-full px-3.5 py-2 rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0"></textarea>
            </div>
            <div>
                <p class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Tautkan Panduan Servis (Opsional)</p>
                <div class="mt-1.5 max-h-36 overflow-y-auto border border-[#cfd6e0] bg-[#f8fafc] p-2.5 space-y-1.5 rounded-none">
                    @forelse($guides as $guide)
                        <label class="flex items-center gap-2.5 px-2.5 py-1.5 bg-white border border-[#dfe4ec] hover:border-[#11161d] rounded-none text-xs sm:text-sm transition-colors">
                            <input type="checkbox" name="guide_ids[]" value="{{ $guide->id }}" class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4">
                            <span class="font-semibold text-[#101a2c]">{{ $guide->title }}</span>
                        </label>
                    @empty
                        <p class="text-xs text-[#526075] px-2 py-1">Belum ada panduan servis tersedia.</p>
                    @endforelse
                </div>
            </div>
            <button type="submit" class="min-h-[40px] px-4 py-2 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors">
                Tambah Hasil Diagnosa
            </button>
        </form>
    </div>

    <!-- Kartu 3: Pertanyaan & Pilihan Jawaban -->
    <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm p-6 space-y-6">
        <div class="pb-3 border-b border-[#eef1f6]">
            <h2 class="text-base font-extrabold text-[#101a2c]">2. Pertanyaan & Pilihan Jawaban ({{ $item->questions->count() }})</h2>
            <p class="text-xs text-[#526075] mt-0.5">Susun langkah pertanyaan beserta bobot opsi jawaban menuju hasil diagnosa.</p>
        </div>

        @foreach($item->questions as $question)
            <div class="border border-[#dfe4ec] rounded-none p-4 space-y-3.5 bg-[#f8fafc]">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="px-2 py-0.5 bg-[#11161d] text-[#ffad20] text-[11px] font-mono font-extrabold uppercase rounded-none">
                            Urutan #{{ $question->order_index }} · {{ $question->question_type === 'yes_no' ? 'Ya / Tidak' : 'Pilihan Tunggal' }}
                        </span>
                        <p class="font-extrabold text-[#101a2c] text-sm mt-1.5">{{ $question->question_text }}</p>
                    </div>
                    <form action="{{ route('admin.troubleshoot.questions.destroy', [$item->id, $question->id]) }}" method="POST" class="flex-shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus Pertanyaan</button>
                    </form>
                </div>

                @if($question->options->isNotEmpty())
                    <div class="space-y-1.5 pl-3 border-l-2 border-[#11161d]">
                        @foreach($question->options as $opt)
                            <div class="flex items-center justify-between text-xs bg-white px-3 py-2 rounded-none border border-[#dfe4ec]">
                                <div>
                                    <span class="font-bold text-[#101a2c]">{{ $opt->label }}</span>
                                    <span class="text-[#526075] font-mono ml-2">nilai: {{ $opt->value }}</span>
                                    @if($opt->weight)
                                        <span class="text-[#245cd7] font-mono ml-2">bobot: {{ json_encode($opt->weight) }}</span>
                                    @endif
                                </div>
                                <form action="{{ route('admin.troubleshoot.options.destroy', [$item->id, $opt->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-700 hover:underline font-extrabold">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.troubleshoot.options.store', [$item->id, $question->id]) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-2 pt-2">
                    @csrf
                    <div class="sm:col-span-4">
                        <label class="sr-only" for="opt_label_{{ $question->id }}">Label opsi</label>
                        <input id="opt_label_{{ $question->id }}" type="text" name="label" required placeholder="Label opsi (mis. Ya, sangat panas)" class="block w-full px-3 py-2 min-h-[38px] rounded-none border border-[#cfd6e0] text-xs focus:border-[#11161d] focus:ring-0">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="sr-only" for="opt_val_{{ $question->id }}">Kode nilai</label>
                        <input id="opt_val_{{ $question->id }}" type="text" name="value" required placeholder="Kode (yes)" class="block w-full px-3 py-2 min-h-[38px] rounded-none border border-[#cfd6e0] font-mono text-xs focus:border-[#11161d] focus:ring-0">
                    </div>
                    @php
                        $resultTargetOptions = $item->results->map(fn ($res) => [
                            'value' => (string) $res->slug,
                            'label' => $res->name,
                        ])->all();
                    @endphp
                    <div class="sm:col-span-3">
                        <label class="sr-only" for="opt_target_{{ $question->id }}">Target hasil diagnosa</label>
                        <x-fixlo-select
                            id="opt_target_{{ $question->id }}"
                            name="target_result_slug"
                            placeholder="Target hasil (opsional)"
                            label="Target hasil diagnosa"
                            size="sm"
                            :options="$resultTargetOptions"
                        />
                    </div>
                    <div class="sm:col-span-1">
                        <label class="sr-only" for="opt_weight_{{ $question->id }}">Bobot skor</label>
                        <input id="opt_weight_{{ $question->id }}" type="number" name="weight_score" min="0" max="20" value="3" title="Bobot skor" class="block w-full px-2.5 py-2 min-h-[38px] rounded-none border border-[#cfd6e0] text-xs focus:border-[#11161d] focus:ring-0">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="w-full min-h-[38px] px-3 py-2 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.6px] rounded-none transition-colors">
                            Tambah Opsi
                        </button>
                    </div>
                </form>
            </div>
        @endforeach

        <form action="{{ route('admin.troubleshoot.questions.store', $item->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-4 border-t border-[#eef1f6]">
            @csrf
            <div class="sm:col-span-2">
                <label for="order_index" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Urutan</label>
                <input id="order_index" type="number" name="order_index" min="1" value="{{ $item->questions->count() + 1 }}" required class="mt-1.5 block w-full px-3 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
            </div>
            <div class="sm:col-span-5">
                <label for="question_text" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Teks Pertanyaan</label>
                <input id="question_text" type="text" name="question_text" required placeholder="Apakah perangkat masih bisa menyala saat diisi daya?" class="mt-1.5 block w-full px-3.5 py-2 min-h-[40px] rounded-none border border-[#cfd6e0] text-sm focus:border-[#11161d] focus:ring-0">
            </div>
            <div class="sm:col-span-3">
                <label for="question_type" class="block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]">Tipe</label>
                <x-fixlo-select
                    id="question_type"
                    name="question_type"
                    class="mt-1.5"
                    label="Tipe Pertanyaan"
                    :required="true"
                    value="single_choice"
                    :options="[
                        'single_choice' => 'Pilihan Tunggal',
                        'yes_no' => 'Ya / Tidak',
                    ]"
                />
            </div>
            <div class="sm:col-span-2 flex items-end">
                <button type="submit" class="w-full min-h-[40px] px-4 py-2 bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.7px] rounded-none transition-colors">
                    Tambah Tanya
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
