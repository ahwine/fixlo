@extends('layouts.public')

@section('title', 'Komunitas - Fixlo')

@section('content')

<!-- Sub-Navigasi Bar Penuh (Tajam 0px, Berbeda Proporsi dari Header) -->
<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1220px] mx-auto px-4 sm:px-8 flex flex-wrap items-center gap-6 text-xs sm:text-[13px] font-extrabold">
        <span class="py-3.5 border-b-2 border-[#101a2c] text-[#101a2c]">
            Komunitas
        </span>
        <a href="{{ route('community.guides.create') }}" class="py-3.5 text-[#4b5668] hover:text-[#101a2c] transition-colors">
            Kontribusi Panduan
        </a>
        <a href="{{ route('repair-guides.index') }}" class="py-3.5 text-[#4b5668] hover:text-[#101a2c] transition-colors">
            Panduan Terbit
        </a>
    </div>
</div>

<div class="w-full max-w-[1220px] mx-auto px-4 sm:px-8 py-10 space-y-10">

    <!-- Header Halaman Rata Kiri + Tombol Kanan -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-[#dfe4ec]">
        <div>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight">
                Komunitas Perbaikan Fixlo
            </h1>
            <p class="mt-1.5 text-sm sm:text-[15px] text-[#4b5668]">
                Berkontribusi menulis prosedur perbaikan perangkat sekarang, sementara fitur diskusi forum sedang disiapkan.
            </p>
        </div>
        <a href="{{ route('community.guides.create') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-xs sm:text-sm transition-colors self-start">
            Tulis Panduan
        </a>
    </div>

    <!-- 4 Kartu Struktur Komunitas (2 Fitur Aktif + 2 Placeholder Jujur "Segera Hadir") -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <!-- Kartu 1: Aktif -->
        <article class="fixlo-card-interactive flex flex-col justify-between overflow-hidden">
            <div>
                <div class="p-2.5 pb-0">
                    <div class="fixlo-card-media h-[145px] border border-[#e8ecf2]">
                        <x-schematic-placeholder slug="community-write" label="AKTIF" />
                    </div>
                </div>
                <div class="p-5 space-y-2">
                    <h2 class="text-base font-extrabold text-[#101a2c]">
                        Tulis Panduan Servis
                    </h2>
                    <p class="text-[13px] text-[#4b5668] leading-relaxed">
                        Susun prosedur perbaikan langkah demi langkah pada model yang terdaftar untuk ditinjau Admin.
                    </p>
                </div>
            </div>
            <div class="px-5 pb-5">
                <a href="{{ route('community.guides.create') }}" class="w-full px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-[#101a2c] hover:bg-slate-800 text-white font-extrabold text-xs transition-colors">
                    Buat Panduan
                </a>
            </div>
        </article>

        <!-- Kartu 2: Aktif -->
        <article class="fixlo-card-interactive flex flex-col justify-between overflow-hidden">
            <div>
                <div class="p-2.5 pb-0">
                    <div class="fixlo-card-media h-[145px] border border-[#e8ecf2]">
                        <x-schematic-placeholder slug="community-learn" label="AKTIF" />
                    </div>
                </div>
                <div class="p-5 space-y-2">
                    <h2 class="text-base font-extrabold text-[#101a2c]">
                        Pelajari Kontribusi
                    </h2>
                    <p class="text-[13px] text-[#4b5668] leading-relaxed">
                        Baca panduan dari tim Fixlo dan kontributor komunitas yang telah lolos verifikasi keamanan.
                    </p>
                </div>
            </div>
            <div class="px-5 pb-5">
                <a href="{{ route('repair-guides.index') }}" class="w-full px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-white hover:bg-[#f4f6f9] border border-[#cfd6e0] text-[#101a2c] font-extrabold text-xs transition-colors">
                    Lihat Panduan
                </a>
            </div>
        </article>

        <!-- Kartu 3: Kosong Jujur / Segera Hadir -->
        <article class="border border-[#dfe4ec] rounded-none bg-[#fafbfc] flex flex-col justify-between overflow-hidden">
            <div>
                <div class="p-2.5 pb-0">
                    <div class="fixlo-card-media h-[145px] border border-[#e8ecf2]">
                        <x-schematic-placeholder slug="community-qa" label="SEGERA HADIR" />
                    </div>
                </div>
                <div class="p-5 space-y-2">
                    <h2 class="text-base font-extrabold text-[#101a2c]">
                        Forum Tanya Jawab
                    </h2>
                    <p class="text-[13px] text-[#4b5668] leading-relaxed">
                        Ruang tanya-jawab masalah teknis antar pemilik perangkat belum dihubungkan pada versi ini.
                    </p>
                </div>
            </div>
            <div class="px-5 pb-5">
                <span aria-disabled="true" class="w-full px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-[#eef1f6] border border-[#d5dce6] text-[#4b5668] font-extrabold text-xs">
                    Segera Hadir
                </span>
            </div>
        </article>

        <!-- Kartu 4: Kosong Jujur / Segera Hadir -->
        <article class="border border-[#dfe4ec] rounded-none bg-[#fafbfc] flex flex-col justify-between overflow-hidden">
            <div>
                <div class="p-2.5 pb-0">
                    <div class="fixlo-card-media h-[145px] border border-[#e8ecf2]">
                        <x-schematic-placeholder slug="community-event" label="SEGERA HADIR" />
                    </div>
                </div>
                <div class="p-5 space-y-2">
                    <h2 class="text-base font-extrabold text-[#101a2c]">
                        Catatan & Kegiatan
                    </h2>
                    <p class="text-[13px] text-[#4b5668] leading-relaxed">
                        Cerita pengalaman restorasi perangkat dan agenda bengkel komunitas belum diaktifkan.
                    </p>
                </div>
            </div>
            <div class="px-5 pb-5">
                <span aria-disabled="true" class="w-full px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-[#eef1f6] border border-[#d5dce6] text-[#4b5668] font-extrabold text-xs">
                    Segera Hadir
                </span>
            </div>
        </article>

    </section>

    <!-- Panel Bawah Gelap 2 Kolom: Alur Kontribusi Fixlo -->
    <section class="bg-[#101a2c] text-white rounded-[3px] overflow-hidden grid grid-cols-1 lg:grid-cols-12 border border-[#1e2d47]">
        <div class="lg:col-span-7 p-7 sm:p-9 space-y-4">
            <span class="uppercase font-extrabold tracking-[1.5px] text-[11px] text-[#ffbf50]">
                Kontribusi Terbuka Terkendali
            </span>
            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                Bantu pengguna lain merawat perangkat lebih lama
            </h2>
            <p class="text-sm text-[#c3cfdf] leading-relaxed">
                Tidak ada satu orang yang hafal cara membongkar seluruh perangkat, namun pengalamanmu mengganti satu komponen dapat menyelamatkan perangkat orang lain. Pilih model yang sudah tersedia di katalog Fixlo untuk mulai menulis draf panduan.
            </p>
            <div class="pt-1 flex flex-wrap gap-3">
                <a href="{{ route('guides.index') }}" class="px-5 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-xs sm:text-sm transition-colors">
                    Pilih Model Perangkat
                </a>
                <a href="{{ route('troubleshoot.index') }}" class="px-5 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-[3px] border border-[#34496e] bg-[#16243c] hover:bg-[#1f3252] text-white font-extrabold text-xs sm:text-sm transition-colors">
                    Cek Gejala Awal
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 bg-[#16243c] border-t lg:border-t-0 lg:border-l border-[#263854] p-7 sm:p-9 flex flex-col justify-center space-y-4">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#ffbf50]">
                Tahapan Moderasi Panduan
            </h3>
            <ol class="space-y-3 text-xs sm:text-[13px] text-[#d5dfed]">
                <li class="flex gap-3">
                    <span class="font-mono font-extrabold text-[#ffad20]">01</span>
                    <span>Pilih model perangkat yang sudah terdaftar pada katalog resmi Fixlo.</span>
                </li>
                <li class="flex gap-3">
                    <span class="font-mono font-extrabold text-[#ffad20]">02</span>
                    <span>Tambahkan urutan langkah perbaikan, peringatan risiko, dan daftar alat kerja.</span>
                </li>
                <li class="flex gap-3">
                    <span class="font-mono font-extrabold text-[#ffad20]">03</span>
                    <span>Status awal tercatat sebagai <strong>Pending</strong> dan tayang publik setelah disetujui Admin.</span>
                </li>
            </ol>
        </div>
    </section>

</div>
@endsection
