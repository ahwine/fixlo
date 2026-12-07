@extends('layouts.public')

@section('title', 'Self-Service Essentials - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">
    <header class="space-y-2 max-w-3xl">
        <p class="text-xs font-bold text-blue-700 uppercase tracking-wider">Peralatan Dasar Servis Mandiri</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Self-Service Essentials</h1>
        <p class="text-sm sm:text-base text-slate-700">
            Kenali fungsi setiap perkakas dasar sebelum membongkar gadget. Menggunakan alat yang tepat mencegah baut aus, casing lecet, dan kerusakan kabel fleksibel.
        </p>
    </header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($tools as $tool)
            <a href="{{ route('essentials.show', $tool->slug) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-6 flex flex-col justify-between transition-colors group">
                <div class="space-y-2">
                    <span class="inline-block text-xs font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded">
                        Dipakai di {{ $tool->guides_count }} panduan
                    </span>
                    <h2 class="text-lg font-bold text-slate-900 group-hover:text-blue-600">{{ $tool->name }}</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $tool->description ?? 'Perkakas pendukung pembongkaran dan perawatan perangkat gadget.' }}</p>
                </div>
                <span class="text-xs font-bold text-blue-700 mt-5 inline-block">Lihat panduan terkait</span>
            </a>
        @empty
            <div class="col-span-full bg-white border border-slate-200 rounded-2xl p-10 text-center text-sm text-slate-600">
                Belum ada daftar perkakas esensial di database.
            </div>
        @endforelse
    </div>
</div>
@endsection
