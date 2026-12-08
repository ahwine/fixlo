@extends('layouts.public')

@section('title', $category->name . ' - Pilih Merek di Fixlo')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-6">

    <div class="pt-10 sm:pt-12 pb-7">
        <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('guides.index') }}" class="font-bold text-[#245cd7] hover:underline">Panduan</a>
            <span aria-hidden="true">/</span>
            <span>{{ $category->name }}</span>
        </nav>
        <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
            {{ $category->name }}
        </h1>
        <p class="mt-2 text-sm sm:text-[15px] text-[#556070]">
            Pilih merek perangkatmu.
        </p>
    </div>

    @if($brands->isNotEmpty())
        <section class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
            @foreach($brands as $brand)
                @php $brandLogo = \App\Support\MediaStorage::url($brand->logo); @endphp
                <a href="{{ route('guides.brand', [$category->slug, $brand->slug]) }}" class="group block min-w-0 transition-transform hover:-translate-y-0.5">
                    <div class="h-[120px] sm:h-[145px] bg-[#f5f7fa] rounded-xl flex items-center justify-center overflow-hidden p-4">
                        @if($brandLogo)
                            <img src="{{ $brandLogo }}" alt="{{ $brand->name }}" width="160" height="80" loading="lazy" class="max-h-20 w-auto object-contain">
                        @else
                            <x-device-art :slug="$category->slug" :variant="$loop->index" />
                        @endif
                    </div>
                    <h2 class="mt-3 text-base sm:text-[17px] font-bold text-[#101a2c] group-hover:text-[#245cd7]">
                        {{ $brand->name }}
                    </h2>
                    <p class="mt-0.5 text-[13px] text-[#556070]">
                        Lihat model ({{ $brand->devices_count }} perangkat)
                    </p>
                </a>
            @endforeach
        </section>
    @else
        <div class="border border-[#e4e8ee] rounded-xl p-10 text-center space-y-2">
            <p class="text-sm font-bold text-[#101a2c]">Belum ada merek terdaftar pada kategori {{ $category->name }}.</p>
            <a href="{{ route('guides.index') }}" class="inline-block text-xs font-bold text-[#245cd7] hover:underline">Kembali ke pilihan perangkat</a>
        </div>
    @endif

    @if($popularDevices->isNotEmpty())
        <section class="pt-12 sm:pt-[52px]">
            <div class="mb-5">
                <h2 class="text-2xl sm:text-[26px] font-extrabold text-[#101a2c] tracking-tight">
                    Langsung pilih model {{ $category->name }}
                </h2>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($popularDevices as $device)
                    <a href="{{ route('guides.model', [$category->slug, $device->brand->slug, $device->slug]) }}" class="border border-[#e4e8ee] hover:border-[#cdd5df] rounded-xl p-4 bg-white transition-colors group">
                        <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2 py-0.5 rounded-[5px]">
                            {{ $device->brand->name }}
                        </span>
                        <h3 class="mt-2 text-sm sm:text-base font-bold text-[#101a2c] group-hover:text-[#245cd7]">
                            {{ $device->name }}
                        </h3>
                        <p class="mt-1 text-xs text-[#556070]">
                            {{ $device->repair_guides_count }} panduan tersedia
                        </p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
