@extends('layouts.admin')
@section('title', 'Pengguna - Admin')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Pengguna</h1>
    <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700">Tambah Pengguna</a>
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Peran</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($items as $item)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $item->name }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $item->email }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-0.5 rounded text-xs font-semibold {{ $item->role === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700' }}">
                            {{ $item->role === 'admin' ? 'Admin' : 'Pengguna' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <a href="{{ route('admin.users.edit', $item->id) }}" class="text-blue-600 hover:underline font-medium">Ubah</a>
                        <form action="{{ route('admin.users.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus pengguna ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-slate-500">Belum ada pengguna terdaftar.</td>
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
