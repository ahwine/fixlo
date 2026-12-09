@extends('layouts.admin')
@section('title', 'Masalah Umum - Admin Fixlo')
@section('breadcrumb', 'Masalah Umum')

@section('content')
<div class="mt-5 bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Masalah Umum Perangkat</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Katalog gejala kerusakan standar untuk pemetaan panduan servis dan kuesioner diagnosa.</p>
        </div>
        <a
            href="{{ route('admin.problems.create') }}"
            class="min-h-[38px] px-4 py-2 inline-flex items-center justify-center bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors self-start sm:self-auto"
        >
            Tambah Masalah
        </a>
    </div>

    <div class="overflow-x-auto mt-3">
        <table class="min-w-full divide-y divide-[#e5e9f0] text-sm">
            <thead>
                <tr>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Gejala / Masalah</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Lingkup Kategori</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Keparahan Default</th>
                    <th class="px-6 py-3.5 text-right text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eef1f6]">
                @forelse($items as $item)
                    @php
                        $sevLabel = match ($item->severity_default) {
                            'high' => ['Tinggi', 'bg-rose-700 text-white', '#be123c', 'Risiko kerusakan komponen vital / daya'],
                            'medium' => ['Sedang', 'bg-[#ffad20] text-[#11161d]', '#ffad20', 'Perlu pemeriksaan bertahap sebelum bongkar'],
                            'low' => ['Rendah', 'bg-emerald-700 text-white', '#047857', 'Gejala ringan / perawatan mandiri'],
                            default => [$item->severity_default ?? '-', 'bg-[#eef1f6] text-[#3e4a5c]', '#64748b', 'Tingkat keparahan belum diklasifikasi'],
                        };
                    @endphp
                    <tr class="hover:bg-[#f8fafc]">
                        <td class="px-6 py-4">
                            <p class="font-extrabold text-[#101a2c]">{{ $item->name }}</p>
                            @if($item->short_description)
                                <p class="text-xs text-[#526075] mt-0.5">{{ \Illuminate\Support\Str::limit($item->short_description, 75) }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-[#3e4a5c]">
                            {{ $item->category?->name ?? 'Semua Kategori' }}
                        </td>
                        <td class="px-6 py-4">
                            <span
                                tabindex="0"
                                data-tip-title="Risiko Gejala Default"
                                data-tip-swatch="{{ $sevLabel[2] }}"
                                data-tip-text="Keparahan: {{ $sevLabel[0] }}"
                                data-tip-sub="{{ $sevLabel[3] }}"
                                data-tip-pos="top"
                                class="inline-block cursor-help px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wider rounded-none {{ $sevLabel[1] }}"
                            >
                                {{ $sevLabel[0] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.problems.edit', $item->id) }}" class="text-xs font-extrabold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                                Ubah
                            </a>
                            <form action="{{ route('admin.problems.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus masalah ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-sm text-[#526075]">
                            Belum ada data masalah perangkat.
                            <a href="{{ route('admin.problems.create') }}" class="font-extrabold text-[#101a2c] underline ml-1">Tambah masalah</a>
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
