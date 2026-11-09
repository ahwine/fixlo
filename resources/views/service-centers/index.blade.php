@extends('layouts.public')

@section('title', 'Cari Service Center Resmi - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">

    <!-- Header Judul -->
    <div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Cari Service Center Resmi
        </h1>
        <p class="mt-2 text-slate-600 text-sm sm:text-base">
            Pilih merek dan kotamu untuk menemukan pusat servis terdekat.
        </p>
    </div>

    <!-- Filter Bar (Sesuai Foto 5) -->
    <form action="/service-centers" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-4 items-center">
        <!-- Input Kota / Alamat -->
        <div class="sm:col-span-4">
            <input 
                type="text" 
                name="q" 
                value="{{ request('q') }}"
                placeholder="Kota atau alamat" 
                class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-slate-400 bg-white"
            >
        </div>

        <!-- Dropdown Merek -->
        <div class="sm:col-span-3">
            <select name="brand" class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-slate-700 bg-white">
                <option value="">Semua merek</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Dropdown Jenis -->
        <div class="sm:col-span-3">
            <select name="type" class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-slate-700 bg-white">
                <option value="">Semua jenis</option>
                <option value="official" {{ request('type') == 'official' ? 'selected' : '' }}>Resmi (Official)</option>
                <option value="authorized" {{ request('type') == 'authorized' ? 'selected' : '' }}>Authorized</option>
            </select>
        </div>

        <!-- Tombol Cari -->
        <div class="sm:col-span-2">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-lg text-sm transition-colors shadow-sm">
                Cari
            </button>
        </div>
    </form>

    <!-- Konten 2 Kolom (List Service Centers & Peta Lokasi) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start pt-2">

        <!-- Kolom Kiri: Daftar Kartu Service Center (5 Kolom) -->
        <div class="lg:col-span-5 space-y-4">
            @if($centers->count() > 0)
                @foreach($centers as $center)
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm hover:border-slate-300 transition-all space-y-2">
                        <div>
                            @if($center->type == 'official')
                                <span class="inline-block bg-blue-100 text-blue-700 text-[11px] font-bold px-2.5 py-0.5 rounded">
                                    Resmi
                                </span>
                            @else
                                <span class="inline-block bg-slate-100 text-slate-700 text-[11px] font-bold px-2.5 py-0.5 rounded">
                                    Authorized
                                </span>
                            @endif
                            <h3 class="text-base font-bold text-slate-900 mt-2">
                                {{ $center->name }}
                            </h3>
                        </div>

                        <p class="text-xs text-slate-500 leading-relaxed">
                            {{ $center->address }}, {{ $center->city }}
                        </p>

                        <p class="text-xs text-slate-400">
                            {{ $center->opening_hours ? json_encode($center->opening_hours) : 'Senin - Sabtu: 09:00 - 17:00' }}
                        </p>

                        <div class="flex items-center gap-4 pt-2 text-xs font-bold text-blue-600">
                            @if($center->phone)
                                <a href="tel:{{ $center->phone }}" class="hover:underline">Telepon</a>
                            @else
                                <a href="#" class="hover:underline">Telepon</a>
                            @endif
                            <a href="https://maps.google.com/?q={{ urlencode($center->name . ' ' . $center->address) }}" target="_blank" class="hover:underline">Petunjuk arah</a>
                        </div>
                    </div>
                @endforeach

                <div class="pt-4">
                    {{ $centers->links() }}
                </div>
            @else
                <!-- Mock Cards sesuai Foto 5 jika DB masih kosong -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-2">
                    <div>
                        <span class="inline-block bg-blue-100 text-blue-700 text-[11px] font-bold px-2.5 py-0.5 rounded">
                            Resmi
                        </span>
                        <h3 class="text-base font-bold text-slate-900 mt-2">
                            [Nama service center]
                        </h3>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">[Alamat lengkap]</p>
                    <p class="text-xs text-slate-400">[Jam buka]</p>
                    <div class="flex items-center gap-4 pt-2 text-xs font-bold text-blue-600">
                        <a href="#" class="hover:underline">Telepon</a>
                        <a href="#" class="hover:underline">Petunjuk arah</a>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-2">
                    <div>
                        <span class="inline-block bg-blue-100 text-blue-700 text-[11px] font-bold px-2.5 py-0.5 rounded">
                            Resmi
                        </span>
                        <h3 class="text-base font-bold text-slate-900 mt-2">
                            [Nama service center]
                        </h3>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">[Alamat lengkap]</p>
                    <p class="text-xs text-slate-400">[Jam buka]</p>
                    <div class="flex items-center gap-4 pt-2 text-xs font-bold text-blue-600">
                        <a href="#" class="hover:underline">Telepon</a>
                        <a href="#" class="hover:underline">Petunjuk arah</a>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-2">
                    <div>
                        <span class="inline-block bg-slate-100 text-slate-700 text-[11px] font-bold px-2.5 py-0.5 rounded">
                            Authorized
                        </span>
                        <h3 class="text-base font-bold text-slate-900 mt-2">
                            [Nama service center]
                        </h3>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">[Alamat lengkap]</p>
                    <div class="flex items-center gap-4 pt-2 text-xs font-bold text-blue-600">
                        <a href="#" class="hover:underline">Telepon</a>
                        <a href="#" class="hover:underline">Petunjuk arah</a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Kolom Kanan: Peta Lokasi (7 Kolom Lebar) Sesuai Foto 5 -->
        <div class="lg:col-span-7 sticky top-24">
            <div class="bg-slate-200/80 border border-slate-300 rounded-2xl h-[480px] sm:h-[580px] flex flex-col items-center justify-center text-slate-500 font-bold text-sm shadow-sm relative overflow-hidden">
                <svg class="w-12 h-12 text-slate-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>[Peta lokasi]</span>
                <span class="text-xs font-normal text-slate-400 mt-1">Peta interaktif titik koordinat service center</span>
            </div>
        </div>

    </div>

</div>
@endsection
