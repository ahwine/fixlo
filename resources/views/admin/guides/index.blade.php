@extends('layouts.admin')
@section('title', 'Panduan Servis & Moderasi - Admin')
@section('content')
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Panduan Servis & Moderasi Komunitas</h1>
        <p class="text-sm text-slate-600 mt-0.5">Tinjau panduan kiriman komunitas berstatus pending sebelum tayang ke publik.</p>
    </div>
    <a href="{{ route('admin.guides.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 self-start">Tambah Panduan Resmi</a>
</div>

<div class="flex flex-wrap gap-2 mb-5 text-xs font-bold">
    <a href="{{ route('admin.guides.index') }}" class="px-3.5 py-2 rounded-lg border {{ !$statusFilter ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">Semua</a>
    <a href="{{ route('admin.guides.index', ['status' => 'pending']) }}" class="px-3.5 py-2 rounded-lg border {{ $statusFilter === 'pending' ? 'bg-amber-500 text-slate-950 border-amber-500' : 'bg-white text-slate-700 border-slate-300' }}">Menunggu Persetujuan ({{ $pendingCount }})</a>
    <a href="{{ route('admin.guides.index', ['status' => 'published']) }}" class="px-3.5 py-2 rounded-lg border {{ $statusFilter === 'published' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-300' }}">Terbit</a>
    <a href="{{ route('admin.guides.index', ['status' => 'rejected']) }}" class="px-3.5 py-2 rounded-lg border {{ $statusFilter === 'rejected' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-slate-700 border-slate-300' }}">Perlu Revisi</a>
    <a href="{{ route('admin.guides.index', ['status' => 'draft']) }}" class="px-3.5 py-2 rounded-lg border {{ $statusFilter === 'draft' ? 'bg-slate-700 text-white border-slate-700' : 'bg-white text-slate-700 border-slate-300' }}">Draf</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Judul & Penulis</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Perangkat</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($items as $item)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $item->title }}</p>
                        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-600 mt-0.5">
                            <span>{{ $item->author?->name ?? 'Tim Fixlo' }}</span>
                            @if($item->is_community)
                                <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-800 font-bold">Kontribusi Komunitas</span>
                            @endif
                            <span>{{ $item->steps_count }} langkah</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $item->device?->name ?? 'Umum' }}</td>
                    <td class="px-6 py-4">
                        @if($item->status === 'published')
                            <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-emerald-100 text-emerald-900">Terbit</span>
                        @elseif($item->status === 'pending')
                            <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-amber-100 text-amber-900">Pending</span>
                        @elseif($item->status === 'rejected')
                            <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-rose-100 text-rose-900">Revisi</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-slate-100 text-slate-700">{{ ucfirst($item->status) }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                        @if($item->status === 'pending' || $item->status === 'rejected')
                            <form action="{{ route('admin.guides.approve', $item->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">Setujui</button>
                            </form>
                        @endif
                        <a href="{{ route('admin.guides.edit', $item->id) }}" class="text-blue-700 hover:underline font-semibold text-xs">Kelola</a>
                        <form action="{{ route('admin.guides.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus panduan ini beserta langkah-langkahnya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-700 hover:underline font-semibold text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-slate-500">Tidak ada panduan servis pada filter ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">{{ $items->links() }}</div>
    @endif
</div>
@endsection
