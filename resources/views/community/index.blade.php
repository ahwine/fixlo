@extends('layouts.public')

@section('title', 'Komunitas Fixlo - Segera Hadir')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-6">

    <div class="pt-10 sm:pt-12 pb-7">
        <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <span>Komunitas</span>
        </nav>
        <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
            Komunitas Fixlo
        </h1>
        <p class="mt-2 text-sm sm:text-[15px] text-[#556070]">
            Ruang diskusi kerusakan perangkat dan berbagi pengalaman antar pengguna.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-8">
            <div class="border border-[#e4e8ee] rounded-xl p-7 sm:p-9 bg-white space-y-4">
                <span class="inline-block bg-[#fff0d4] text-[#885300] text-[11px] font-bold px-2.5 py-1 rounded-[5px]">
                    Segera Hadir
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight">
                    Forum diskusi komunitas belum diaktifkan
                </h2>
                <p class="text-sm sm:text-[15px] text-[#556070] leading-relaxed">
                    Halaman diskusi tanya-jawab komunitas masih dikosongkan pada tahap pengembangan ini. Sambil menunggu fitur diskusi dibuka, kamu sudah dapat berkontribusi menulis panduan perbaikan untuk model perangkat yang terdaftar atau menjalankan cek gejala awal.
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="{{ route('community.guides.create') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-sm transition-colors">
                        Tulis panduan komunitas
                    </a>
                    <a href="{{ route('guides.index') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-white hover:bg-[#f5f7fa] border border-[#cdd5df] text-[#101a2c] font-bold text-sm transition-colors">
                        Telusuri panduan
                    </a>
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 bg-[#f5f7fa] rounded-xl p-6 space-y-4">
            <div class="space-y-1.5">
                <h2 class="text-base font-bold text-[#101a2c]">Kontribusi panduan</h2>
                <p class="text-[13px] text-[#556070] leading-relaxed">
                    Setiap pengguna terdaftar sudah dapat menulis panduan langkah demi langkah pada model perangkat yang tersedia. Panduan akan ditinjau Admin sebelum diterbitkan.
                </p>
            </div>
            <div>
                <a href="{{ route('guides.index') }}" class="text-sm font-bold text-[#245cd7] hover:underline">
                    Pilih model perangkat
                </a>
            </div>
        </aside>
    </div>

</div>
@endsection
