@extends('layouts.admin')
@section('title', 'Kelola Alur Diagnosa - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Kelola Diagnosa: {{ $item->name }}</h1>
    <a href="{{ route('admin.troubleshoot.index') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600">Kembali ke daftar</a>
</div>

<div class="space-y-8 max-w-5xl">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Pengaturan Alur</h2>
        <form action="{{ route('admin.troubleshoot.update', $item->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700">Nama Alur Diagnosa</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm">
                </div>
                <div>
                    <label for="slug" class="block text-sm font-semibold text-slate-700">Slug URL</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="problem_id" class="block text-sm font-semibold text-slate-700">Masalah</label>
                    <select id="problem_id" name="problem_id" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm">
                        @foreach($problems as $problem)
                            <option value="{{ $problem->id }}" {{ old('problem_id', $item->problem_id) == $problem->id ? 'selected' : '' }}>{{ $problem->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="device_category_id" class="block text-sm font-semibold text-slate-700">Kategori</label>
                    <select id="device_category_id" name="device_category_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('device_category_id', $item->device_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="device_id" class="block text-sm font-semibold text-slate-700">Perangkat</label>
                    <select id="device_id" name="device_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm">
                        <option value="">Semua Perangkat</option>
                        @foreach($devices as $device)
                            <option value="{{ $device->id }}" {{ old('device_id', $item->device_id) == $device->id ? 'selected' : '' }}>{{ $device->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700">Status</label>
                    <select id="status" name="status" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm">
                        <option value="published" {{ old('status', $item->status) === 'published' ? 'selected' : '' }}>Terbit (Published)</option>
                        <option value="draft" {{ old('status', $item->status) === 'draft' ? 'selected' : '' }}>Draf</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi</label>
                <textarea id="description" name="description" rows="2" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm">{{ old('description', $item->description) }}</textarea>
            </div>
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Perbarui Alur</button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <h2 class="text-lg font-bold text-slate-900">1. Daftar Hasil Diagnosa ({{ $item->results->count() }})</h2>
        @if($item->results->isNotEmpty())
            <div class="space-y-3">
                @foreach($item->results as $res)
                    <div class="p-4 border border-slate-200 rounded-xl flex items-start justify-between gap-4 text-sm">
                        <div>
                            <p class="font-bold text-slate-900">{{ $res->name }} <span class="text-xs font-mono text-slate-500">({{ $res->slug }})</span></p>
                            <p class="text-slate-600 mt-1">{{ $res->summary }}</p>
                            <p class="text-xs text-slate-500 mt-1">Komponen: {{ $res->affected_component ?? '-' }} / Panduan terkait: {{ $res->guides->pluck('title')->implode(', ') ?: '-' }}</p>
                        </div>
                        <form action="{{ route('admin.troubleshoot.results.destroy', [$item->id, $res->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.troubleshoot.results.store', $item->id) }}" method="POST" class="space-y-3 pt-4 border-t border-slate-200">
            @csrf
            <h3 class="text-sm font-bold text-slate-800">Tambah Hasil Diagnosa</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label for="res_name" class="block text-xs font-semibold text-slate-700">Nama Kemungkinan Penyebab</label>
                    <input id="res_name" type="text" name="name" required placeholder="Contoh: Kesehatan Baterai Menurun" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label for="res_component" class="block text-xs font-semibold text-slate-700">Komponen Terkait</label>
                    <input id="res_component" type="text" name="affected_component" placeholder="Baterai" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label for="res_severity" class="block text-xs font-semibold text-slate-700">Tingkat Kerusakan</label>
                    <select id="res_severity" name="severity" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                        <option value="low">Rendah</option>
                        <option value="medium" selected>Sedang</option>
                        <option value="high">Tinggi</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label for="res_minutes" class="block text-xs font-semibold text-slate-700">Estimasi Menit</label>
                    <input id="res_minutes" type="number" name="estimated_minutes" value="45" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label for="res_cost_min" class="block text-xs font-semibold text-slate-700">Biaya Min (Rp)</label>
                    <input id="res_cost_min" type="number" name="estimated_cost_min" value="150000" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label for="res_cost_max" class="block text-xs font-semibold text-slate-700">Biaya Max (Rp)</label>
                    <input id="res_cost_max" type="number" name="estimated_cost_max" value="450000" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label for="res_score" class="block text-xs font-semibold text-slate-700">Skor Kemudahan (0-10)</label>
                    <input id="res_score" type="number" step="0.5" min="0" max="10" name="repairability_score" value="7.0" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label for="res_summary" class="block text-xs font-semibold text-slate-700">Penjelasan Diagnosa</label>
                <textarea id="res_summary" name="summary" rows="2" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
            </div>
            <div>
                <label for="res_guides" class="block text-xs font-semibold text-slate-700">Tautkan Panduan Servis (Opsional, tahan Ctrl untuk pilih banyak)</label>
                <select id="res_guides" name="guide_ids[]" multiple class="mt-1 block w-full rounded-lg border-slate-300 text-sm h-24">
                    @foreach($guides as $guide)
                        <option value="{{ $guide->id }}">{{ $guide->title }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg hover:bg-slate-800">Tambah Hasil Diagnosa</button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-6">
        <h2 class="text-lg font-bold text-slate-900">2. Pertanyaan & Pilihan Jawaban ({{ $item->questions->count() }})</h2>
        @foreach($item->questions as $question)
            <div class="border border-slate-200 rounded-xl p-4 space-y-3 bg-slate-50/50">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold text-blue-600">Urutan #{{ $question->order_index }} ({{ $question->question_type === 'yes_no' ? 'Ya / Tidak' : 'Pilihan Tunggal' }})</span>
                        <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $question->question_text }}</p>
                    </div>
                    <form action="{{ route('admin.troubleshoot.questions.destroy', [$item->id, $question->id]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-rose-600 hover:underline font-semibold">Hapus Pertanyaan</button>
                    </form>
                </div>

                @if($question->options->isNotEmpty())
                    <div class="space-y-1.5 pl-3 border-l-2 border-blue-200">
                        @foreach($question->options as $opt)
                            <div class="flex items-center justify-between text-xs bg-white px-3 py-2 rounded-lg border border-slate-200">
                                <div>
                                    <span class="font-semibold text-slate-800">{{ $opt->label }}</span>
                                    <span class="text-slate-500 ml-2">nilai: {{ $opt->value }}</span>
                                    @if($opt->weight)
                                        <span class="text-blue-700 ml-2">bobot: {{ json_encode($opt->weight) }}</span>
                                    @endif
                                </div>
                                <form action="{{ route('admin.troubleshoot.options.destroy', [$item->id, $opt->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-semibold">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.troubleshoot.options.store', [$item->id, $question->id]) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-2 pt-2">
                    @csrf
                    <div class="sm:col-span-4">
                        <input type="text" name="label" required placeholder="Label opsi (mis. Ya, sangat panas)" class="block w-full rounded-lg border-slate-300 text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <input type="text" name="value" required placeholder="Kode (yes)" class="block w-full rounded-lg border-slate-300 text-xs">
                    </div>
                    <div class="sm:col-span-3">
                        <select name="target_result_slug" class="block w-full rounded-lg border-slate-300 text-xs">
                            <option value="">Target hasil (opsional)</option>
                            @foreach($item->results as $res)
                                <option value="{{ $res->slug }}">{{ $res->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-1">
                        <input type="number" name="weight_score" min="0" max="20" value="3" title="Bobot skor" class="block w-full rounded-lg border-slate-300 text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="w-full px-3 py-1.5 bg-blue-600 text-white text-xs font-semibold rounded-lg hover:bg-blue-700">+ Opsi</button>
                    </div>
                </form>
            </div>
        @endforeach

        <form action="{{ route('admin.troubleshoot.questions.store', $item->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-4 border-t border-slate-200">
            @csrf
            <div class="sm:col-span-2">
                <label for="order_index" class="block text-xs font-semibold text-slate-700">Urutan</label>
                <input id="order_index" type="number" name="order_index" min="1" value="{{ $item->questions->count() + 1 }}" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="sm:col-span-6">
                <label for="question_text" class="block text-xs font-semibold text-slate-700">Teks Pertanyaan</label>
                <input id="question_text" type="text" name="question_text" required placeholder="Apakah perangkat masih bisa menyala saat diisi daya?" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label for="question_type" class="block text-xs font-semibold text-slate-700">Tipe</label>
                <select id="question_type" name="question_type" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                    <option value="single_choice">Pilihan Tunggal</option>
                    <option value="yes_no">Ya / Tidak</option>
                </select>
            </div>
            <div class="sm:col-span-2 flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700">+ Pertanyaan</button>
            </div>
        </form>
    </div>
</div>
@endsection
