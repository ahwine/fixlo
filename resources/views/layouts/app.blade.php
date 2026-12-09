@extends('layouts.public')

@section('title', $title ?? 'Akun - Fixlo')

@section('content')
    @isset($header)
        <div class="bg-[#f2f4f8] border-b border-[#d8dee8]">
            <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-10 py-6">
                {{ $header }}
            </div>
        </div>
    @endisset

    <div class="bg-[#f2f4f8] flex-grow">
        {{ $slot }}
    </div>
@endsection
