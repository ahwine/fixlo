@extends('layouts.admin')
@section('title', 'Tambah Panduan Servis - Admin')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Tambah Panduan Servis</h1>
    <a href="{{ route('admin.guides.index') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600">Kembali ke daftar</a>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-6 max-w-3xl">
    <form action="{{ route('admin.guides.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="title" class="block text-sm font-semibold text-slate-700">Judul Panduan</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Cara Mengganti Baterai iPhone 13" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="device_id" class="block text-sm font-semibold text-slate-700">Perangkat Terkait (Opsional)</label>
                <select id="device_id" name="device_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Berlaku umum</option>
                    @foreach($devices as $opt)
                        <option value="{{ $opt->id }}" {{ old('device_id') == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="problem_id" class="block text-sm font-semibold text-slate-700">Masalah Terkait (Opsional)</label>
                <select id="problem_id" name="problem_id" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Pilih Masalah</option>
                    @foreach($problems as $prob)
                        <option value="{{ $prob->id }}" {{ old('problem_id') == $prob->id ? 'selected' : '' }}>{{ $prob->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="difficulty" class="block text-sm font-semibold text-slate-700">Kesulitan</label>
                <select id="difficulty" name="difficulty" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="easy" {{ old('difficulty') === 'easy' ? 'selected' : '' }}>Mudah</option>
                    <option value="moderate" {{ old('difficulty', 'moderate') === 'moderate' ? 'selected' : '' }}>Sedang</option>
                    <option value="advanced" {{ old('difficulty') === 'advanced' ? 'selected' : '' }}>Sulit</option>
                </select>
            </div>
            <div>
                <label for="risk_level" class="block text-sm font-semibold text-slate-700">Risiko</label>
                <select id="risk_level" name="risk_level" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="low" {{ old('risk_level', 'low') === 'low' ? 'selected' : '' }}>Rendah</option>
                    <option value="medium" {{ old('risk_level') === 'medium' ? 'selected' : '' }}>Sedang</option>
                    <option value="high" {{ old('risk_level') === 'high' ? 'selected' : '' }}>Tinggi</option>
                </select>
            </div>
            <div>
                <label for="estimated_minutes" class="block text-sm font-semibold text-slate-700">Estimasi (Menit)</label>
                <input id="estimated_minutes" type="number" name="estimated_minutes" min="1" value="{{ old('estimated_minutes', 45) }}" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="status" class="block text-sm font-semibold text-slate-700">Status</label>
                <select id="status" name="status" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Terbit (Published)</option>
                    <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draf</option>
                    <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Arsip</option>
                </select>
            </div>
        </div>
        <div>
            <label for="summary" class="block text-sm font-semibold text-slate-700">Ringkasan Panduan</label>
            <textarea id="summary" name="summary" rows="3" required class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('summary') }}</textarea>
        </div>
        <div>
            <label for="prerequisites" class="block text-sm font-semibold text-slate-700">Persiapan Awal (Opsional)</label>
            <textarea id="prerequisites" name="prerequisites" rows="2" placeholder="Cadangkan data dan turunkan daya baterai di bawah 25% sebelum membuka casing." class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('prerequisites') }}</textarea>
        </div>
        <div>
            <label for="warnings" class="block text-sm font-semibold text-slate-700">Peringatan Keselamatan (Opsional)</label>
            <textarea id="warnings" name="warnings" rows="2" placeholder="Jangan menusuk baterai lithium-ion dengan benda logam tajam." class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('warnings') }}</textarea>
        </div>
        <div class="pt-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Simpan & Lanjut Kelola Langkah</button>
        </div>
    </form>
</div>
@endsection
