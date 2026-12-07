@extends('layouts.admin')
@section('title', 'Kelola Panduan Servis - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Kelola Panduan: {{ $item->title }}</h1>
    <a href="{{ route('admin.guides.index') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600">Kembali ke daftar</a>
</div>

<div class="space-y-8 max-w-4xl">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Informasi Utama Panduan</h2>
        <form action="{{ route('admin.guides.update', $item->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="title" class="block text-sm font-semibold text-slate-700">Judul Panduan</label>
                <input id="title" type="text" name="title" value="{{ old('title', $item->title) }}" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="slug" class="block text-sm font-semibold text-slate-700">Slug URL</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="device_id" class="block text-sm font-semibold text-slate-700">Perangkat Terkait</label>
                    <select id="device_id" name="device_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Berlaku umum</option>
                        @foreach($devices as $opt)
                            <option value="{{ $opt->id }}" {{ old('device_id', $item->device_id) == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="problem_id" class="block text-sm font-semibold text-slate-700">Masalah Terkait</label>
                    <select id="problem_id" name="problem_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Masalah</option>
                        @foreach($problems as $prob)
                            <option value="{{ $prob->id }}" {{ old('problem_id', $item->problem_id) == $prob->id ? 'selected' : '' }}>{{ $prob->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="difficulty" class="block text-sm font-semibold text-slate-700">Kesulitan</label>
                    <select id="difficulty" name="difficulty" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="easy" {{ old('difficulty', $item->difficulty) === 'easy' ? 'selected' : '' }}>Mudah</option>
                        <option value="moderate" {{ old('difficulty', $item->difficulty) === 'moderate' ? 'selected' : '' }}>Sedang</option>
                        <option value="advanced" {{ old('difficulty', $item->difficulty) === 'advanced' ? 'selected' : '' }}>Sulit</option>
                    </select>
                </div>
                <div>
                    <label for="risk_level" class="block text-sm font-semibold text-slate-700">Risiko</label>
                    <select id="risk_level" name="risk_level" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="low" {{ old('risk_level', $item->risk_level) === 'low' ? 'selected' : '' }}>Rendah</option>
                        <option value="medium" {{ old('risk_level', $item->risk_level) === 'medium' ? 'selected' : '' }}>Sedang</option>
                        <option value="high" {{ old('risk_level', $item->risk_level) === 'high' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>
                <div>
                    <label for="estimated_minutes" class="block text-sm font-semibold text-slate-700">Estimasi (Menit)</label>
                    <input id="estimated_minutes" type="number" name="estimated_minutes" min="1" value="{{ old('estimated_minutes', $item->estimated_minutes) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700">Status</label>
                    <select id="status" name="status" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="published" {{ old('status', $item->status) === 'published' ? 'selected' : '' }}>Terbit (Published)</option>
                        <option value="pending" {{ old('status', $item->status) === 'pending' ? 'selected' : '' }}>Menunggu Persetujuan (Pending)</option>
                        <option value="rejected" {{ old('status', $item->status) === 'rejected' ? 'selected' : '' }}>Perlu Revisi (Rejected)</option>
                        <option value="draft" {{ old('status', $item->status) === 'draft' ? 'selected' : '' }}>Draf</option>
                        <option value="archived" {{ old('status', $item->status) === 'archived' ? 'selected' : '' }}>Arsip</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="summary" class="block text-sm font-semibold text-slate-700">Ringkasan Panduan</label>
                <textarea id="summary" name="summary" rows="3" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('summary', $item->summary) }}</textarea>
            </div>
            <div>
                <label for="prerequisites" class="block text-sm font-semibold text-slate-700">Persiapan Awal</label>
                <textarea id="prerequisites" name="prerequisites" rows="2" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('prerequisites', $item->prerequisites) }}</textarea>
            </div>
            <div>
                <label for="warnings" class="block text-sm font-semibold text-slate-700">Peringatan Keselamatan</label>
                <textarea id="warnings" name="warnings" rows="2" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('warnings', $item->warnings) }}</textarea>
            </div>
            <div class="pt-2">
                <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Perbarui Panduan</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-3">Perkakas yang Dibutuhkan</h2>
            <form action="{{ route('admin.guides.tools.sync', $item->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="max-h-56 overflow-y-auto space-y-2 pr-1">
                    @foreach($tools as $tool)
                        <label class="flex items-center gap-2.5 text-sm text-slate-800">
                            <input type="checkbox" name="tool_ids[]" value="{{ $tool->id }}" {{ $item->tools->contains($tool->id) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                            <span>{{ $tool->name }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg hover:bg-slate-800">Simpan Perkakas</button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900 mb-3">Suku Cadang yang Dibutuhkan</h2>
            <form action="{{ route('admin.guides.parts.sync', $item->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="max-h-56 overflow-y-auto space-y-2 pr-1">
                    @foreach($parts as $part)
                        <label class="flex items-center gap-2.5 text-sm text-slate-800">
                            <input type="checkbox" name="part_ids[]" value="{{ $part->id }}" {{ $item->parts->contains($part->id) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                            <span>{{ $part->name }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg hover:bg-slate-800">Simpan Suku Cadang</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <h2 class="text-lg font-bold text-slate-900">Langkah-Langkah Perbaikan ({{ $item->steps->count() }})</h2>
        @if($item->steps->isNotEmpty())
            <div class="space-y-3">
                @foreach($item->steps as $step)
                    <div class="p-4 border border-slate-200 rounded-xl flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <p class="font-bold text-slate-900 text-sm">Langkah {{ $step->step_number }}: {{ $step->title }}</p>
                            <p class="text-sm text-slate-600">{{ $step->content }}</p>
                            @if($step->warning)
                                <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded">Perhatian: {{ $step->warning }}</p>
                            @endif
                        </div>
                        <form action="{{ route('admin.guides.steps.destroy', [$item->id, $step->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 hover:underline font-semibold">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.guides.steps.store', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 pt-4 border-t border-slate-200">
            @csrf
            <h3 class="text-sm font-bold text-slate-800">Tambah Langkah Baru</h3>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="step_number" class="block text-xs font-semibold text-slate-700">Urutan</label>
                    <input id="step_number" type="number" name="step_number" min="1" value="{{ $item->steps->count() + 1 }}" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-3">
                    <label for="step_title" class="block text-xs font-semibold text-slate-700">Judul Langkah</label>
                    <input id="step_title" type="text" name="title" required placeholder="Contoh: Lepaskan dua baut Pentalobe di sisi bawah" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label for="step_content" class="block text-xs font-semibold text-slate-700">Instruksi Detail</label>
                <textarea id="step_content" name="content" rows="3" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="step_warning" class="block text-xs font-semibold text-slate-700">Peringatan Langkah (Opsional)</label>
                    <input id="step_warning" type="text" name="warning" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label for="step_image" class="block text-xs font-semibold text-slate-700">Foto Instruksi (Opsional)</label>
                    <input id="step_image" type="file" name="image" accept="image/*" class="mt-1 block w-full text-xs text-slate-600">
                </div>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700">Tambah Langkah</button>
        </form>
    </div>
</div>
@endsection
