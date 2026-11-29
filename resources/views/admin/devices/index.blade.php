@extends('layouts.admin')
@section('title', 'Perangkat - Admin')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Perangkat Gadget</h1>
    <a href="{{ route('admin.devices.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700">Tambah Perangkat</a>
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Nama Perangkat</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Kategori & Merek</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Nomor Model</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($items as $item)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $item->name }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $item->category?->name ?? '-' }} / {{ $item->brand?->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $item->model_number ?? '-' }}</td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <a href="{{ route('admin.devices.edit', $item->id) }}" class="text-blue-600 hover:underline font-medium">Kelola & Ubah</a>
                        <form action="{{ route('admin.devices.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus perangkat ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-slate-500">Belum ada data perangkat.</td>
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
