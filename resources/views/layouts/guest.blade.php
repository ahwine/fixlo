@extends('layouts.public')

@section('title', config('app.name', 'Fixlo') . ' - Akun')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 py-7 sm:py-10">
    <div class="max-w-[1020px] mx-auto min-h-[65vh] border border-[#e4e8ee] rounded-[18px] overflow-hidden grid grid-cols-1 lg:grid-cols-2 bg-white">

        <aside class="bg-[#101a2c] text-white p-7 sm:p-12 flex flex-col justify-center">
            <span class="uppercase font-extrabold tracking-[1.6px] text-[11px] text-[#ffbc43]">
                Komunitas Fixlo
            </span>
            <p class="mt-4 text-3xl sm:text-[38px] font-extrabold tracking-tight leading-tight text-white">
                Perbaiki. Pelajari. Bagikan.
            </p>
            <p class="mt-3 text-sm sm:text-[15px] text-[#c6cfdd] leading-relaxed">
                Simpan panduan, catat riwayat pemeriksaan, dan bantu pengguna lain dengan pengalaman perbaikanmu.
            </p>
            <div class="max-w-[270px] mt-5">
                <x-redesign-hero-art :decorative="true" />
            </div>
        </aside>

        <div class="p-7 sm:p-12 self-center w-full">
            {{ $slot }}
        </div>

    </div>
</div>
@endsection
