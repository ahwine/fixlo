@extends('layouts.public')

@section('title', 'Tulis Panduan Komunitas - Fixlo')

@section('content')
<div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-10 sm:py-12">
    <div class="max-w-3xl space-y-6">

    <header class="space-y-2">
        <span class="inline-block px-3 py-1 rounded bg-indigo-50 text-indigo-800 border border-indigo-200 text-xs font-bold">
            Kontribusi Komunitas
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Tulis Panduan Servis Baru</h1>
        <p class="text-sm text-slate-700 leading-relaxed">
            Bagikan pengalamanmu memperbaiki gadget pada model yang sudah terdaftar. Panduanmu akan berstatus <strong>Menunggu Persetujuan Admin (Pending)</strong> sebelum tampil ke publik agar keamanan langkah tetap terjaga.
        </p>
    </header>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-[3px] text-sm">
            <p class="font-bold mb-1">Periksa kembali isian formulir:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-[3px] p-6 sm:p-8">
        <form action="{{ route('community.guides.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="device_id" class="block text-sm font-bold text-slate-800">Pilih Model Perangkat (Wajib)</label>
                <select id="device_id" name="device_id" required class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Pilih kategori / merek / model perangkat</option>
                    @foreach($devices as $dev)
                        <option value="{{ $dev->id }}" {{ (string) old('device_id', $selectedDeviceId) === (string) $dev->id ? 'selected' : '' }}>
                            [{{ $dev->category?->name }}] {{ $dev->brand?->name }} - {{ $dev->name }} ({{ $dev->model_number ?? '-' }})
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-600 mt-1">Data model dan kategori dikelola oleh Admin untuk mencegah duplikasi.</p>
            </div>

            <div>
                <label for="title" class="block text-sm font-bold text-slate-800">Judul Panduan</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Cara Membersihkan Kipas Nintendo Switch OLED" class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label for="problem_id" class="block text-sm font-bold text-slate-800">Masalah / Gejala Terkait (Opsional)</label>
                <select id="problem_id" name="problem_id" class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Pilih gejala yang paling sesuai</option>
                    @foreach($problems as $prob)
                        <option value="{{ $prob->id }}" {{ (string) old('problem_id') === (string) $prob->id ? 'selected' : '' }}>{{ $prob->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="difficulty" class="block text-sm font-bold text-slate-800">Tingkat Kesulitan</label>
                    <select id="difficulty" name="difficulty" required class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm">
                        <option value="easy" {{ old('difficulty') === 'easy' ? 'selected' : '' }}>Mudah</option>
                        <option value="moderate" {{ old('difficulty', 'moderate') === 'moderate' ? 'selected' : '' }}>Sedang</option>
                        <option value="advanced" {{ old('difficulty') === 'advanced' ? 'selected' : '' }}>Sulit</option>
                    </select>
                </div>
                <div>
                    <label for="risk_level" class="block text-sm font-bold text-slate-800">Tingkat Risiko</label>
                    <select id="risk_level" name="risk_level" required class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm">
                        <option value="low" {{ old('risk_level', 'low') === 'low' ? 'selected' : '' }}>Rendah</option>
                        <option value="medium" {{ old('risk_level') === 'medium' ? 'selected' : '' }}>Sedang</option>
                        <option value="high" {{ old('risk_level') === 'high' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>
                <div>
                    <label for="estimated_minutes" class="block text-sm font-bold text-slate-800">Estimasi (Menit)</label>
                    <input id="estimated_minutes" type="number" min="5" max="1440" name="estimated_minutes" value="{{ old('estimated_minutes', 45) }}" class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>

            <div>
                <label for="summary" class="block text-sm font-bold text-slate-800">Ringkasan Panduan</label>
                <textarea id="summary" name="summary" rows="3" required placeholder="Jelaskan apa yang diperbaiki dan hasil akhir dari panduan ini." class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm">{{ old('summary') }}</textarea>
            </div>

            <div>
                <label for="prerequisites" class="block text-sm font-bold text-slate-800">Persiapan Sebelum Mulai (Opsional)</label>
                <textarea id="prerequisites" name="prerequisites" rows="2" placeholder="Contoh: Matikan perangkat, cadangkan data, kosongkan baterai di bawah 25%." class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm">{{ old('prerequisites') }}</textarea>
            </div>

            <div>
                <label for="warnings" class="block text-sm font-bold text-slate-800">Peringatan Keselamatan (Opsional)</label>
                <textarea id="warnings" name="warnings" rows="2" placeholder="Contoh: Jangan mencongkel baterai lithium dengan benda logam tajam." class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm">{{ old('warnings') }}</textarea>
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Batal</a>
                <button type="submit" class="px-6 py-2.5 min-h-[44px] bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-sm transition-colors">
                    Simpan & Lanjut Tambah Langkah
                </button>
            </div>
        </form>
    </div>

    </div>
</div>
@endsection
