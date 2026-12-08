@extends('layouts.public')

@section('title', $guide->title . ' - Fixlo')

@section('content')
@php
    $diffLabel = match ($guide->difficulty) {
        'easy' => 'Mudah',
        'moderate' => 'Sedang',
        default => 'Sulit',
    };
    $riskLabel = match ($guide->risk_level) {
        'high' => 'Tinggi',
        'medium' => 'Sedang',
        default => 'Rendah',
    };
    $catSlug = $guide->device?->category?->slug ?? 'handphone';
    $coverImg = \App\Support\MediaStorage::url($guide->device?->image);
@endphp

<!-- Pita Header Panduan Full-Width (0px Sharp) -->
<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-7 sm:py-9">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3.5 flex flex-wrap items-center gap-1.5 font-semibold">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('guides.index') }}" class="font-bold text-[#245cd7] hover:underline">Panduan</a>
            @if($guide->device && $guide->device->category && $guide->device->brand)
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.category', $guide->device->category->slug) }}" class="font-bold text-[#245cd7] hover:underline">{{ $guide->device->category->name }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.brand', [$guide->device->category->slug, $guide->device->brand->slug]) }}" class="font-bold text-[#245cd7] hover:underline">{{ $guide->device->brand->name }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.model', [$guide->device->category->slug, $guide->device->brand->slug, $guide->device->slug]) }}" class="font-bold text-[#245cd7] hover:underline">{{ $guide->device->name }}</a>
            @endif
        </nav>

        <div class="flex flex-wrap items-center gap-2 mb-2.5">
            @if($guide->is_community)
                <span class="inline-block bg-[#fff3db] border border-[#f2d291] text-[#7c4a00] text-[11px] font-extrabold px-2.5 py-0.5 rounded-[2px]">
                    Kontribusi Komunitas
                </span>
            @else
                <span class="inline-block bg-white border border-[#cfd6e0] text-[#101a2c] text-[11px] font-extrabold px-2.5 py-0.5 rounded-[2px]">
                    Panduan Resmi Fixlo
                </span>
            @endif
        </div>

        <h1 class="text-2xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
            {{ $guide->title }}
        </h1>
        <p class="mt-2 text-xs sm:text-sm text-[#4b5668] font-medium">
            {{ $guide->device?->name ?? 'Perangkat' }} · Kesulitan {{ $diffLabel }} · Estimasi {{ $guide->estimated_minutes ?? 30 }} menit
            @if($guide->author)
                · Ditulis oleh <strong class="text-[#101a2c]">{{ $guide->author->name }}</strong>
            @endif
        </p>
    </div>
</div>

<div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-8 sm:py-10" x-data="{ completedSteps: [] }">

    @if($guide->status !== 'published')
        <div class="mb-6 p-4 rounded-[3px] bg-[#fff8eb] border border-[#e5c174] text-[#6e4200] text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="font-extrabold">Pratinjau Panduan (Status: {{ $guide->status === 'pending' ? 'Menunggu Persetujuan Admin' : ucfirst($guide->status) }})</p>
                <p class="text-xs mt-0.5">Panduan ini belum tampil ke publik sampai disetujui oleh Admin.</p>
            </div>
            @if($canEdit)
                <a href="{{ route('community.guides.edit', $guide->id) }}" class="px-4 py-2 min-h-[44px] inline-flex items-center rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-xs self-start transition-colors">
                    Lanjut Edit
                </a>
            @endif
        </div>
    @endif

    <!-- Workspace 2 Kolom Tegas (1fr + 310px) -->
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_310px] gap-8 items-start">

        <div>
            <div class="h-[200px] sm:h-[270px] border border-[#dfe4ec] rounded-[3px] bg-[#f1f4f8] flex items-center justify-center overflow-hidden mb-6">
                @if($coverImg)
                    <img src="{{ $coverImg }}" alt="{{ $guide->title }}" width="640" height="270" fetchpriority="high" class="w-full h-full object-contain p-4 bg-white">
                @else
                    <x-schematic-placeholder :slug="$catSlug" label="BELUM ADA FOTO" />
                @endif
            </div>

            @if($guide->summary)
                <p class="text-sm sm:text-base text-[#101a2c] leading-relaxed mb-6">
                    {{ $guide->summary }}
                </p>
            @endif

            @if($guide->prerequisites || $guide->warnings)
                <section aria-label="Persiapan dan keselamatan" class="mb-7 space-y-3">
                    <h2 class="text-lg sm:text-xl font-extrabold text-[#101a2c] tracking-tight">
                        Persiapan dan keselamatan
                    </h2>
                    @if($guide->prerequisites)
                        <div class="bg-[#f4f6f9] border border-[#dfe4ec] p-4 rounded-[3px] text-[13px] sm:text-sm text-[#4b5668] leading-relaxed">
                            <strong class="text-[#101a2c]">Persiapan:</strong> {{ $guide->prerequisites }}
                        </div>
                    @endif
                    @if($guide->warnings)
                        <div class="bg-[#fff8eb] border border-[#e5c174] p-4 rounded-[3px] text-[13px] sm:text-sm text-[#6e4200] leading-relaxed">
                            <strong>Peringatan keselamatan:</strong> {{ $guide->warnings }}
                        </div>
                    @endif
                </section>
            @endif

            <!-- Langkah-Langkah Perbaikan -->
            <section aria-label="Langkah perbaikan">
                @forelse($guide->steps as $index => $step)
                    @php
                        $stepNum = $step->step_number ?? ($index + 1);
                        $stepImg = \App\Support\MediaStorage::url($step->image);
                    @endphp
                    <article id="langkah-{{ $stepNum }}" class="border-t border-[#dfe4ec] py-6 space-y-3.5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h3 class="text-base sm:text-lg font-extrabold text-[#101a2c] tracking-tight">
                                Langkah {{ $stepNum }}: {{ $step->title }}
                            </h3>

                            <label class="inline-flex items-center gap-2 text-xs font-bold text-[#4b5668] px-3 py-2 min-h-[44px] sm:min-h-[36px] rounded-[3px] border border-[#cfd6e0] hover:bg-[#f4f6f9]">
                                <input type="checkbox" value="{{ $step->id }}" x-model="completedSteps" class="rounded-[2px] border-slate-400 text-[#245cd7] focus:ring-[#245cd7]">
                                <span>Selesai</span>
                            </label>
                        </div>

                        @if($stepImg)
                            <div class="h-[210px] sm:h-[260px] border border-[#dfe4ec] rounded-[3px] bg-[#f1f4f8] flex items-center justify-center overflow-hidden">
                                <img src="{{ $stepImg }}" alt="Langkah {{ $stepNum }}: {{ $step->title }}" width="640" height="260" loading="lazy" class="w-full h-full object-contain bg-white">
                            </div>
                        @endif

                        <p class="text-sm sm:text-[15px] text-[#101a2c] leading-relaxed">
                            {{ $step->content }}
                        </p>

                        @if($step->warning)
                            <div class="bg-[#fff8eb] border border-[#e5c174] p-3.5 rounded-[3px] text-xs sm:text-[13px] text-[#6e4200]">
                                <strong>Perhatian:</strong> {{ $step->warning }}
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="border-t border-[#dfe4ec] py-8 text-sm text-[#4b5668]">
                        Langkah-langkah detail untuk panduan ini sedang dilengkapi.
                    </div>
                @endforelse
            </section>

            @if($relatedGuides->isNotEmpty())
                <section class="pt-8 border-t border-[#dfe4ec]">
                    <h2 class="text-lg sm:text-xl font-extrabold text-[#101a2c] tracking-tight mb-4">
                        Panduan lain untuk perangkat ini
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach($relatedGuides as $rg)
                            <a href="{{ route('repair-guides.show', $rg->slug) }}" class="border border-[#dfe4ec] hover:border-[#101a2c] rounded-[3px] p-4 bg-white transition-colors group">
                                <h3 class="text-sm font-extrabold text-[#101a2c] group-hover:text-[#245cd7]">{{ $rg->title }}</h3>
                                <p class="text-xs text-[#4b5668] mt-1">{{ $rg->estimated_minutes ?? 30 }} menit</p>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <!-- Panel Samping Kanan (Sudut Tegas 3px) -->
        <aside class="bg-[#f4f6f9] border border-[#dfe4ec] rounded-[3px] p-5 sm:p-6 space-y-5 lg:sticky lg:top-20">
            <div>
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Informasi panduan</h2>
                <dl class="mt-2.5 space-y-1.5 text-[13px] text-[#4b5668]">
                    <div class="flex justify-between">
                        <dt>Tingkat:</dt>
                        <dd class="font-extrabold text-[#101a2c]">{{ $diffLabel }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Durasi:</dt>
                        <dd class="font-extrabold text-[#101a2c]">{{ $guide->estimated_minutes ?? 30 }} menit</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Risiko:</dt>
                        <dd class="font-extrabold text-[#101a2c]">{{ $riskLabel }}</dd>
                    </div>
                    @if($guide->steps->isNotEmpty())
                        <div class="flex justify-between">
                            <dt>Progres:</dt>
                            <dd class="font-extrabold text-[#101a2c]"><span x-text="completedSteps.length">0</span> / {{ $guide->steps->count() }} langkah</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="pt-4 border-t border-[#dfe4ec]">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Alat yang diperlukan</h2>
                @if($guide->tools->isNotEmpty())
                    <ul class="mt-2.5 space-y-1.5 text-[13px]">
                        @foreach($guide->tools as $tool)
                            <li>
                                <a href="{{ route('essentials.show', $tool->slug) }}" class="font-bold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                                    {{ $tool->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-2 text-[13px] text-[#4b5668]">Tidak memerlukan peralatan khusus.</p>
                @endif
                <a href="{{ route('essentials.index') }}" class="inline-block mt-2.5 text-xs font-extrabold text-[#245cd7] hover:underline">
                    Lihat semua peralatan
                </a>
            </div>

            @if($guide->parts->isNotEmpty())
                <div class="pt-4 border-t border-[#dfe4ec]">
                    <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Suku cadang</h2>
                    <ul class="mt-2 space-y-1.5 text-[13px] text-[#101a2c] font-bold">
                        @foreach($guide->parts as $part)
                            <li>{{ $part->name }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="pt-4 border-t border-[#dfe4ec] space-y-2">
                @if($canEdit)
                    <a href="{{ route('community.guides.edit', $guide->id) }}" class="w-full px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-white hover:bg-[#e9edf3] border border-[#cfd6e0] text-[#101a2c] font-extrabold text-xs sm:text-sm transition-colors">
                        Edit panduan
                    </a>
                @endif

                @auth
                    <form action="{{ route('repair-guides.save', $guide->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 min-h-[44px] rounded-[3px] border font-extrabold text-xs sm:text-sm transition-colors {{ $isSaved ? 'bg-[#fff3db] border-[#e5c174] text-[#7c4a00]' : 'bg-white hover:bg-[#e9edf3] border-[#cfd6e0] text-[#101a2c]' }}">
                            {{ $isSaved ? 'Tersimpan di Favorit' : 'Simpan panduan' }}
                        </button>
                    </form>
                    <form action="{{ route('repair-guides.history', $guide->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="w-full px-4 py-2.5 min-h-[44px] rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-xs sm:text-sm transition-colors">
                            Tandai selesai
                        </button>
                    </form>
                @else
                    <button
                        type="button"
                        @click="$dispatch('open-auth-drawer', { mode: 'login' })"
                        class="w-full px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-white hover:bg-[#e9edf3] border border-[#cfd6e0] text-[#101a2c] font-extrabold text-xs sm:text-sm transition-colors"
                    >
                        Simpan panduan
                    </button>
                @endauth
            </div>

            <div class="pt-2 space-y-1.5 text-xs sm:text-[13px]">
                <a href="{{ route('community.index') }}" class="block font-extrabold text-[#245cd7] hover:underline py-0.5">
                    Diskusikan panduan
                </a>
                <a href="{{ route('service-centers.index', ['brand' => $guide->device?->brand_id]) }}" class="block font-extrabold text-[#245cd7] hover:underline py-0.5">
                    Cari bantuan teknisi resmi
                </a>
            </div>
        </aside>

    </div>

</div>
@endsection
