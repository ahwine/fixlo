@extends('layouts.public')

@section('title', $guide->title . ' - Fixlo')

@section('content')
<div class="bg-white border-b border-slate-200" x-data="{ completedSteps: [] }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-6">

        @if($guide->status !== 'published')
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-950 text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="font-bold">Pratinjau Panduan (Status: {{ $guide->status === 'pending' ? 'Menunggu Persetujuan Admin' : ucfirst($guide->status) }})</p>
                    <p class="text-xs mt-0.5">Panduan ini belum tampil ke pengunjung publik sampai disetujui oleh Admin.</p>
                </div>
                @if($canEdit)
                    <a href="{{ route('community.guides.edit', $guide->id) }}" class="px-4 py-2 min-h-[44px] inline-flex items-center rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs self-start transition-colors">
                        Lanjut Edit
                    </a>
                @endif
            </div>
        @endif

        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-slate-600 font-medium flex flex-wrap items-center gap-2">
            <a href="{{ route('guides.index') }}" class="hover:text-blue-700 py-1">Guide</a>
            <span aria-hidden="true">/</span>
            @if($guide->device && $guide->device->category && $guide->device->brand)
                <a href="{{ route('guides.category', $guide->device->category->slug) }}" class="hover:text-blue-700 py-1">{{ $guide->device->category->name }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.brand', [$guide->device->category->slug, $guide->device->brand->slug]) }}" class="hover:text-blue-700 py-1">{{ $guide->device->brand->name }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.model', [$guide->device->category->slug, $guide->device->brand->slug, $guide->device->slug]) }}" class="hover:text-blue-700 py-1">{{ $guide->device->name }}</a>
                <span aria-hidden="true">/</span>
            @endif
            <span class="text-slate-900 font-bold py-1">{{ $guide->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start pt-1">

            <!-- Kolom Utama Prosedur Panduan (Sejajar kiri dengan logo Fixlo) -->
            <div class="lg:col-span-8">

                <header class="space-y-4">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        @if($guide->is_community)
                            <span class="bg-indigo-50 text-indigo-900 border border-indigo-200 font-bold px-2.5 py-1 rounded">
                                Kontribusi Komunitas
                            </span>
                        @else
                            <span class="bg-[#0c1527] text-white font-bold px-2.5 py-1 rounded">
                                Panduan Resmi Fixlo
                            </span>
                        @endif

                        @if($guide->difficulty === 'easy')
                            <span class="bg-emerald-100 text-emerald-900 font-bold px-2.5 py-1 rounded">Kesulitan: Mudah</span>
                        @elseif($guide->difficulty === 'moderate')
                            <span class="bg-amber-100 text-amber-950 font-bold px-2.5 py-1 rounded">Kesulitan: Sedang</span>
                        @else
                            <span class="bg-rose-100 text-rose-900 font-bold px-2.5 py-1 rounded">Kesulitan: Sulit</span>
                        @endif

                        <span class="text-slate-700 font-semibold px-1">
                            Estimasi {{ $guide->estimated_minutes ?? 30 }} menit
                        </span>
                        <span aria-hidden="true" class="text-slate-600">/</span>
                        <span class="text-slate-700 font-semibold px-1">
                            Risiko {{ $guide->risk_level === 'high' ? 'Tinggi' : ($guide->risk_level === 'medium' ? 'Sedang' : 'Rendah') }}
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0c1527] tracking-tight leading-tight">
                        {{ $guide->title }}
                    </h1>

                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
                        {{ $guide->summary }}
                    </p>

                    <div class="pt-2 flex flex-wrap items-center justify-between gap-4 border-y border-slate-200 py-3">
                        <div class="text-xs text-slate-600">
                            @if($guide->author)
                                Disusun oleh <strong class="text-slate-900">{{ $guide->author->name }}</strong>
                                / Diperbarui {{ $guide->updated_at->translatedFormat('d M Y') }}
                            @else
                                Diperbarui {{ $guide->updated_at->translatedFormat('d M Y') }}
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if($canEdit)
                                <a href="{{ route('community.guides.edit', $guide->id) }}" class="px-3.5 py-2 min-h-[44px] inline-flex items-center rounded-lg border border-blue-300 bg-blue-50 text-blue-800 text-xs font-bold hover:bg-blue-100 transition-colors">
                                    Edit Panduan
                                </a>
                            @endif

                            @auth
                                <form action="{{ route('repair-guides.save', $guide->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-2 min-h-[44px] rounded-lg border text-xs font-bold transition-colors {{ $isSaved ? 'bg-amber-100 border-amber-300 text-amber-950' : 'bg-white border-slate-300 text-slate-800 hover:bg-slate-50' }}">
                                        {{ $isSaved ? 'Tersimpan di Favorit' : 'Simpan Panduan' }}
                                    </button>
                                </form>
                                <form action="{{ route('repair-guides.history', $guide->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="px-3.5 py-2 min-h-[44px] rounded-lg bg-[#0c1527] hover:bg-slate-800 text-white text-xs font-bold transition-colors">
                                        Tandai Selesai
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="px-3.5 py-2 min-h-[44px] inline-flex items-center rounded-lg border border-slate-300 text-xs font-bold text-slate-800 hover:bg-slate-50 transition-colors">
                                    Masuk untuk Simpan
                                </a>
                            @endauth
                        </div>
                    </div>
                </header>

                @if($guide->prerequisites || $guide->warnings)
                    <section aria-label="Catatan persiapan dan keselamatan" class="mt-6 space-y-3">
                        @if($guide->prerequisites)
                            <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl space-y-1">
                                <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Persiapan Sebelum Mulai</h2>
                                <p class="text-sm text-slate-700 leading-relaxed">{{ $guide->prerequisites }}</p>
                            </div>
                        @endif

                        @if($guide->warnings)
                            <div class="bg-amber-50 border border-amber-200 p-4 rounded-xl flex items-start gap-3">
                                <svg class="w-5 h-5 text-amber-800 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <div class="space-y-0.5">
                                    <h2 class="text-xs font-bold text-amber-950 uppercase tracking-wider">Peringatan Keselamatan</h2>
                                    <p class="text-sm text-amber-950 leading-relaxed">{{ $guide->warnings }}</p>
                                </div>
                            </div>
                        @endif
                    </section>
                @endif

                @if($guide->steps->count() > 1)
                    <section aria-labelledby="heading-ringkasan-langkah" class="mt-7 space-y-2.5">
                        <h2 id="heading-ringkasan-langkah" class="text-base font-bold text-slate-900">
                            Urutan tahapan prosedur ini:
                        </h2>
                        <ul class="list-disc pl-5 space-y-1.5 text-sm text-slate-800">
                            @foreach($guide->steps as $index => $step)
                                @php $num = $step->step_number ?? ($index + 1); @endphp
                                <li>
                                    <a href="#langkah-{{ $num }}" class="hover:text-blue-700 hover:underline font-medium">
                                        Langkah {{ $num }}: {{ $step->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                <hr class="border-slate-300 my-8">

                <!-- Langkah-Langkah Perbaikan Terbuka -->
                <section aria-labelledby="heading-langkah" class="space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 id="heading-langkah" class="text-xl sm:text-2xl font-bold text-slate-900">Langkah-Langkah Perbaikan</h2>
                        @if($guide->steps->isNotEmpty())
                            <span class="text-xs font-bold text-slate-800 bg-slate-100 border border-slate-200 px-3 py-1 rounded-md">
                                Progres: <span x-text="completedSteps.length">0</span> / {{ $guide->steps->count() }} selesai
                            </span>
                        @endif
                    </div>

                    @if($guide->steps->isNotEmpty())
                        <div class="divide-y divide-slate-200">
                            @foreach($guide->steps as $index => $step)
                                @php
                                    $stepNum = $step->step_number ?? ($index + 1);
                                    $stepImg = \App\Support\MediaStorage::url($step->image);
                                @endphp
                                <article id="langkah-{{ $stepNum }}" class="py-7 first:pt-2 last:pb-0 space-y-4 scroll-mt-24">
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900">
                                            {{ $stepNum }}. {{ $step->title }}
                                        </h3>

                                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 px-3 py-2 min-h-[44px] sm:min-h-[36px] rounded-lg border border-slate-200 hover:bg-slate-50">
                                            <input type="checkbox" value="{{ $step->id }}" x-model="completedSteps" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                            <span>Tandai selesai</span>
                                        </label>
                                    </div>

                                    @if($stepImg)
                                        <figure class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50 max-h-96">
                                            <img src="{{ $stepImg }}" alt="Ilustrasi langkah {{ $stepNum }}: {{ $step->title }}" width="800" height="450" loading="lazy" class="w-full h-full object-contain">
                                        </figure>
                                    @endif

                                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $step->content }}</p>

                                    @if($step->warning)
                                        <div class="p-3.5 bg-amber-50 text-amber-950 border border-amber-200 text-xs sm:text-sm rounded-xl">
                                            <strong>Perhatian:</strong> {{ $step->warning }}
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="py-8 border-y border-slate-200 text-slate-600 text-sm">
                            Langkah-langkah detail untuk panduan ini sedang dilengkapi.
                        </div>
                    @endif
                </section>

                @if($relatedGuides->isNotEmpty())
                    <hr class="border-slate-200 my-9">

                    <section aria-labelledby="heading-terkait" class="space-y-3">
                        <h2 id="heading-terkait" class="text-lg font-bold text-slate-900">Panduan Lain untuk Perangkat Ini</h2>
                        <ul class="divide-y divide-slate-200 border-y border-slate-200">
                            @foreach($relatedGuides as $rg)
                                <li>
                                    <a href="{{ route('repair-guides.show', $rg->slug) }}" class="py-3 min-h-[44px] flex items-baseline justify-between gap-4 hover:bg-slate-50 px-2 -mx-2 rounded transition-colors group">
                                        <span class="text-sm font-bold text-slate-900 group-hover:text-blue-700">{{ $rg->title }}</span>
                                        <span class="text-xs text-slate-600 flex-shrink-0">{{ $rg->estimated_minutes ?? 30 }} menit</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

            </div>

            <!-- Kolom Kanan: Perkakas, Suku Cadang, & Bantuan Teknisi (Sejajar kanan dengan tombol Daftar) -->
            <aside aria-label="Perkakas dan suku cadang" class="lg:col-span-4 lg:pl-10 lg:border-l lg:border-slate-200 space-y-8">

                <section aria-labelledby="heading-perkakas-panduan" class="space-y-5">
                    <h2 id="heading-perkakas-panduan" class="text-xs font-bold uppercase tracking-wider text-slate-600">
                        Perkakas yang Dibutuhkan
                    </h2>

                    @if($guide->tools->isNotEmpty())
                        <div class="space-y-7">
                            @foreach($guide->tools as $tool)
                                @php $toolImg = \App\Support\MediaStorage::url($tool->image); @endphp
                                <div class="space-y-2.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <label class="flex items-start gap-2.5 text-sm font-bold text-slate-900">
                                            <input type="checkbox" class="mt-1 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                            <span>
                                                <a href="{{ route('essentials.show', $tool->slug) }}" class="hover:text-blue-700 hover:underline">
                                                    {{ $tool->name }}
                                                </a>
                                            </span>
                                        </label>
                                    </div>

                                    <a href="{{ route('essentials.show', $tool->slug) }}" class="block py-1">
                                        @if($toolImg)
                                            <img src="{{ $toolImg }}" alt="{{ $tool->name }}" width="240" height="150" loading="lazy" class="w-full h-32 object-contain">
                                        @else
                                            <x-tool-illustration :slug="$tool->slug" class="w-full h-32" />
                                        @endif
                                    </a>

                                    @if($tool->description)
                                        <p class="text-xs text-slate-600 leading-relaxed">{{ $tool->description }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-600">Tidak memerlukan perkakas khusus.</p>
                    @endif
                </section>

                <hr class="border-slate-200">

                <section aria-labelledby="heading-sparepart" class="space-y-3">
                    <h2 id="heading-sparepart" class="text-xs font-bold uppercase tracking-wider text-slate-600">
                        Suku Cadang (Sparepart)
                    </h2>
                    @if($guide->parts->isNotEmpty())
                        <ul class="space-y-2.5 text-sm text-slate-800">
                            @foreach($guide->parts as $part)
                                <li>
                                    <label class="flex items-start gap-2.5 py-0.5">
                                        <input type="checkbox" class="mt-1 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                        <span>
                                            <span class="font-semibold text-slate-900">{{ $part->name }}</span>
                                            @if($part->description)
                                                <span class="block text-xs text-slate-600 mt-0.5">{{ $part->description }}</span>
                                            @endif
                                        </span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-slate-600">Tidak memerlukan penggantian suku cadang.</p>
                    @endif
                </section>

                <hr class="border-slate-200">

                <section aria-labelledby="heading-sc-bawah" class="space-y-2.5">
                    <h2 id="heading-sc-bawah" class="text-sm font-bold text-slate-900">
                        Lebih Aman Ditangani Teknisi Resmi?
                    </h2>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Jika baut aus, komponen berisiko tinggi, atau perangkat masih bergaransi, bawa ke service center resmi{{ $guide->device?->brand ? ' ' . $guide->device->brand->name : '' }}.
                    </p>
                    @if($serviceCenters->isNotEmpty())
                        <ul class="space-y-1 text-xs text-slate-600 pt-1">
                            @foreach($serviceCenters->take(3) as $center)
                                <li>
                                    <span class="font-semibold text-slate-800">{{ $center->name }}</span> ({{ $center->city }})
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <div>
                        <a href="{{ route('service-centers.index', ['brand' => $guide->device?->brand_id]) }}" class="inline-flex items-center min-h-[44px] text-xs sm:text-sm font-bold text-blue-700 hover:underline">
                            Buka peta service center{{ $guide->device?->brand ? ' ' . $guide->device->brand->name : '' }}
                        </a>
                    </div>
                </section>

            </aside>

        </div>
    </div>
</div>
@endsection
