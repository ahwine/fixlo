@extends('layouts.public')

@section('title', $tool->name . ' - Peralatan Servis Fixlo')

@section('content')
@php $toolImg = \App\Support\MediaStorage::url($tool->image); @endphp

<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-8 sm:py-10">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3 flex flex-wrap items-center gap-1.5 font-semibold">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('essentials.index') }}" class="font-bold text-[#245cd7] hover:underline">Peralatan</a>
            <span aria-hidden="true">/</span>
            <span>{{ $tool->name }}</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
            {{ $tool->name }}
        </h1>
        <p class="mt-2 text-sm sm:text-[15px] text-[#4b5668] max-w-3xl leading-relaxed">
            {{ $tool->description ?? 'Peralatan ini digunakan untuk membantu proses pembongkaran atau perawatan komponen perangkat dengan aman.' }}
        </p>
    </div>
</div>

<div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_310px] gap-8 items-start">

        <section class="space-y-6">
            <div class="h-[190px] sm:h-[230px] border border-[#dfe4ec] rounded-[3px] bg-[#f1f4f8] flex items-center justify-center overflow-hidden p-4">
                @if($toolImg)
                    <img src="{{ $toolImg }}" alt="{{ $tool->name }}" width="340" height="210" class="w-full h-full object-contain bg-white">
                @else
                    <x-tool-illustration :slug="$tool->slug" class="w-full h-44" />
                @endif
            </div>

            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight mb-4 pb-3 border-b border-[#dfe4ec]">
                    Panduan yang Menggunakan {{ $tool->name }} ({{ $guides->count() }})
                </h2>

                @if($guides->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach($guides as $guide)
                            @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index, 'showSummary' => true])
                        @endforeach
                    </div>
                @else
                    <div class="border border-[#dfe4ec] rounded-[3px] p-8 text-center text-sm text-[#4b5668]">
                        Belum ada panduan terbit yang menautkan peralatan ini.
                    </div>
                @endif
            </div>
        </section>

        <aside class="bg-[#f4f6f9] border border-[#dfe4ec] rounded-[3px] p-5 sm:p-6 space-y-3">
            <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Peralatan lainnya</h2>
            <ul class="divide-y divide-[#dfe4ec] text-[13px]">
                @foreach($otherTools as $other)
                    <li class="py-2.5 first:pt-0 last:pb-0">
                        <a href="{{ route('essentials.show', $other->slug) }}" class="font-bold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                            {{ $other->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>

    </div>
</div>
@endsection
