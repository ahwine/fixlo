@extends('layouts.public')

@section('title', 'Pengaturan Profil - Fixlo')

@section('content')
@php
    $isAdminUser = $user->role === 'admin';
@endphp

<!-- Sub-Header Pengaturan Profil Tegas 0px -->
<div class="bg-[#f2f4f8] border-b border-[#d8dee8]">
    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-10 py-6 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-[1.4px] text-[#526075]">
                Ruang Akun Fixlo
            </p>
            <h1 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight mt-0.5">
                Pengaturan Profil
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a
                href="{{ route('dashboard') }}"
                class="min-h-[40px] px-4 py-2 inline-flex items-center bg-white hover:bg-[#eef1f6] text-[#101a2c] border border-[#cfd6e0] hover:border-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors"
            >
                Ringkasan Akun
            </a>
            <a
                href="{{ route('profile.edit') }}"
                class="min-h-[40px] px-4 py-2 inline-flex items-center bg-[#11161d] text-white border border-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none"
            >
                Pengaturan Profil
            </a>
            @if($isAdminUser)
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="min-h-[40px] px-4 py-2 inline-flex items-center bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] border border-[#e0930c] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors"
                >
                    Buka Panel Admin
                </a>
            @endif
        </div>
    </div>
</div>

<div class="bg-[#f2f4f8]">
    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-10 py-8 sm:py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Kolom Kiri: Ringkasan Akun Aktif -->
            <aside class="lg:col-span-4 space-y-5">
                <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm p-6">
                    <div class="flex items-start gap-4">
                        <div
                            class="w-14 h-14 bg-[#11161d] text-[#ffad20] border-l-4 border-[#ffad20] font-extrabold text-xl grid place-items-center uppercase flex-shrink-0 rounded-none"
                            aria-hidden="true"
                        >
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="inline-block px-2 py-0.5 text-[10.5px] font-extrabold uppercase tracking-[1px] rounded-none {{ $isAdminUser ? 'bg-[#11161d] text-[#ffad20]' : 'bg-[#eef1f6] text-[#3e4a5c]' }}">
                                {{ $isAdminUser ? 'Administrator' : 'Kontributor' }}
                            </span>
                            <h2 class="text-lg font-extrabold text-[#101a2c] truncate mt-1.5">
                                {{ $user->name }}
                            </h2>
                            <p class="text-xs font-mono text-[#526075] truncate mt-0.5">
                                {{ $user->email }}
                            </p>
                        </div>
                    </div>

                    <p class="mt-5 pt-4 border-t border-[#e5e9f0] text-xs text-[#526075] leading-relaxed">
                        Perbarui identitas tampilan, alamat email aktif, serta kata sandi keamanan untuk akses akun Fixlo kamu.
                    </p>
                </div>
            </aside>

            <!-- Kolom Kanan: Formulir Pengaturan -->
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="bg-white border border-rose-200 border-l-4 border-l-rose-700 rounded-none shadow-sm p-6 sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
