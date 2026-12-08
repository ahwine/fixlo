@extends('layouts.public')

@section('title', 'Peralatan Servis - Fixlo')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-6">

    <div class="pt-10 sm:pt-12 pb-7">
        <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <span>Peralatan</span>
        </nav>
        <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
            Peralatan servis
        </h1>
        <p class="mt-2 text-sm sm:text-[15px] text-[#556070]">
            Kenali alat, fungsi, dan panduan yang menggunakannya.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @forelse($tools as $tool)
            @php $toolImg = \App\Support\MediaStorage::url($tool->image); @endphp
            <article class="border border-[#e4e8ee] rounded-xl p-4 bg-white flex flex-col justify-between">
                <div>
                    <div class="h-[125px] bg-[#f5f7fa] rounded-xl flex items-center justify-center overflow-hidden p-2">
                        @if($toolImg)
                            <img src="{{ $toolImg }}" alt="{{ $tool->name }}" width="220" height="120" loading="lazy" class="w-full h-full object-contain">
                        @else
                            <x-tool-illustration :slug="$tool->slug" class="w-full h-28" />
                        @endif
                    </div>
                    <h2 class="mt-3.5 text-base font-bold text-[#101a2c]">
                        {{ $tool->name }}
                    </h2>
                    <p class="mt-1 text-[13px] text-[#556070] leading-relaxed">
                        {{ $tool->description ?? 'Peralatan pendukung pembongkaran dan perawatan perangkat secara aman.' }}
                    </p>
                </div>

                <div class="mt-3.5 pt-3 border-t border-[#e4e8ee]">
                    <a href="{{ route('essentials.show', $tool->slug) }}" class="text-[13px] font-bold text-[#245cd7] hover:underline">
                        Lihat panduan terkait ({{ $tool->guides_count }})
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full border border-[#e4e8ee] rounded-xl p-10 text-center text-sm text-[#556070]">
                Belum ada daftar peralatan servis terdaftar.
            </div>
        @endforelse
    </div>

</div>
@endsection
