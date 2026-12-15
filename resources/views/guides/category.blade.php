@extends('layouts.public')

@section('title', $category->name . ' - Fixlo')

@section('content')

<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-8 sm:py-10">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3 flex flex-wrap items-center gap-1.5 font-semibold">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('guides.index') }}" class="font-bold text-[#245cd7] hover:underline">Panduan</a>
            <span aria-hidden="true">/</span>
            <span>{{ $category->name }}</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
            {{ $category->name }}
        </h1>
        <p class="mt-1.5 text-sm sm:text-[15px] text-[#4b5668]">
            Pilih merek perangkat untuk menampilkan daftar model yang didukung.
        </p>
    </div>
</div>

<div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-10 space-y-12">

    @if($brands->isNotEmpty())
        <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
            @foreach($brands as $brand)
                @php $brandLogo = \App\Support\MediaStorage::url($brand->logo); @endphp
                <a href="{{ route('guides.brand', [$category->slug, $brand->slug]) }}" class="group fixlo-card-interactive overflow-hidden flex flex-col justify-between">
                    <div class="p-2.5 pb-0">
                        <div class="fixlo-card-media h-[135px] sm:h-[152px] bg-white border border-[#e8ecf2] flex items-center justify-center p-2">
                            @if($brandLogo)
                                <img src="{{ $brandLogo }}" alt="{{ $brand->name }}" width="160" height="80" loading="lazy" class="max-h-20 w-auto object-contain p-4">
                            @else
                                <x-device-svg-illustration :category="$category->slug" :brand="$brand->slug" />
                            @endif
                        </div>
                    </div>
                    <div class="p-4">
                        <h2 class="text-base sm:text-[17px] font-extrabold text-[#101a2c] group-hover:text-[#245cd7]">
                            {{ $brand->name }}
                        </h2>
                        <p class="mt-0.5 text-xs sm:text-[13px] text-[#4b5668] font-medium">
                            Lihat model ({{ $brand->devices_count }} perangkat)
                        </p>
                    </div>
                </a>
            @endforeach
        </section>
    @else
        <div class="border border-[#dfe4ec] rounded-[3px] p-10 text-center space-y-2">
            <p class="text-sm font-bold text-[#101a2c]">Belum ada merek terdaftar pada kategori {{ $category->name }}.</p>
            <a href="{{ route('guides.index') }}" class="inline-block text-xs font-extrabold text-[#245cd7] hover:underline">Kembali ke pilihan perangkat</a>
        </div>
    @endif

    @if($popularDevices->isNotEmpty())
        <section>
            <div class="mb-5 pb-3 border-b border-[#dfe4ec]">
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight">
                    Langsung pilih model {{ $category->name }}
                </h2>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($popularDevices as $device)
                    @php $popImg = \App\Support\MediaStorage::url($device->image); @endphp
                    <a href="{{ route('guides.model', [$category->slug, $device->brand->slug, $device->slug]) }}" class="fixlo-card-interactive overflow-hidden flex flex-col justify-between group">
                        <div class="p-2.5 pb-0">
                            <div class="fixlo-card-media h-[184px] sm:h-[204px] bg-white border border-[#e8ecf2] flex items-center justify-center">
                                @if($popImg)
                                    <img src="{{ $popImg }}" alt="{{ $device->name }}" width="320" height="240" loading="lazy" class="w-full h-full object-contain p-1.5 bg-white">
                                @else
                                    <x-device-svg-illustration :category="$category->slug" :brand="$device->brand->slug" />
                                @endif
                            </div>
                        </div>
                        <div class="p-3.5">
                            <span class="inline-block bg-white/90 border border-[#dfe4ec] text-[#3e4a5c] text-[11px] font-extrabold px-2 py-0.5 rounded-none">
                                {{ $device->brand->name }}
                            </span>
                            <h3 class="mt-2 text-sm sm:text-base font-extrabold text-[#101a2c] group-hover:text-[#245cd7]">
                                {{ $device->name }}
                            </h3>
                            <p class="mt-1 text-xs text-[#4b5668] font-medium">
                                {{ $device->repair_guides_count }} panduan tersedia
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
