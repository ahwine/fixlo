@php
    $imgUrl = \App\Support\MediaStorage::url($device->image);
@endphp

<div class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

        <nav aria-label="Breadcrumb" class="mb-6 text-xs sm:text-sm text-slate-600 font-medium flex flex-wrap items-center gap-2">
            <a href="{{ route('guides.index') }}" class="hover:text-blue-700 py-1">Guide</a>
            @if($category)
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.category', $category->slug) }}" class="hover:text-blue-700 py-1">{{ $category->name }}</a>
            @endif
            @if($category && $brand)
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.brand', [$category->slug, $brand->slug]) }}" class="hover:text-blue-700 py-1">{{ $brand->name }}</a>
            @endif
            <span aria-hidden="true">/</span>
            <span class="text-slate-900 font-bold py-1">{{ $device->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

            <!-- Kolom Utama Manual Perangkat (Sejajar kiri dengan logo Fixlo) -->
            <div class="lg:col-span-8">

                <header class="space-y-2.5">
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0c1527] tracking-tight leading-tight">
                        {{ $device->name }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs sm:text-sm text-slate-600">
                        @if($brand)
                            <span class="font-bold text-slate-800">{{ $brand->name }}</span>
                        @endif
                        @if($category)
                            <span aria-hidden="true">/</span>
                            <span>{{ $category->name }}</span>
                        @endif
                        @if($device->model_number)
                            <span aria-hidden="true">/</span>
                            <span>Model {{ $device->model_number }}</span>
                        @endif
                        @if($device->release_year)
                            <span aria-hidden="true">/</span>
                            <span>Rilis {{ $device->release_year }}</span>
                        @endif
                        @if($overallScore !== null)
                            <span aria-hidden="true">/</span>
                            <span>
                                Skor Kemudahan Perbaikan:
                                <strong class="text-slate-900">{{ number_format($overallScore, 1) }}/10</strong>
                                ({{ $overallScore >= 7 ? 'Relatif mudah diservis' : ($overallScore >= 4.5 ? 'Kesulitan sedang' : 'Disarankan ke teknisi') }})
                            </span>
                        @endif
                    </div>
                </header>

                <!-- Ringkasan & Indeks Modul Perbaikan (Gaya Manual Editorial) -->
                <section aria-labelledby="heading-prosedur" class="mt-7 space-y-4">
                    <h2 id="heading-prosedur" class="text-xl sm:text-2xl font-bold text-slate-900">
                        Prosedur & Panduan Perbaikan
                    </h2>

                    <div class="flex flex-col sm:flex-row gap-6 items-start">
                        @if($imgUrl)
                            <img
                                src="{{ $imgUrl }}"
                                alt="{{ $device->name }}"
                                width="176"
                                height="132"
                                fetchpriority="high"
                                class="w-44 h-32 object-contain bg-slate-50 border border-slate-200 rounded-lg p-2 flex-shrink-0"
                            >
                        @endif
                        <div class="space-y-3 text-sm sm:text-base text-slate-700 leading-relaxed">
                            <p>
                                {{ $device->description ?? ($device->name . ' terdiri dari sejumlah modul perangkat keras yang dapat diperiksa dan diganti secara terpisah menggunakan perkakas servis presisi.') }}
                            </p>
                            @if($guides->isNotEmpty())
                                <p class="text-slate-800 font-medium">
                                    Prosedur perbaikan yang tersedia untuk {{ $device->name }} mencakup modul berikut:
                                </p>
                            @endif
                        </div>
                    </div>

                    @if($guides->isNotEmpty())
                        <ul class="list-disc pl-5 space-y-2 text-sm sm:text-base text-slate-800 pt-1">
                            @foreach($guides as $guide)
                                <li>
                                    <a href="{{ route('repair-guides.show', $guide->slug) }}" class="font-semibold text-slate-900 hover:text-blue-700 hover:underline">
                                        {{ $guide->title }}
                                    </a>
                                    <span class="text-xs sm:text-sm text-slate-600">
                                        ({{ $guide->steps_count }} langkah, estimasi {{ $guide->estimated_minutes ?? 30 }} menit)
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        <hr class="border-slate-300 my-8">

                        <!-- Rincian Tiap Panduan (Terbuka tanpa kartu menumpuk) -->
                        <div class="divide-y divide-slate-200">
                            @foreach($guides as $guide)
                                <article class="py-6 first:pt-0 last:pb-0 space-y-2">
                                    <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-slate-600">
                                        @if($guide->difficulty === 'easy')
                                            <span class="bg-emerald-100 text-emerald-900 font-bold px-2 py-0.5 rounded">Kesulitan: Mudah</span>
                                        @elseif($guide->difficulty === 'moderate')
                                            <span class="bg-amber-100 text-amber-950 font-bold px-2 py-0.5 rounded">Kesulitan: Sedang</span>
                                        @else
                                            <span class="bg-rose-100 text-rose-900 font-bold px-2 py-0.5 rounded">Kesulitan: Sulit</span>
                                        @endif
                                        <span class="font-semibold text-slate-700">{{ $guide->steps_count }} langkah</span>
                                        <span aria-hidden="true">/</span>
                                        <span>Estimasi {{ $guide->estimated_minutes ?? 30 }} menit</span>
                                        @if($guide->is_community)
                                            <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-900 font-bold border border-indigo-200">Kontribusi Komunitas</span>
                                        @endif
                                        @if($guide->author)
                                            <span aria-hidden="true">/</span>
                                            <span>Ditulis oleh {{ $guide->author->name }}</span>
                                        @endif
                                    </div>

                                    <h3 class="text-base sm:text-lg font-bold text-slate-900">
                                        <a href="{{ route('repair-guides.show', $guide->slug) }}" class="hover:text-blue-700 hover:underline">
                                            {{ $guide->title }}
                                        </a>
                                    </h3>

                                    @if($guide->summary)
                                        <p class="text-sm text-slate-600 italic leading-relaxed">
                                            {{ $guide->summary }}
                                        </p>
                                    @endif

                                    <div class="pt-1">
                                        <a href="{{ route('repair-guides.show', $guide->slug) }}" class="inline-flex items-center min-h-[44px] sm:min-h-[36px] text-sm font-bold text-blue-700 hover:text-blue-800 hover:underline">
                                            Buka panduan langkah demi langkah
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="py-6 border-y border-slate-200 space-y-2.5">
                            <p class="text-sm sm:text-base font-bold text-slate-900">
                                Belum ada panduan servis terbit untuk {{ $device->name }}.
                            </p>
                            <p class="text-sm text-slate-600 max-w-xl">
                                Pernah membongkar atau mengganti komponen pada model ini? Bagikan langkah-langkahnya agar dapat membantu pengguna lain setelah ditinjau Admin.
                            </p>
                            <div class="pt-1">
                                <a href="{{ route('community.guides.create', ['device' => $device->id]) }}" class="inline-flex items-center px-4 py-2.5 min-h-[44px] rounded-lg bg-[#0c1527] hover:bg-slate-800 text-white text-xs sm:text-sm font-bold transition-colors">
                                    Tulis Panduan Pertama
                                </a>
                            </div>
                        </div>
                    @endif
                </section>

                <!-- Cek Gejala (Daftar baris terbuka) -->
                @if($problems->isNotEmpty())
                    <hr class="border-slate-200 my-9">

                    <section aria-labelledby="heading-gejala" class="space-y-3">
                        <div>
                            <h2 id="heading-gejala" class="text-lg sm:text-xl font-bold text-slate-900">
                                Cek Gejala Kerusakan
                            </h2>
                            <p class="text-sm text-slate-600 mt-1">
                                Jika belum yakin modul mana yang bermasalah, pilih gejala berikut untuk menjalankan diagnosa singkat:
                            </p>
                        </div>

                        <div class="divide-y divide-slate-200 border-y border-slate-200">
                            @foreach($problems as $prob)
                                @php
                                    $matchingFlow = $flows->get($prob->id);
                                    $href = $matchingFlow
                                        ? route('troubleshoot.flow', ['flow_slug' => $matchingFlow->slug, 'device' => $device->id, 'restart' => 1])
                                        : route('troubleshoot.index');
                                @endphp
                                <a href="{{ $href }}" class="py-3.5 min-h-[44px] flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 hover:bg-slate-50 transition-colors px-2 -mx-2 rounded group">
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

                <!-- Tabel Teknis Skor Perbaikan & Spesifikasi -->
                @if($device->repairabilityScores->isNotEmpty() || (is_array($device->specifications) && !empty($device->specifications)))
                    <hr class="border-slate-200 my-9">

                    <section aria-labelledby="heading-spesifikasi" class="space-y-6">
                        <h2 id="heading-spesifikasi" class="text-lg sm:text-xl font-bold text-slate-900">
                            Rincian Skor Perbaikan & Spesifikasi Teknis
                        </h2>

                        @if($device->repairabilityScores->isNotEmpty())
                            <div class="space-y-2">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Kemudahan Servis per Komponen</h3>
                                <div class="divide-y divide-slate-200 border-y border-slate-200">
                                    @foreach($device->repairabilityScores as $item)
                                        <div class="py-3 flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 text-sm">
                                            <div>
                                                <span class="font-bold text-slate-900">{{ $item->component_name }}</span>
                                                @if($item->reason)
                                                    <p class="text-xs text-slate-600 mt-0.5">{{ $item->reason }}</p>
                                                @endif
                                            </div>
                                            <span class="font-bold text-slate-900 flex-shrink-0">
                                                {{ number_format((float) $item->score, 1) }} <span class="text-xs font-normal text-slate-600">/ 10</span>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if(is_array($device->specifications) && !empty($device->specifications))
                            <div class="space-y-2">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Spesifikasi Perangkat</h3>
                                <dl class="divide-y divide-slate-200 border-y border-slate-200 text-sm">
                                    @foreach($device->specifications as $key => $val)
                                        <div class="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                                            <dt class="text-slate-600 font-medium">{{ $key }}</dt>
                                            <dd class="sm:col-span-2 text-slate-900 font-semibold">{{ $val }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        @endif
                    </section>
                @endif

                <!-- Catatan Bawah: Kontribusi Komunitas & Service Center Resmi -->
                <hr class="border-slate-200 my-9">

                <section aria-label="Kontribusi dan bantuan resmi" class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <h2 class="text-sm sm:text-base font-bold text-slate-900">Kontribusi Panduan {{ $device->name }}</h2>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Punya prosedur perbaikan tambahan untuk model ini? Panduan komunitas akan ditinjau Admin sebelum terbit agar tetap akurat.
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('community.guides.create', ['device' => $device->id]) }}" class="inline-flex items-center px-4 py-2 min-h-[44px] rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-900 font-bold text-xs sm:text-sm transition-colors">
                                Tulis Panduan untuk Model Ini
                            </a>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <h2 class="text-sm sm:text-base font-bold text-slate-900">Service Center Resmi {{ $brand?->name ?? '' }}</h2>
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
                                Jika perangkat masih bergaransi atau membutuhkan alat khusus, temukan lokasi teknisi resmi {{ $brand?->name ?? '' }} di peta Fixlo.
                            </p>
                        @endif
                        <div>
                            <a href="{{ route('service-centers.index', ['brand' => $device->brand_id]) }}" class="inline-flex items-center min-h-[44px] text-xs sm:text-sm font-bold text-blue-700 hover:underline">
                                Lihat peta service center {{ $brand?->name ?? '' }}
                            </a>
                        </div>
                    </div>
                </section>

            </div>

            <!-- Kolom Kanan: Perkakas Servis / Essentials (Sejajar kanan dengan tombol Daftar) -->
            <aside aria-labelledby="heading-perkakas" class="lg:col-span-4 lg:pl-10 lg:border-l lg:border-slate-200 space-y-7">
                <div class="space-y-1">
                    <h2 id="heading-perkakas" class="text-xs font-bold uppercase tracking-wider text-slate-600">
                        Perkakas Servis (Essentials)
                    </h2>
                    <p class="text-xs text-slate-600">
                        Alat kerja yang umum dibutuhkan saat membongkar {{ $device->name }}.
                    </p>
                </div>

                @if($essentialTools->isNotEmpty())
                    <div class="space-y-8">
                        @foreach($essentialTools as $tool)
                            @php
                                $toolImg = \App\Support\MediaStorage::url($tool->image);
                                $isUsedHere = in_array($tool->id, $deviceToolIds ?? [], true);
                            @endphp
                            <a href="{{ route('essentials.show', $tool->slug) }}" class="block group space-y-2.5">
                                <div class="flex items-baseline justify-between gap-2">
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-blue-700">
                                        {{ $tool->name }}
                                    </h3>
                                </div>

                                <div class="py-2 flex items-center justify-center">
                                    @if($toolImg)
                                        <img
                                            src="{{ $toolImg }}"
                                            alt="{{ $tool->name }}"
                                            width="240"
                                            height="150"
                                            loading="lazy"
                                            class="w-full h-36 object-contain"
                                        >
                                    @else
                                        <x-tool-illustration :slug="$tool->slug" class="w-full h-36" />
                                    @endif
                                </div>

                                @if($tool->description)
                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        {{ $tool->description }}
                                    </p>
                                @endif

                                @if($isUsedHere)
                                    <span class="inline-block text-[11px] font-bold text-blue-700">
                                        Dipakai pada panduan {{ $device->name }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="pt-4 border-t border-slate-200">
                    <a href="{{ route('essentials.index') }}" class="inline-flex items-center min-h-[44px] text-xs sm:text-sm font-bold text-blue-700 hover:underline">
                        Lihat semua Self-Service Essentials
                    </a>
                </div>
            </aside>

        </div>
    </div>
</div>
