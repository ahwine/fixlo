@extends('layouts.public')

@section('title', $device->name . ' - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8" x-data="{ activeTab: 'problems' }">

    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-slate-600 font-medium flex flex-wrap items-center gap-2">
        <a href="{{ route('devices.index') }}" class="hover:text-blue-600">Perangkat</a>
        <span>/</span>
        @if($device->category)
            <a href="{{ route('devices.category', $device->category->slug) }}" class="hover:text-blue-600">{{ $device->category->name }}</a>
            <span>/</span>
        @endif
        <span class="text-slate-900 font-bold">{{ $device->name }}</span>
    </nav>

    <!-- Header Perangkat -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row gap-6 md:gap-8 items-start md:items-center justify-between">
        <div class="flex flex-col sm:flex-row gap-6 items-start sm:items-center">
            @php $imgUrl = \App\Support\MediaStorage::url($device->image); @endphp
            <div class="w-32 h-32 sm:w-40 sm:h-40 bg-slate-100 border border-slate-200 rounded-2xl overflow-hidden flex items-center justify-center flex-shrink-0">
                @if($imgUrl)
                    <img src="{{ $imgUrl }}" alt="{{ $device->name }}" width="160" height="160" class="w-full h-full object-cover">
                @else
                    <div class="text-center px-3">
                        <span class="block text-xs font-bold text-slate-700">{{ $device->category?->name ?? 'Perangkat' }}</span>
                        <span class="block text-[11px] text-slate-600 mt-1">{{ $device->model_number ?? 'Model' }}</span>
                    </div>
                @endif
            </div>

            <div class="space-y-3">
                <span class="text-xs sm:text-sm font-bold text-blue-700 uppercase tracking-wider block">
                    {{ $device->brand?->name ?? 'Merek' }}
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    {{ $device->name }}
                </h1>

                <div class="flex flex-wrap items-center gap-2">
                    @if($device->model_number)
                        <span class="bg-slate-100 text-slate-800 text-xs font-semibold px-3 py-1 rounded-md border border-slate-200">
                            Model {{ $device->model_number }}
                        </span>
                    @endif
                    @if($device->release_year)
                        <span class="bg-slate-100 text-slate-800 text-xs font-semibold px-3 py-1 rounded-md border border-slate-200">
                            Rilis {{ $device->release_year }}
                        </span>
                    @endif
                    @if($device->category)
                        <span class="bg-blue-50 text-blue-800 text-xs font-semibold px-3 py-1 rounded-md border border-blue-200">
                            {{ $device->category->name }}
                        </span>
                    @endif
                </div>

                @if($flows->isNotEmpty())
                    <div class="pt-1">
                        <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flows->first()->slug, 'device' => $device->id]) }}" class="inline-flex items-center bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-5 py-2.5 min-h-[44px] rounded-lg text-sm transition-colors">
                            Mulai Diagnosa Perangkat Ini
                        </a>
                    </div>
                @endif
            </div>
        </div>

        @if($overallScore !== null)
            <div class="bg-[#0c1527] text-white rounded-2xl p-5 min-w-[200px] text-left md:text-center">
                <span class="block text-xs font-semibold text-slate-300">Skor Kemudahan Perbaikan</span>
                <span class="block text-3xl font-extrabold text-amber-400 mt-1">{{ number_format($overallScore, 1) }}<span class="text-base text-slate-300 font-semibold"> / 10</span></span>
                <span class="block text-xs text-slate-300 mt-1">
                    @if($overallScore >= 7)
                        Relatif mudah diservis
                    @elseif($overallScore >= 4.5)
                        Tingkat kesulitan sedang
                    @else
                        Disarankan ditangani teknisi
                    @endif
                </span>
            </div>
        @endif
    </div>

    <!-- Tab Bar -->
    <div role="tablist" aria-label="Detail perangkat" class="border-b border-slate-200 flex flex-wrap gap-6 text-sm font-bold">
        <button
            type="button"
            role="tab"
            :aria-selected="(activeTab === 'problems').toString()"
            @click="activeTab = 'problems'"
            :class="activeTab === 'problems' ? 'border-b-2 border-blue-600 text-blue-700 pb-3' : 'text-slate-600 hover:text-slate-900 pb-3'"
            class="transition-colors min-h-[44px]"
        >
            Masalah Umum ({{ $problems->count() }})
        </button>
        <button
            type="button"
            role="tab"
            :aria-selected="(activeTab === 'guides').toString()"
            @click="activeTab = 'guides'"
            :class="activeTab === 'guides' ? 'border-b-2 border-blue-600 text-blue-700 pb-3' : 'text-slate-600 hover:text-slate-900 pb-3'"
            class="transition-colors min-h-[44px]"
        >
            Panduan Servis ({{ $guides->count() }})
        </button>
        <button
            type="button"
            role="tab"
            :aria-selected="(activeTab === 'repairability').toString()"
            @click="activeTab = 'repairability'"
            :class="activeTab === 'repairability' ? 'border-b-2 border-blue-600 text-blue-700 pb-3' : 'text-slate-600 hover:text-slate-900 pb-3'"
            class="transition-colors min-h-[44px]"
        >
            Kemudahan Servis & Info
        </button>
    </div>

    <!-- Konten Utama + Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <div class="lg:col-span-2">
            <!-- Tab 1: Masalah Umum -->
            <div x-show="activeTab === 'problems'" class="space-y-4">
                @forelse($problems as $prob)
                    @php $matchingFlow = $flows->get($prob->id); @endphp
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">{{ $prob->name }}</h2>
                            @if($prob->short_description)
                                <p class="text-xs sm:text-sm text-slate-600 mt-1">{{ $prob->short_description }}</p>
                            @endif
                        </div>
                        @if($matchingFlow)
                            <a href="{{ route('troubleshoot.flow', ['flow_slug' => $matchingFlow->slug, 'device' => $device->id]) }}" class="inline-flex items-center justify-center px-4 py-2 min-h-[44px] rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white text-xs font-bold transition-colors flex-shrink-0">
                                Mulai Diagnosa ({{ $matchingFlow->questions_count }} tanya)
                            </a>
                        @else
                            <a href="{{ route('troubleshoot.index') }}" class="text-xs font-bold text-blue-700 hover:underline flex-shrink-0">
                                Lihat daftar diagnosa
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center">
                        <p class="text-sm font-semibold text-slate-700">Belum ada daftar masalah khusus untuk perangkat ini.</p>
                        <a href="{{ route('troubleshoot.index') }}" class="inline-block mt-2 text-xs font-bold text-blue-700 hover:underline">Buka semua alur diagnosa</a>
                    </div>
                @endforelse
            </div>

            <!-- Tab 2: Panduan Servis -->
            <div x-show="activeTab === 'guides'" style="display: none;" class="space-y-4">
                @forelse($guides as $dg)
                    <a href="{{ route('repair-guides.show', $dg->slug) }}" class="block bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-5 transition-colors group">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2 text-xs mb-1.5">
                                    <span class="font-bold text-blue-700">{{ $dg->steps_count }} langkah</span>
                                    <span class="text-slate-600">{{ $dg->estimated_minutes ? $dg->estimated_minutes . ' menit' : '30 menit' }}</span>
                                </div>
                                <h2 class="text-base font-bold text-slate-900 group-hover:text-blue-600">{{ $dg->title }}</h2>
                                <p class="text-xs sm:text-sm text-slate-600 mt-1">{{ $dg->summary }}</p>
                            </div>
                            <span class="text-xs font-bold text-blue-700 flex-shrink-0">Baca Panduan</span>
                        </div>
                    </a>
                @empty
                    <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center">
                        <p class="text-sm font-semibold text-slate-700">Belum ada panduan servis khusus untuk {{ $device->name }}.</p>
                        <a href="{{ route('repair-guides.index') }}" class="inline-block mt-2 text-xs font-bold text-blue-700 hover:underline">Telusuri panduan perangkat lain</a>
                    </div>
                @endforelse
            </div>

            <!-- Tab 3: Skor Kemudahan Servis & Spesifikasi -->
            <div x-show="activeTab === 'repairability'" style="display: none;" class="space-y-6">
                @if($device->repairabilityScores->isNotEmpty())
                    <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4">
                        <h2 class="text-lg font-bold text-slate-900">Rincian Kemudahan Perbaikan per Komponen</h2>
                        <div class="space-y-4">
                            @foreach($device->repairabilityScores as $item)
                                @php $pct = min(100, max(0, ((float) $item->score) * 10)); @endphp
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-bold text-slate-900">{{ $item->component_name }}</span>
                                        <span class="font-bold text-blue-700">{{ number_format((float) $item->score, 1) }} / 10</span>
                                    </div>
                                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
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

                <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900">Deskripsi & Spesifikasi</h2>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        {{ $device->description ?? 'Deskripsi lengkap perangkat belum ditambahkan.' }}
                    </p>
                    @if(is_array($device->specifications) && !empty($device->specifications))
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100 text-sm">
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
        </div>

        <!-- Sidebar -->
        <aside class="space-y-6">
            @if($guides->isNotEmpty())
                <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-3">
                    <h3 class="text-sm font-bold text-slate-900">Panduan Populer Perangkat Ini</h3>
                    <div class="divide-y divide-slate-100">
                        @foreach($guides->take(3) as $g)
                            <a href="{{ route('repair-guides.show', $g->slug) }}" class="block py-3 first:pt-1 last:pb-0 group">
                                <p class="text-sm font-bold text-slate-900 group-hover:text-blue-600">{{ $g->title }}</p>
                                <p class="text-xs text-slate-600 mt-1">{{ $g->estimated_minutes ?? 30 }} menit</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="bg-[#0c1527] text-white rounded-2xl p-6 space-y-3">
                <h3 class="text-sm font-bold text-white">Tidak ingin membongkar sendiri?</h3>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Temukan service center resmi atau authorized {{ $device->brand?->name ?? '' }} untuk penanganan oleh teknisi bersertifikat.
                </p>
                <a href="{{ route('service-centers.index', ['brand' => $device->brand_id]) }}" class="inline-flex items-center px-4 py-2.5 min-h-[44px] rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold transition-colors">
                    Cari Service Center {{ $device->brand?->name ?? '' }}
                </a>
            </div>
        </aside>
    </div>

</div>
@endsection
