@extends('layouts.public')

@section('title', 'Peralatan - Fixlo')

@section('content')

<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-8 sm:py-10">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3 flex flex-wrap items-center gap-1.5 font-semibold">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <span>Peralatan</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
            Peralatan servis
        </h1>
        <p class="mt-1.5 text-sm sm:text-[15px] text-[#4b5668]">
            Kenali fungsi setiap perkakas kerja presisi beserta daftar prosedur perbaikan yang menggunakannya.
        </p>
    </div>
</div>

<div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-10">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        @forelse($tools as $tool)
            @php $toolImg = \App\Support\MediaStorage::url($tool->image); @endphp
            <a href="{{ route('essentials.show', $tool->slug) }}" class="group fixlo-card-interactive flex flex-col justify-between overflow-hidden">
                <div>
                    <div class="p-2.5 pb-0">
                        <div class="fixlo-card-media h-[135px] bg-white border border-[#e8ecf2] flex items-center justify-center p-3">
                            @if($toolImg)
                                <img src="{{ $toolImg }}" alt="{{ $tool->name }}" width="220" height="120" loading="lazy" class="w-full h-full object-contain">
                            @else
                                <x-tool-illustration :slug="$tool->slug" class="w-full h-28" />
                            @endif
                        </div>
                    </div>
                    <div class="p-4">
                        <h2 class="text-base font-extrabold text-[#101a2c] group-hover:text-[#245cd7] transition-colors">
                            {{ $tool->name }}
                        </h2>
                        <p class="mt-1.5 text-[13px] text-[#4b5668] leading-relaxed">
                            {{ $tool->description ?? 'Peralatan pendukung pembongkaran dan perawatan perangkat secara aman.' }}
                        </p>
                    </div>
                </div>

                <div class="px-4 py-3 border-t border-[#e8ecf2]">
                    <span class="text-xs sm:text-[13px] font-extrabold text-[#245cd7] group-hover:underline">
                        Lihat panduan terkait ({{ $tool->guides_count }})
                    </span>
                </div>
            </a>
        @empty
            <div class="col-span-full border border-[#dfe4ec] rounded-[3px] p-10 text-center text-sm text-[#4b5668]">
                Belum ada daftar peralatan servis terdaftar.
            </div>
        @endforelse
    </div>

</div>
@endsection
