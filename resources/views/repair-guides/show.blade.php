@extends('layouts.public')

@section('title', $guide->title . ' - Fixlo')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-10" x-data="{ completedSteps: [] }">

    @if($guide->status !== 'published')
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-950 text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="font-bold">Pratinjau Panduan (Status: {{ $guide->status === 'pending' ? 'Menunggu Persetujuan Admin' : ucfirst($guide->status) }})</p>
                <p class="text-xs mt-0.5">Panduan ini belum tampil ke pengunjung publik sampai disetujui oleh Admin.</p>
            </div>
            @if($canEdit)
                <a href="{{ route('community.guides.edit', $guide->id) }}" class="px-4 py-2 rounded-lg bg-amber-500 text-slate-950 font-bold text-xs self-start">Lanjut Edit</a>
            @endif
        </div>
    @endif

    <!-- Breadcrumb Alur Guide -->
    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-slate-600 font-medium flex flex-wrap items-center gap-2">
        <a href="{{ route('guides.index') }}" class="hover:text-blue-600">Guide</a>
        <span>/</span>
        @if($guide->device && $guide->device->category && $guide->device->brand)
            <a href="{{ route('guides.category', $guide->device->category->slug) }}" class="hover:text-blue-600">{{ $guide->device->category->name }}</a>
            <span>/</span>
            <a href="{{ route('guides.brand', [$guide->device->category->slug, $guide->device->brand->slug]) }}" class="hover:text-blue-600">{{ $guide->device->brand->name }}</a>
            <span>/</span>
            <a href="{{ route('guides.model', [$guide->device->category->slug, $guide->device->brand->slug, $guide->device->slug]) }}" class="hover:text-blue-600">{{ $guide->device->name }}</a>
            <span>/</span>
        @endif
        <span class="text-slate-900 font-bold">{{ $guide->title }}</span>
    </nav>

    <!-- Header Panduan -->
    <header class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                @if($guide->is_community)
                    <span class="bg-indigo-50 text-indigo-800 border border-indigo-200 font-bold px-3 py-1 rounded">
                        Kontribusi Komunitas
                    </span>
                @else
                    <span class="bg-slate-900 text-white font-bold px-3 py-1 rounded">
                        Panduan Resmi Fixlo
                    </span>
                @endif

                @if($guide->difficulty === 'easy')
                    <span class="bg-emerald-100 text-emerald-900 font-bold px-3 py-1 rounded">Kesulitan: Mudah</span>
                @elseif($guide->difficulty === 'moderate')
                    <span class="bg-amber-100 text-amber-900 font-bold px-3 py-1 rounded">Kesulitan: Sedang</span>
                @else
                    <span class="bg-rose-100 text-rose-900 font-bold px-3 py-1 rounded">Kesulitan: Sulit</span>
                @endif

                <span class="bg-slate-100 text-slate-800 font-bold px-3 py-1 rounded">
                    Estimasi: {{ $guide->estimated_minutes ?? 30 }} menit
                </span>

                <span class="bg-slate-100 text-slate-800 font-bold px-3 py-1 rounded">
                    Risiko: {{ $guide->risk_level === 'high' ? 'Tinggi' : ($guide->risk_level === 'medium' ? 'Sedang' : 'Rendah') }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if($canEdit)
                    <a href="{{ route('community.guides.edit', $guide->id) }}" class="px-4 py-2 min-h-[44px] inline-flex items-center rounded-lg border border-blue-300 bg-blue-50 text-blue-800 text-xs font-bold hover:bg-blue-100 transition-colors">
                        Edit Panduan
                    </a>
                @endif

                @auth
                    <form action="{{ route('repair-guides.save', $guide->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 min-h-[44px] rounded-lg border text-xs font-bold transition-colors {{ $isSaved ? 'bg-amber-100 border-amber-300 text-amber-950' : 'bg-white border-slate-300 text-slate-800 hover:bg-slate-50' }}">
                            {{ $isSaved ? 'Tersimpan di Favorit' : 'Simpan Panduan' }}
                        </button>
                    </form>
                    <form action="{{ route('repair-guides.history', $guide->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="px-4 py-2 min-h-[44px] rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-colors">
                            Tandai Selesai
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 min-h-[44px] inline-flex items-center rounded-lg border border-slate-300 text-xs font-bold text-slate-800 hover:bg-slate-50">
                        Masuk untuk Simpan
                    </a>
                @endauth
            </div>
        </div>

        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
            {{ $guide->title }}
        </h1>
        <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
            {{ $guide->summary }}
        </p>

        @if($guide->author)
            <p class="text-xs text-slate-600 pt-2 border-t border-slate-100">
                Disusun oleh <strong class="text-slate-900">{{ $guide->author->name }}</strong>
                / Diperbarui {{ $guide->updated_at->translatedFormat('d M Y') }}
            </p>
        @endif
    </header>

    <!-- Persiapan & Peringatan Keselamatan -->
    @if($guide->prerequisites || $guide->warnings)
        <section class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @if($guide->prerequisites)
                <div class="bg-blue-50 border border-blue-200 p-5 rounded-2xl space-y-1.5">
                    <h2 class="text-xs font-bold text-blue-900 uppercase tracking-wider">Persiapan Sebelum Mulai</h2>
                    <p class="text-sm text-blue-950 leading-relaxed">{{ $guide->prerequisites }}</p>
                </div>
            @endif

            @if($guide->warnings)
                <div class="bg-amber-50 border border-amber-200 p-5 rounded-2xl flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-700 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div class="space-y-1">
                        <h2 class="text-xs font-bold text-amber-950 uppercase tracking-wider">Peringatan Keselamatan</h2>
                        <p class="text-sm text-amber-900 leading-relaxed">{{ $guide->warnings }}</p>
                    </div>
                </div>
            @endif
        </section>
    @endif

    <!-- Checklist Perkakas & Suku Cadang -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-3">
            <h2 class="font-bold text-slate-900 text-base">Perkakas yang Dibutuhkan</h2>
            @if($guide->tools->isNotEmpty())
                <ul class="space-y-2.5 text-sm text-slate-800">
                    @foreach($guide->tools as $tool)
                        <li>
                            <label class="flex items-start gap-3">
                                <input type="checkbox" class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span>
                                    <a href="{{ route('essentials.show', $tool->slug) }}" class="font-semibold text-blue-700 hover:underline">{{ $tool->name }}</a>
                                    @if($tool->description)
                                        <span class="block text-xs text-slate-600">{{ $tool->description }}</span>
                                    @endif
                                </span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-slate-600">Tidak memerlukan perkakas khusus.</p>
            @endif
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-3">
            <h2 class="font-bold text-slate-900 text-base">Suku Cadang (Sparepart)</h2>
            @if($guide->parts->isNotEmpty())
                <ul class="space-y-2.5 text-sm text-slate-800">
                    @foreach($guide->parts as $part)
                        <li>
                            <label class="flex items-start gap-3">
                                <input type="checkbox" class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span>
                                    <span class="font-semibold">{{ $part->name }}</span>
                                    @if($part->description)
                                        <span class="block text-xs text-slate-600">{{ $part->description }}</span>
                                    @endif
                                </span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-slate-600">Tidak memerlukan penggantian suku cadang.</p>
            @endif
        </div>
    </section>

    <!-- Langkah-Langkah Perbaikan -->
    <section class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-2xl font-bold text-slate-900">Langkah-Langkah Perbaikan</h2>
            @if($guide->steps->isNotEmpty())
                <span class="text-xs font-bold text-slate-800 bg-slate-200 px-3 py-1 rounded-full">
                    Progres: <span x-text="completedSteps.length">0</span> / {{ $guide->steps->count() }} langkah selesai
                </span>
            @endif
        </div>

        @forelse($guide->steps as $index => $step)
            @php $stepImg = \App\Support\MediaStorage::url($step->image); @endphp
            <article class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold text-sm flex items-center justify-center flex-shrink-0">
                            {{ $step->step_number ?? ($index + 1) }}
                        </span>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900">{{ $step->title }}</h3>
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50">
                        <input type="checkbox" value="{{ $step->id }}" x-model="completedSteps" class="rounded border-slate-300 text-blue-600">
                        <span>Selesai</span>
                    </label>
                </div>

                @if($stepImg)
                    <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-100 max-h-80">
                        <img src="{{ $stepImg }}" alt="Ilustrasi langkah {{ $step->step_number }}: {{ $step->title }}" width="800" height="450" loading="lazy" class="w-full h-full object-contain">
                    </div>
                @endif

                <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $step->content }}</p>

                @if($step->warning)
                    <div class="p-3.5 bg-amber-50 text-amber-950 border border-amber-200 text-xs sm:text-sm rounded-xl">
                        <strong>Perhatian:</strong> {{ $step->warning }}
                    </div>
                @endif
            </article>
        @empty
            <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center text-slate-600 text-sm">
                Langkah-langkah detail untuk panduan ini sedang dilengkapi.
            </div>
        @endforelse
    </section>

    @if($relatedGuides->isNotEmpty())
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-slate-900">Panduan Lain untuk Perangkat Ini</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($relatedGuides as $rg)
                    <a href="{{ route('repair-guides.show', $rg->slug) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-5 transition-colors">
                        <h3 class="text-sm font-bold text-slate-900 mb-1">{{ $rg->title }}</h3>
                        <p class="text-xs text-slate-600">{{ $rg->estimated_minutes ?? 30 }} menit</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Service Center Resmi di Bagian Bawah Panduan -->
    <section class="bg-[#0c1527] text-white rounded-2xl p-6 sm:p-8 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-white">Lebih Aman Ditangani Teknisi Resmi?</h2>
                <p class="text-sm text-slate-300 mt-1">
                    Jika baut aus, komponen berisiko tinggi, atau perangkat masih bergaransi, kunjungi service center resmi{{ $guide->device?->brand ? ' ' . $guide->device->brand->name : '' }}.
                </p>
            </div>
            <a href="{{ route('service-centers.index', ['brand' => $guide->device?->brand_id]) }}" class="inline-flex items-center justify-center px-5 py-2.5 min-h-[44px] rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm transition-colors flex-shrink-0">
                Buka Peta Service Center
            </a>
        </div>

        @if($serviceCenters->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                @foreach($serviceCenters as $center)
                    <div class="bg-slate-800/80 border border-slate-700 rounded-xl p-4 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-amber-400">{{ $center->type === 'official' ? 'Resmi (Official)' : 'Authorized' }}</span>
                            <span class="text-xs text-slate-300">{{ $center->city }}</span>
                        </div>
                        <h3 class="text-sm font-bold text-white">{{ $center->name }}</h3>
                        <p class="text-xs text-slate-300">{{ $center->address }}</p>
                        @if($center->supported_services)
                            <p class="text-[11px] text-slate-300 pt-1">Layanan: {{ $center->supported_services }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>

</div>
@endsection
