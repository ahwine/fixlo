@extends('layouts.public')

@section('title', $tool->name . ' - Peralatan Servis Fixlo')

@section('content')
@php $toolImg = \App\Support\MediaStorage::url($tool->image); @endphp

<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-6">

    <div class="pt-10 sm:pt-12 pb-7">
        <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('essentials.index') }}" class="font-bold text-[#245cd7] hover:underline">Peralatan</a>
            <span aria-hidden="true">/</span>
            <span>{{ $tool->name }}</span>
        </nav>
        <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
            {{ $tool->name }}
        </h1>
        <p class="mt-2 text-sm sm:text-[15px] text-[#556070] max-w-3xl leading-relaxed">
            {{ $tool->description ?? 'Peralatan ini digunakan untuk membantu proses pembongkaran atau perawatan komponen perangkat dengan aman.' }}
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_300px] gap-7 items-start">
        <section class="space-y-5">
            <div class="h-[190px] sm:h-[230px] bg-[#f5f7fa] rounded-xl flex items-center justify-center overflow-hidden p-4">
                @if($toolImg)
                    <img src="{{ $toolImg }}" alt="{{ $tool->name }}" width="340" height="210" class="w-full h-full object-contain">
                @else
                    <x-tool-illustration :slug="$tool->slug" class="w-full h-44" />
                @endif
            </div>

            <div class="pt-3">
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight mb-4">
                    Panduan yang Menggunakan {{ $tool->name }} ({{ $guides->count() }})
                </h2>

                @if($guides->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach($guides as $guide)
                            @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index, 'showSummary' => true])
                        @endforeach
                    </div>
                @else
                    <div class="border border-[#e4e8ee] rounded-xl p-8 text-center text-sm text-[#556070]">
                        Belum ada panduan terbit yang menautkan peralatan ini.
                    </div>
                @endif
            </div>
        </section>

        <aside class="bg-[#f5f7fa] rounded-xl p-6 space-y-3">
            <h2 class="text-base font-bold text-[#101a2c]">Peralatan lainnya</h2>
            <ul class="divide-y divide-[#dde3ea] text-[13px]">
                @foreach($otherTools as $other)
                    <li class="py-2.5 first:pt-0 last:pb-0">
                        <a href="{{ route('essentials.show', $other->slug) }}" class="font-semibold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                            {{ $other->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>

</div>
@endsection
