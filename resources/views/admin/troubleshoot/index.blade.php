@extends('layouts.admin')
@section('title', 'Alur Diagnosa - Admin Fixlo')
@section('breadcrumb', 'Alur Diagnosa')

@section('content')
<div class="mt-5 bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Alur Diagnosa Gejala</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Kuesioner pemeriksaan bertahap untuk memetakan kemungkinan komponen terdampak.</p>
        </div>
        <a
            href="{{ route('admin.troubleshoot.create') }}"
            class="min-h-[38px] px-4 py-2 inline-flex items-center justify-center bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors self-start sm:self-auto"
        >
            Tambah Alur Diagnosa
        </a>
    </div>

    <div class="overflow-x-auto mt-3">
        <table class="min-w-full divide-y divide-[#e5e9f0] text-sm">
            <thead>
                <tr>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Nama Alur</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Masalah & Target</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Cakupan Simpul</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Status</th>
                    <th class="px-6 py-3.5 text-right text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eef1f6]">
                @forelse($items as $item)
                    <tr class="hover:bg-[#f8fafc]">
                        <td class="px-6 py-4">
                            <p class="font-extrabold text-[#101a2c]">{{ $item->name }}</p>
                            <p class="text-xs font-mono text-[#526075] mt-0.5">{{ $item->slug }}</p>
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-[#3e4a5c]">
                            <span class="font-bold text-[#101a2c]">{{ $item->problem?->name ?? '-' }}</span> · {{ $item->device?->name ?? $item->deviceCategory?->name ?? 'Umum' }}
                        </td>
                        <td class="px-6 py-4">
                            <div
                                tabindex="0"
                                data-tip-title="{{ \Illuminate\Support\Str::limit($item->name, 30) }}"
                                data-tip-swatch="#047857"
                                data-tip-text="Pertanyaan: {{ $item->questions_count }} simpul"
                                data-tip-sub="Kemungkinan hasil: {{ $item->results_count }} diagnosa"
                                data-tip-pos="top"
                                class="inline-block cursor-help py-0.5"
                            >
                                <span class="block font-mono text-xs font-bold text-[#101a2c]">
                                    {{ $item->questions_count }} tanya · {{ $item->results_count }} hasil
                                </span>
                                <div class="mt-1 w-28 h-1.5 bg-[#e5e9f0] rounded-none overflow-hidden">
                                    <div class="h-full rounded-none bg-emerald-700" style="width: {{ min(100, max(18, ($item->questions_count + $item->results_count) * 18)) }}%;"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                tabindex="0"
                                data-tip-title="Status Kuesioner"
                                data-tip-swatch="{{ $item->status === 'published' ? '#047857' : '#ffad20' }}"
                                data-tip-text="Status: {{ $item->status === 'published' ? 'Tayang di Cek Gejala' : 'Draf internal' }}"
                                data-tip-sub="Target: {{ $item->device?->name ?? $item->deviceCategory?->name ?? 'Umum' }}"
                                data-tip-pos="top"
                                class="inline-block cursor-help px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wider rounded-none {{ $item->status === 'published' ? 'bg-emerald-700 text-white' : 'bg-[#ffad20] text-[#11161d]' }}"
                            >
                                {{ $item->status === 'published' ? 'Terbit' : 'Draf' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.troubleshoot.edit', $item->id) }}" class="text-xs font-extrabold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                                Kelola & Ubah
                            </a>
                            <form action="{{ route('admin.troubleshoot.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus alur diagnosa ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-[#526075]">
                            Belum ada alur diagnosa terdaftar.
                            <a href="{{ route('admin.troubleshoot.create') }}" class="font-extrabold text-[#101a2c] underline ml-1">Tambah alur diagnosa</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($items->hasPages())
        <div class="px-6 py-4 border-t border-[#e5e9f0]">{{ $items->links() }}</div>
    @endif
</div>
@endsection
