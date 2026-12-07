@extends('layouts.admin')

@section('title', 'Ringkasan Admin - Fixlo')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Ringkasan Data Fixlo</h1>
        <p class="text-sm text-slate-600 mt-1">Kelola katalog gadget, tinjau panduan komunitas, cek gejala, dan direktori service center.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.guides.index', ['status' => 'pending']) }}" class="px-4 py-2 bg-amber-500 text-slate-950 rounded-lg text-sm font-bold hover:bg-amber-400 transition-colors">
            Antrean Pending ({{ $stats['pending_guides'] }})
        </a>
        <a href="{{ route('admin.devices.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">+ Tambah Model</a>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-600">Kategori</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['categories'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-600">Model Gadget</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['devices'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-600">Total Panduan</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['guides'] }}</p>
    </div>
    <div class="bg-amber-50 rounded-xl border border-amber-200 p-4">
        <p class="text-xs font-bold text-amber-900">Pending Review</p>
        <p class="text-2xl font-bold text-amber-950 mt-1">{{ $stats['pending_guides'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-600">Cek Gejala</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['flows'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-600">Service Center</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['service_centers'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-600">Pengguna</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['users'] }}</p>
    </div>
</div>

@if($pendingGuides->isNotEmpty())
    <div class="bg-white rounded-xl border border-amber-300 overflow-hidden mb-8">
        <div class="px-5 py-4 bg-amber-50 border-b border-amber-200 flex items-center justify-between">
            <h2 class="font-bold text-amber-950 text-sm">Panduan Komunitas Menunggu Persetujuan</h2>
            <a href="{{ route('admin.guides.index', ['status' => 'pending']) }}" class="text-xs font-bold text-blue-700 hover:underline">Kelola semua pending</a>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach($pendingGuides as $pg)
                <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                    <div>
                        <p class="font-bold text-slate-900">{{ $pg->title }}</p>
                        <p class="text-xs text-slate-600">
                            Model: {{ $pg->device?->name ?? '-' }} / Penulis: {{ $pg->author?->name ?? 'Komunitas' }} / {{ $pg->steps_count }} langkah
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.guides.edit', $pg->id) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-bold text-slate-800 hover:bg-slate-50">Periksa</a>
                        <form action="{{ route('admin.guides.approve', $pg->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">Setujui & Terbitkan</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900 text-sm">Model Perangkat Terbaru</h2>
            <a href="{{ route('admin.devices.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentDevices as $device)
                <div class="px-5 py-3 flex items-center justify-between text-sm">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $device->name }}</p>
                        <p class="text-xs text-slate-600">{{ $device->brand?->name ?? '-' }} / {{ $device->category?->name ?? '-' }}</p>
                    </div>
                    <a href="{{ route('admin.devices.edit', $device->id) }}" class="text-xs font-semibold text-blue-600 hover:underline">Ubah</a>
                </div>
            @empty
                <p class="p-6 text-center text-sm text-slate-500">Belum ada data perangkat.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900 text-sm">Panduan Servis Terbaru</h2>
            <a href="{{ route('admin.guides.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentGuides as $guide)
                <div class="px-5 py-3 flex items-center justify-between text-sm">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $guide->title }}</p>
                        <p class="text-xs text-slate-600">{{ $guide->device?->name ?? 'Umum' }} / {{ $guide->is_community ? 'Komunitas' : 'Resmi' }} / Status: {{ $guide->status }}</p>
                    </div>
                    <a href="{{ route('admin.guides.edit', $guide->id) }}" class="text-xs font-semibold text-blue-600 hover:underline">Ubah</a>
                </div>
            @empty
                <p class="p-6 text-center text-sm text-slate-500">Belum ada panduan servis.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
