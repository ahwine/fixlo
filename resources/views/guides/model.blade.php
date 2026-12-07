@extends('layouts.public')

@section('title', 'Panduan Servis ' . $device->name . ' - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8" x-data="{ activeTab: 'guides' }">

    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-slate-600 font-medium flex flex-wrap items-center gap-2">
        <a href="{{ route('guides.index') }}" class="hover:text-blue-600">Guide</a>
        <span>/</span>
        <a href="{{ route('guides.category', $category->slug) }}" class="hover:text-blue-600">{{ $category->name }}</a>
        <span>/</span>
        <a href="{{ route('guides.brand', [$category->slug, $brand->slug]) }}" class="hover:text-blue-600">{{ $brand->name }}</a>
        <span>/</span>
        <span class="text-slate-900 font-bold">{{ $device->name }}</span>
    </nav>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row gap-6 md:gap-8 items-start md:items-center justify-between">
        <div class="flex flex-col sm:flex-row gap-6 items-start sm:items-center">
            @php $imgUrl = \App\Support\MediaStorage::url($device->image); @endphp
            <div class="w-28 h-28 sm:w-36 sm:h-36 bg-slate-100 border border-slate-200 rounded-2xl overflow-hidden flex items-center justify-center flex-shrink-0">
                @if($imgUrl)
                    <img src="{{ $imgUrl }}" alt="{{ $device->name }}" width="144" height="144" class="w-full h-full object-cover">
                @else
                    <x-gadget-icon :slug="$category->slug" class="w-12 h-12 text-slate-500" />
                @endif
            </div>

            <div class="space-y-2.5">
                <span class="text-xs font-bold text-blue-700 uppercase tracking-wider block">{{ $brand->name }} / {{ $category->name }}</span>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $device->name }}</h1>
                <div class="flex flex-wrap items-center gap-2">
                    @if($device->model_number)
                        <span class="bg-slate-100 text-slate-800 text-xs font-semibold px-3 py-1 rounded-md border border-slate-200">Model {{ $device->model_number }}</span>
                    @endif
                    @if($device->release_year)
                        <span class="bg-slate-100 text-slate-800 text-xs font-semibold px-3 py-1 rounded-md border border-slate-200">Rilis {{ $device->release_year }}</span>
                    @endif
                </div>
                <div class="flex flex-wrap gap-2.5 pt-2">
                    <a href="{{ route('community.guides.create', ['device' => $device->id]) }}" class="inline-flex items-center px-4 py-2.5 min-h-[44px] rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs sm:text-sm transition-colors">
                        + Tulis Panduan untuk Model Ini
                    </a>
                    @if($flows->isNotEmpty())
                        <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flows->first()->slug, 'device' => $device->id, 'restart' => 1]) }}" class="inline-flex items-center px-4 py-2.5 min-h-[44px] rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 font-bold text-xs sm:text-sm transition-colors">
                            Cek Gejala Cepat
                        </a>
                    @endif
                </div>
            </div>
        </div>

        @if($overallScore !== null)
            <div class="bg-[#0c1527] text-white rounded-2xl p-5 min-w-[200px] text-left md:text-center">
                <span class="block text-xs font-semibold text-slate-300">Skor Kemudahan Perbaikan</span>
                <span class="block text-3xl font-extrabold text-amber-400 mt-1">{{ number_format($overallScore, 1) }}<span class="text-base text-slate-300 font-semibold"> / 10</span></span>
                <span class="block text-xs text-slate-300 mt-1">
                    {{ $overallScore >= 7 ? 'Relatif mudah diservis' : ($overallScore >= 4.5 ? 'Kesulitan sedang' : 'Disarankan ke teknisi') }}
                </span>
            </div>
        @endif
    </div>

    <div role="tablist" aria-label="Bagian model perangkat" class="border-b border-slate-200 flex flex-wrap gap-6 text-sm font-bold">
        <button type="button" role="tab" :aria-selected="(activeTab === 'guides').toString()" @click="activeTab = 'guides'" :class="activeTab === 'guides' ? 'border-b-2 border-blue-600 text-blue-700 pb-3' : 'text-slate-600 hover:text-slate-900 pb-3'" class="min-h-[44px]">
            Panduan Servis ({{ $guides->count() }})
        </button>
        <button type="button" role="tab" :aria-selected="(activeTab === 'problems').toString()" @click="activeTab = 'problems'" :class="activeTab === 'problems' ? 'border-b-2 border-blue-600 text-blue-700 pb-3' : 'text-slate-600 hover:text-slate-900 pb-3'" class="min-h-[44px]">
            Gejala & Masalah ({{ $problems->count() }})
        </button>
        <button type="button" role="tab" :aria-selected="(activeTab === 'specs').toString()" @click="activeTab = 'specs'" :class="activeTab === 'specs' ? 'border-b-2 border-blue-600 text-blue-700 pb-3' : 'text-slate-600 hover:text-slate-900 pb-3'" class="min-h-[44px]">
            Skor & Spesifikasi
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <div class="lg:col-span-2">
            <!-- Tab 1: Panduan Servis -->
            <div x-show="activeTab === 'guides'" class="space-y-4">
                @forelse($guides as $guide)
                    <a href="{{ route('repair-guides.show', $guide->slug) }}" class="block bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-6 transition-colors group">
                        <div class="flex flex-wrap items-center gap-2 text-xs mb-2">
                            @if($guide->difficulty === 'easy')
                                <span class="bg-emerald-100 text-emerald-900 font-bold px-2.5 py-0.5 rounded">Mudah</span>
                            @elseif($guide->difficulty === 'moderate')
                                <span class="bg-amber-100 text-amber-900 font-bold px-2.5 py-0.5 rounded">Sedang</span>
                            @else
                                <span class="bg-rose-100 text-rose-900 font-bold px-2.5 py-0.5 rounded">Sulit</span>
                            @endif
                            <span class="text-slate-600 font-semibold">{{ $guide->steps_count }} langkah / {{ $guide->estimated_minutes ?? 30 }} menit</span>
                            @if($guide->is_community)
                                <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-800 font-bold border border-indigo-200">Kontribusi Komunitas</span>
                            @endif
                        </div>
                        <h2 class="text-lg font-bold text-slate-900 group-hover:text-blue-600">{{ $guide->title }}</h2>
                        <p class="text-sm text-slate-600 mt-1">{{ $guide->summary }}</p>
                        @if($guide->author)
                            <p class="text-xs text-slate-600 mt-3">Ditulis oleh <span class="font-semibold text-slate-800">{{ $guide->author->name }}</span></p>
                        @endif
                    </a>
                @empty
                    <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center space-y-3">
                        <p class="text-sm font-semibold text-slate-800">Belum ada panduan servis terbit untuk {{ $device->name }}.</p>
                        <p class="text-xs text-slate-600">Pernah membongkar atau memperbaiki perangkat ini? Jadilah kontributor pertama.</p>
                        <a href="{{ route('community.guides.create', ['device' => $device->id]) }}" class="inline-flex items-center px-5 py-2.5 min-h-[44px] rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">
                            Tulis Panduan Pertama
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Tab 2: Masalah & Cek Gejala -->
            <div x-show="activeTab === 'problems'" style="display: none;" class="space-y-4">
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
                            <a href="{{ route('troubleshoot.flow', ['flow_slug' => $matchingFlow->slug, 'device' => $device->id, 'restart' => 1]) }}" class="inline-flex items-center justify-center px-4 py-2 min-h-[44px] rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white text-xs font-bold transition-colors flex-shrink-0">
                                Cek Gejala ({{ $matchingFlow->questions_count }} tanya)
                            </a>
                        @else
                            <a href="{{ route('troubleshoot.index') }}" class="text-xs font-bold text-blue-700 hover:underline flex-shrink-0">Lihat cek gejala</a>
                        @endif
                    </div>
                @empty
                    <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center text-sm text-slate-600">
                        Belum ada daftar gejala khusus untuk model ini.
                    </div>
                @endforelse
            </div>

            <!-- Tab 3: Skor & Spesifikasi -->
            <div x-show="activeTab === 'specs'" style="display: none;" class="space-y-6">
                @if($device->repairabilityScores->isNotEmpty())
                    <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4">
                        <h2 class="text-lg font-bold text-slate-900">Skor Kemudahan Perbaikan per Komponen</h2>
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
                @endif

                <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900">Deskripsi & Spesifikasi</h2>
                    <p class="text-sm text-slate-700 leading-relaxed">{{ $device->description ?? 'Deskripsi perangkat belum tersedia.' }}</p>
                    @if(is_array($device->specifications) && !empty($device->specifications))
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 border-t border-slate-100 text-sm">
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

        <aside class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-3">
                <h2 class="text-sm font-bold text-slate-900">Service Center Resmi {{ $brand->name }}</h2>
                @if($serviceCenters->isNotEmpty())
                    <div class="divide-y divide-slate-100">
                        @foreach($serviceCenters as $center)
                            <div class="py-2.5 first:pt-0 last:pb-0 text-xs">
                                <p class="font-bold text-slate-900">{{ $center->name }}</p>
                                <p class="text-slate-600 mt-0.5">{{ $center->city }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-600">Temukan lokasi resmi dan authorized {{ $brand->name }} di direktori peta.</p>
                @endif
                <a href="{{ route('service-centers.index', ['brand' => $brand->id]) }}" class="inline-block text-xs font-bold text-blue-700 hover:underline pt-1">
                    Buka peta service center {{ $brand->name }}
                </a>
            </div>

            <div class="bg-[#0c1527] text-white rounded-2xl p-6 space-y-3">
                <h2 class="text-sm font-bold text-white">Punya catatan servis untuk {{ $device->name }}?</h2>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Bagikan panduan langkah demi langkahmu. Setiap panduan komunitas akan ditinjau Admin sebelum terbit agar tetap aman diikuti.
                </p>
                <a href="{{ route('community.guides.create', ['device' => $device->id]) }}" class="inline-flex items-center px-4 py-2.5 min-h-[44px] rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs transition-colors">
                    Tulis Panduan Komunitas
                </a>
            </div>
        </aside>
    </div>

</div>
@endsection
