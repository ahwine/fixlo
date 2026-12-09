@extends('layouts.admin')
@section('title', 'Merek Perangkat - Admin Fixlo')
@section('breadcrumb', 'Merek Perangkat')

@section('content')
<div class="mt-5 bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Merek Perangkat</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Produsen resmi perangkat elektronik beserta hubungan model dan pusat servisnya.</p>
        </div>
        <a
            href="{{ route('admin.brands.create') }}"
            class="min-h-[38px] px-4 py-2 inline-flex items-center justify-center bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors self-start sm:self-auto"
        >
            Tambah Merek
        </a>
    </div>

    <div class="overflow-x-auto mt-3">
        <table class="min-w-full divide-y divide-[#e5e9f0] text-sm">
            <thead>
                <tr>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Nama Merek</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Situs Resmi</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Jumlah Model</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Status</th>
                    <th class="px-6 py-3.5 text-right text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eef1f6]">
                @php
                    $maxBrandDevicesOnPage = max(1, (int) $items->max('devices_count'));
                @endphp
                @forelse($items as $item)
                    @php
                        $brandCovPct = $item->devices_count > 0
                            ? max(16, (int) round(($item->devices_count / $maxBrandDevicesOnPage) * 100))
                            : 0;
                    @endphp
                    <tr class="hover:bg-[#f8fafc]">
                        <td class="px-6 py-4">
                            <p class="font-extrabold text-[#101a2c]">{{ $item->name }}</p>
                            <p class="text-xs font-mono text-[#526075] mt-0.5">{{ $item->slug }}</p>
                        </td>
                        <td class="px-6 py-4 text-xs text-[#3e4a5c]">
                            @if($item->website_url)
                                <a href="{{ $item->website_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#245cd7] hover:underline">
                                    {{ \Illuminate\Support\Str::limit($item->website_url, 38) }}
                                </a>
                            @else
                                <span class="text-[#526075]">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div
                                tabindex="0"
                                data-tip-title="Merek: {{ $item->name }}"
                                data-tip-swatch="{{ $item->devices_count > 0 ? '#ffad20' : '#64748b' }}"
                                data-tip-text="Model terdaftar: {{ $item->devices_count }} unit"
                                data-tip-sub="Status katalog: {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}"
                                data-tip-pos="top"
                                class="w-28 cursor-help py-0.5"
                            >
                                <span class="block text-xs font-bold text-[#101a2c] mb-1">{{ $item->devices_count }} perangkat</span>
                                <div class="w-full h-1.5 bg-[#e5e9f0] rounded-none overflow-hidden">
                                    <div class="h-full rounded-none bg-[#11161d]" style="width: {{ $brandCovPct }}%;"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wider rounded-none {{ $item->is_active ? 'bg-emerald-700 text-white' : 'bg-[#eef1f6] text-[#3e4a5c]' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.brands.edit', $item->id) }}" class="text-xs font-extrabold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                                Ubah
                            </a>
                            <form action="{{ route('admin.brands.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus merek ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-[#526075]">
                            Belum ada data merek perangkat.
                            <a href="{{ route('admin.brands.create') }}" class="font-extrabold text-[#101a2c] underline ml-1">Tambah merek</a>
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
