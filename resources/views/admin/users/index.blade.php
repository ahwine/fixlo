@extends('layouts.admin')
@section('title', 'Pengguna - Admin Fixlo')
@section('breadcrumb', 'Pengguna')

@section('content')
<div class="mt-5 bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Manajemen Akun Pengguna</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Kelola akun administrator dan kontributor komunitas Fixlo.</p>
        </div>
        <a
            href="{{ route('admin.users.create') }}"
            class="min-h-[38px] px-4 py-2 inline-flex items-center justify-center bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors self-start sm:self-auto"
        >
            Tambah Pengguna
        </a>
    </div>

    <div class="overflow-x-auto mt-3">
        <table class="min-w-full divide-y divide-[#e5e9f0] text-sm">
            <thead>
                <tr>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Pengguna</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Peran Akses</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Terdaftar</th>
                    <th class="px-6 py-3.5 text-right text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eef1f6]">
                @forelse($items as $item)
                    <tr class="hover:bg-[#f8fafc]">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-[#11161d] text-[#ffad20] font-extrabold text-xs grid place-items-center flex-shrink-0 rounded-none" aria-hidden="true">
                                    {{ strtoupper(substr($item->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-extrabold text-[#101a2c]">{{ $item->name }}</p>
                                    <p class="text-xs text-[#526075]">{{ $item->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                tabindex="0"
                                data-tip-title="Hak Akses Akun"
                                data-tip-swatch="{{ $item->role === 'admin' ? '#ffad20' : '#047857' }}"
                                data-tip-text="Peran: {{ $item->role === 'admin' ? 'Administrator Penuh' : 'Kontributor Komunitas' }}"
                                data-tip-sub="{{ $item->role === 'admin' ? 'Akses penuh CRUD katalog & moderasi' : 'Mengirim panduan & menyimpan bookmark' }}"
                                data-tip-pos="top"
                                class="inline-block cursor-help px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wider rounded-none {{ $item->role === 'admin' ? 'bg-[#11161d] text-[#ffad20]' : 'bg-[#eef1f6] text-[#3e4a5c]' }}"
                            >
                                {{ $item->role === 'admin' ? 'Administrator' : 'Kontributor / Pengguna' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-[#3e4a5c]">
                            {{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.users.edit', $item->id) }}" class="text-xs font-extrabold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                                Ubah
                            </a>
                            <form action="{{ route('admin.users.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus pengguna ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-sm text-[#526075]">
                            Belum ada pengguna terdaftar.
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
