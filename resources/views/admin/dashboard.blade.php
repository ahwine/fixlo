@extends('layouts.admin')

@section('title', 'Ringkasan Admin - Fixlo')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Ringkasan Data Fixlo</h1>
        <p class="text-sm text-slate-600 mt-1">Kelola katalog gadget, alur diagnosa, panduan servis, dan direktori service center.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.devices.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">+ Tambah Perangkat</a>
        <a href="{{ route('admin.guides.create') }}" class="px-4 py-2 bg-white border border-slate-300 text-slate-800 rounded-lg text-sm font-semibold hover:bg-slate-50 transition-colors">+ Tambah Panduan</a>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-500">Kategori</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['categories'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-500">Perangkat</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['devices'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-500">Panduan Servis</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['guides'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-500">Alur Diagnosa</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['flows'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-500">Service Center</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['service_centers'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs font-medium text-slate-500">Pengguna</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['users'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900 text-sm">Perangkat Terbaru</h2>
            <a href="{{ route('admin.devices.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentDevices as $device)
                <div class="px-5 py-3 flex items-center justify-between text-sm">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $device->name }}</p>
                        <p class="text-xs text-slate-500">{{ $device->brand?->name ?? '-' }} / {{ $device->category?->name ?? '-' }}</p>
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
                        <p class="text-xs text-slate-500">{{ $guide->device?->name ?? 'Umum' }} / Status: {{ $guide->status }}</p>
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
