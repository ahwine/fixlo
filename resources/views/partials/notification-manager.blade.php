@auth
    @php
        $notifItems = $authNotificationsPayload['items'] ?? [];
    @endphp

    <!-- Notification Manager Geser Kanan (Hanya Dirender Saat Pengguna Sudah Login / Daftar) -->
    <div
        id="fixlo-notification-manager"
        x-data="fixloNotifications({
            items: @js($notifItems),
            readAllUrl: @js(route('notifications.read-all', absolute: false)),
            clearAllUrl: @js(route('notifications.clear', absolute: false)),
            csrfToken: @js(csrf_token()),
        })"
        @open-fixlo-notifications.window="openManager($event.detail?.trigger)"
        @keydown.escape.window="if (drawerOpen) { closeManager(); }"
        x-show="drawerOpen"
        x-transition:enter="transition-none duration-200"
        x-transition:leave="transition-none duration-150"
        style="display: none;"
        role="dialog"
        aria-modal="true"
        aria-labelledby="fixlo-notification-manager-title"
        class="fixed inset-0 z-[75] overflow-hidden"
    >
        <!-- Backdrop Gelap -->
        <div
            x-show="drawerOpen"
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="closeManager()"
            aria-hidden="true"
            class="absolute inset-0 bg-[#0b111e]/60"
        ></div>

        <!-- Panel Laci Kanan Siku 0px -->
        <div class="absolute inset-y-0 right-0 flex max-w-full pl-8 sm:pl-12 pointer-events-none overflow-hidden">
            <div
                x-ref="notifPanel"
                x-show="drawerOpen"
                x-transition:enter="transform transition ease-out duration-200"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-150"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                @keydown.tab="trapFocus($event)"
                class="pointer-events-auto w-screen max-w-[420px] bg-[#f2f4f8] text-[#101a2c] border-l border-[#11161d] shadow-2xl flex flex-col h-full rounded-none"
            >
                <!-- Header Gelap Tegas -->
                <div class="px-5 py-4 bg-[#11161d] text-white border-b border-[#232d3b] flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <h2 id="fixlo-notification-manager-title" class="text-sm font-extrabold uppercase tracking-[1px]">
                            Pusat Notifikasi
                        </h2>
                        <span
                            x-show="unreadCount() > 0"
                            x-text="unreadCount() + ' Baru'"
                            class="px-2 py-0.5 bg-[#ffad20] text-[#11161d] text-[10.5px] font-mono font-extrabold uppercase rounded-none"
                        ></span>
                    </div>

                    <button
                        type="button"
                        x-ref="closeBtn"
                        @click="closeManager()"
                        aria-label="Tutup pusat notifikasi"
                        class="w-9 h-9 inline-flex items-center justify-center text-[#bac7da] hover:text-white hover:bg-[#232d3b] rounded-none transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.2" d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>

                <!-- Bar Filter & Kontrol Cepat -->
                <div class="px-5 py-3 bg-white border-b border-[#d8dee8] flex flex-wrap items-center justify-between gap-2">
                    <div class="inline-flex border border-[#cfd6e0] rounded-none">
                        <button
                            type="button"
                            @click="filter = 'all'"
                            class="px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.7px] rounded-none transition-colors"
                            :class="filter === 'all' ? 'bg-[#11161d] text-white' : 'bg-white text-[#3e4a5c] hover:text-[#101a2c]'"
                        >
                            <span>Semua</span>
                            <span class="ml-1 font-mono" x-text="'(' + items.length + ')'"></span>
                        </button>
                        <button
                            type="button"
                            @click="filter = 'unread'"
                            class="px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.7px] border-l border-[#cfd6e0] rounded-none transition-colors"
                            :class="filter === 'unread' ? 'bg-[#11161d] text-[#ffad20]' : 'bg-white text-[#3e4a5c] hover:text-[#101a2c]'"
                        >
                            <span>Belum Dibaca</span>
                            <span class="ml-1 font-mono" x-text="'(' + unreadCount() + ')'"></span>
                        </button>
                    </div>

                    <button
                        type="button"
                        x-show="unreadCount() > 0"
                        :disabled="busy"
                        @click="markAllRead()"
                        class="text-[11px] font-extrabold uppercase tracking-[0.6px] text-[#245cd7] hover:underline disabled:opacity-50"
                    >
                        Tandai semua dibaca
                    </button>
                </div>

                <!-- Daftar Notifikasi -->
                <div class="flex-1 overflow-y-auto p-4 space-y-2.5">
                    <template x-for="item in visibleItems()" :key="item.id">
                        <article
                            class="border rounded-none p-4 shadow-sm transition-colors"
                            :class="item.is_read
                                ? 'bg-white border-[#d8dee8]'
                                : 'bg-[#fffdf7] border-[#d8dee8] border-l-4 border-l-[#ffad20]'"
                        >
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span
                                        class="w-2.5 h-2.5 flex-shrink-0 rounded-none"
                                        :class="{
                                            'bg-[#047857]': item.level === 'success',
                                            'bg-[#ffad20]': item.level === 'warning',
                                            'bg-[#e11d48]': item.level === 'error',
                                            'bg-[#11161d]': item.level === 'info',
                                        }"
                                        aria-hidden="true"
                                    ></span>
                                    <h3 class="text-xs sm:text-[13px] font-extrabold text-[#101a2c] leading-snug" x-text="item.title"></h3>
                                </div>

                                <button
                                    type="button"
                                    @click="removeOne(item)"
                                    aria-label="Hapus notifikasi ini"
                                    title="Hapus notifikasi"
                                    class="w-6 h-6 -mr-1 -mt-1 flex-shrink-0 inline-flex items-center justify-center text-[#526075] hover:text-rose-700 hover:bg-[#f2f4f8] rounded-none"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M6 6l12 12M18 6L6 18" />
                                    </svg>
                                </button>
                            </div>

                            <p class="mt-1.5 text-xs text-[#3e4a5c] leading-relaxed" x-text="item.message"></p>

                            <div class="mt-3 pt-2.5 border-t border-[#eef1f6] flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                <time class="font-mono text-[#526075]" x-text="item.time_label"></time>

                                <div class="flex items-center gap-3">
                                    <button
                                        type="button"
                                        x-show="!item.is_read"
                                        @click="markRead(item, false)"
                                        class="font-bold text-[#526075] hover:text-[#101a2c] hover:underline"
                                    >
                                        Tandai dibaca
                                    </button>

                                    <a
                                        x-show="item.action_url"
                                        :href="item.action_url"
                                        @click.prevent="markRead(item, true)"
                                        class="font-extrabold uppercase tracking-[0.6px] text-[#101a2c] hover:text-[#245cd7] hover:underline"
                                        x-text="item.action_label"
                                    ></a>
                                </div>
                            </div>
                        </article>
                    </template>

                    <!-- Empty State Jujur -->
                    <div
                        x-show="visibleItems().length === 0"
                        class="bg-white border border-[#d8dee8] rounded-none p-8 text-center space-y-2"
                    >
                        <p
                            class="text-sm font-extrabold text-[#101a2c]"
                            x-text="filter === 'unread' ? 'Tidak ada notifikasi belum dibaca' : 'Belum ada notifikasi'"
                        ></p>
                        <p
                            class="text-xs text-[#526075] leading-relaxed"
                            x-text="filter === 'unread'
                                ? 'Seluruh pembaruan moderasi panduan dan aktivitas akunmu sudah ditinjau.'
                                : 'Pemberitahuan persetujuan panduan komunitas, keamanan akun, dan aktivitas servis akan muncul di sini.'"
                        ></p>
                    </div>
                </div>

                <!-- Footer Notification Manager -->
                <div class="px-5 py-3.5 bg-white border-t border-[#d8dee8] flex items-center justify-between gap-3 text-xs">
                    <a
                        href="{{ route('dashboard') }}"
                        class="font-extrabold uppercase tracking-[0.7px] text-[#101a2c] hover:text-[#245cd7] hover:underline"
                    >
                        Buka Akun Saya
                    </a>

                    <button
                        type="button"
                        x-show="items.length > 0"
                        :disabled="busy"
                        @click="clearAll()"
                        class="font-extrabold uppercase tracking-[0.7px] text-rose-700 hover:underline disabled:opacity-50"
                    >
                        Bersihkan Semua
                    </button>
                </div>
            </div>
        </div>
    </div>
@endauth
