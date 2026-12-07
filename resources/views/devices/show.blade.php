@extends('layouts.public')

@section('title', $device->name . ' - Fixlo')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-10">

    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-slate-600 font-medium flex flex-wrap items-center gap-2">
        <a href="{{ route('guides.index') }}" class="hover:text-blue-700">Guide</a>
        <span aria-hidden="true">/</span>
        @if($device->category)
            <a href="{{ route('guides.category', $device->category->slug) }}" class="hover:text-blue-700">{{ $device->category->name }}</a>
            <span aria-hidden="true">/</span>
        @endif
        @if($device->category && $device->brand)
            <a href="{{ route('guides.brand', [$device->category->slug, $device->brand->slug]) }}" class="hover:text-blue-700">{{ $device->brand->name }}</a>
            <span aria-hidden="true">/</span>
        @endif
        <span class="text-slate-900 font-bold">{{ $device->name }}</span>
    </nav>

    <!-- Identitas Model -->
    <header class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div class="flex items-start sm:items-center gap-4 sm:gap-5">
            @php $imgUrl = \App\Support\MediaStorage::url($device->image); @endphp
            <div class="w-20 h-20 sm:w-24 sm:h-24 bg-slate-100 border border-slate-200 rounded-xl overflow-hidden flex items-center justify-center flex-shrink-0">
                @if($imgUrl)
                    <img src="{{ $imgUrl }}" alt="{{ $device->name }}" width="96" height="96" fetchpriority="high" class="w-full h-full object-cover">
                @elseif($device->category)
                    <x-gadget-icon :slug="$device->category->slug" class="w-9 h-9 text-slate-600" />
                @else
                    <span class="text-xs font-bold text-slate-700 px-2 text-center">{{ $device->model_number ?? 'Model' }}</span>
                @endif
            </div>

            <div class="space-y-1.5">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $device->name }}</h1>
                <p class="text-xs sm:text-sm text-slate-600 font-medium">
                    {{ $device->brand?->name ?? 'Merek' }}
                    @if($device->category)
                        / {{ $device->category->name }}
                    @endif
                    @if($device->model_number)
                        / Model {{ $device->model_number }}
                    @endif
                    @if($device->release_year)
                        / Rilis {{ $device->release_year }}
                    @endif
                </p>
                <p class="text-sm text-slate-700 pt-0.5">
                    Pilih panduan servis di bawah ini untuk mulai memperbaiki perangkatmu.
                </p>
            </div>
        </div>

        @if($overallScore !== null)
            <div class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 sm:text-right flex-shrink-0">
                <span class="block text-xs font-semibold text-slate-600">Skor Kemudahan Perbaikan</span>
                <span class="block text-xl font-extrabold text-slate-900 mt-0.5">
                    {{ number_format($overallScore, 1) }}<span class="text-sm font-semibold text-slate-600"> / 10</span>
                </span>
                <span class="block text-xs font-medium text-slate-700 mt-0.5">
                    {{ $overallScore >= 7 ? 'Relatif mudah diservis' : ($overallScore >= 4.5 ? 'Kesulitan sedang' : 'Disarankan ke teknisi') }}
                </span>
            </div>
        @endif
    </header>

    <!-- Fokus Utama: Daftar Panduan Servis -->
    <section aria-labelledby="heading-panduan" class="space-y-4">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 id="heading-panduan" class="text-xl sm:text-2xl font-extrabold text-slate-900">Panduan Servis</h2>
            <span class="text-xs sm:text-sm font-semibold text-slate-600">{{ $guides->count() }} panduan tersedia</span>
        </div>

        @if($guides->isNotEmpty())
            <div class="space-y-3">
                @foreach($guides as $guide)
                    <a href="{{ route('repair-guides.show', $guide->slug) }}" class="bg-white border border-slate-200 hover:border-blue-600 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-colors group">
                        <div class="space-y-1.5">
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-blue-700">
                                {{ $guide->title }}
                            </h3>
                            @if($guide->summary)
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $guide->summary }}</p>
                            @endif
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 pt-1 text-xs text-slate-600">
                                @if($guide->difficulty === 'easy')
                                    <span class="bg-emerald-100 text-emerald-900 font-bold px-2.5 py-0.5 rounded">Mudah</span>
                                @elseif($guide->difficulty === 'moderate')
                                    <span class="bg-amber-100 text-amber-950 font-bold px-2.5 py-0.5 rounded">Sedang</span>
                                @else
                                    <span class="bg-rose-100 text-rose-900 font-bold px-2.5 py-0.5 rounded">Sulit</span>
                                @endif
                                <span class="font-semibold text-slate-700">{{ $guide->steps_count }} langkah</span>
                                <span>Estimasi {{ $guide->estimated_minutes ?? 30 }} menit</span>
                                @if($guide->is_community)
                                    <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-900 font-bold border border-indigo-200">Kontribusi Komunitas</span>
                                @endif
                                @if($guide->author)
                                    <span>Oleh {{ $guide->author->name }}</span>
                                @endif
                            </div>
                        </div>

                        <span class="text-xs sm:text-sm font-bold text-blue-700 group-hover:underline flex-shrink-0">
                            Buka panduan
                        </span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center space-y-3">
                <p class="text-sm sm:text-base font-bold text-slate-900">Belum ada panduan servis untuk {{ $device->name }}.</p>
                <p class="text-sm text-slate-600 max-w-md mx-auto">
                    Pernah memperbaiki perangkat ini? Kamu bisa menuliskan panduan langkah demi langkah agar bermanfaat bagi pengguna lain.
                </p>
                <div class="pt-1">
                    <a href="{{ route('community.guides.create', ['device' => $device->id]) }}" class="inline-flex items-center px-5 py-2.5 min-h-[44px] rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition-colors">
                        Tulis Panduan Pertama
                    </a>
                </div>
            </div>
        @endif
    </section>

    <!-- Bantuan Sekunder: Cek Gejala -->
    @if($problems->isNotEmpty())
        <section aria-labelledby="heading-gejala" class="space-y-3">
            <div>
                <h2 id="heading-gejala" class="text-lg sm:text-xl font-bold text-slate-900">Belum yakin komponen mana yang bermasalah?</h2>
                <p class="text-sm text-slate-600 mt-0.5">Pilih gejala yang paling mirip untuk melakukan cek gejala singkat.</p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl divide-y divide-slate-200 overflow-hidden">
                @foreach($problems as $prob)
                    @php
                        $matchingFlow = $flows->get($prob->id);
                        $href = $matchingFlow
                            ? route('troubleshoot.flow', ['flow_slug' => $matchingFlow->slug, 'device' => $device->id, 'restart' => 1])
                            : route('troubleshoot.index');
                    @endphp
                    <a href="{{ $href }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-5 py-4 min-h-[44px] hover:bg-slate-50 transition-colors group">
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-slate-900 group-hover:text-blue-700">{{ $prob->name }}</h3>
                            @if($prob->short_description)
                                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">{{ $prob->short_description }}</p>
                            @endif
                        </div>
                        <span class="text-xs font-bold text-blue-700 group-hover:underline flex-shrink-0">
                            {{ $matchingFlow ? 'Cek gejala (' . $matchingFlow->questions_count . ' tanya)' : 'Lihat cek gejala' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Informasi Tambahan: Disembunyikan rapi sampai dibuka pengguna -->
    <section aria-label="Rincian skor perbaikan dan spesifikasi">
        <details class="bg-white border border-slate-200 rounded-2xl group">
            <summary class="list-none [&::-webkit-details-marker]:hidden flex items-center justify-between gap-4 px-5 sm:px-6 py-4 min-h-[44px] text-sm sm:text-base font-bold text-slate-900 hover:bg-slate-50 rounded-2xl transition-colors">
                <span>Rincian skor kemudahan perbaikan & spesifikasi {{ $device->name }}</span>
                <svg class="w-5 h-5 text-slate-600 transition-transform group-open:rotate-180 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </summary>

            <div class="px-5 sm:px-6 pb-6 pt-4 border-t border-slate-100 space-y-6">
                @if($device->repairabilityScores->isNotEmpty())
                    <div class="space-y-4">
                        <h3 class="text-sm font-bold text-slate-900">Skor Kemudahan Perbaikan per Komponen</h3>
                        <div class="space-y-3">
                            @foreach($device->repairabilityScores as $item)
                                @php $pct = min(100, max(0, ((float) $item->score) * 10)); @endphp
                                <div class="space-y-1">
                                    <div class="flex items-center justify-between text-xs sm:text-sm">
                                        <span class="font-bold text-slate-900">{{ $item->component_name }}</span>
                                        <span class="font-bold text-blue-700">{{ number_format((float) $item->score, 1) }} / 10</span>
                                    </div>
                                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-blue-600 rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                    @if($item->reason)
                                        <p class="text-xs text-slate-600">{{ $item->reason }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="space-y-3">
                    <h3 class="text-sm font-bold text-slate-900">Deskripsi & Spesifikasi</h3>
                    <p class="text-sm text-slate-700 leading-relaxed">{{ $device->description ?? 'Deskripsi perangkat belum tersedia.' }}</p>
                    @if(is_array($device->specifications) && !empty($device->specifications))
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-sm">
                            @foreach($device->specifications as $key => $val)
                                <div class="bg-slate-50 rounded-xl p-3 border border-slate-200/70">
                                    <dt class="text-xs font-semibold text-slate-600">{{ $key }}</dt>
                                    <dd class="font-bold text-slate-900 mt-0.5">{{ $val }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>
            </div>
        </details>
    </section>

    <!-- Opsi Tambahan Tenang di Bagian Bawah -->
    <section aria-label="Opsi lanjutan" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-2">
                <h2 class="text-base font-bold text-slate-900">Tidak ingin membongkar sendiri?</h2>
                @if($serviceCenters->isNotEmpty())
                    <ul class="space-y-1 text-xs sm:text-sm text-slate-600">
                        @foreach($serviceCenters as $center)
                            <li>
                                <span class="font-semibold text-slate-800">{{ $center->name }}</span> ({{ $center->city }})
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Temukan lokasi service center resmi atau authorized {{ $device->brand?->name ?? '' }} terdekat di direktori peta Fixlo.
                    </p>
                @endif
            </div>
            <div>
                <a href="{{ route('service-centers.index', ['brand' => $device->brand_id]) }}" class="inline-flex items-center min-h-[44px] text-sm font-bold text-blue-700 hover:underline">
                    Lihat peta service center {{ $device->brand?->name ?? '' }}
                </a>
            </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-1.5">
                <h2 class="text-base font-bold text-slate-900">Punya panduan servis untuk {{ $device->name }}?</h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Bagikan catatan perbaikanmu untuk membantu komunitas. Setiap panduan komunitas akan ditinjau Admin sebelum terbit.
                </p>
            </div>
            <div>
                <a href="{{ route('community.guides.create', ['device' => $device->id]) }}" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-900 font-bold text-xs sm:text-sm transition-colors">
                    Tulis Panduan untuk Model Ini
                </a>
            </div>
        </div>
    </section>

</div>
@endsection
