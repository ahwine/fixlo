@extends('layouts.public')

@section('title', config('app.name', 'Fixlo') . ' - Akun')

@section('content')
<div class="w-full max-w-[1160px] mx-auto px-4 sm:px-8 py-9 sm:py-12">
    <div class="min-h-[62vh] border border-[#dfe4ec] rounded-[3px] overflow-hidden grid grid-cols-1 lg:grid-cols-12 bg-white">

        <aside class="lg:col-span-5 bg-[#101a2c] text-white p-7 sm:p-11 flex flex-col justify-between">
            <div>
                <span class="uppercase font-extrabold tracking-[1.6px] text-[11px] text-[#ffbf50]">
                    Akun Kontributor Fixlo
                </span>
                <p class="mt-3.5 text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight text-white">
                    Perbaiki. Pelajari. Bagikan.
                </p>
                <p class="mt-3 text-sm text-[#c3cfdf] leading-relaxed">
                    Simpan panduan penting, rekam jejak pemeriksaan gejala, dan bantu pengguna lain lewat draf panduan perbaikan.
                </p>
            </div>

            <div class="mt-8 pt-5 border-t border-[#233451] text-xs text-[#bac7da] space-y-1">
                <p class="font-bold text-white">Akses pembaca tetap terbuka tanpa akun.</p>
                <p>Akun hanya diperlukan untuk menyimpan favorit dan mengirim kontribusi panduan.</p>
            </div>
        </aside>

        <div class="lg:col-span-7 p-7 sm:p-12 self-center w-full">
            {{ $slot }}
        </div>

    </div>
</div>
@endsection
