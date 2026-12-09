@props([
    'variant' => 'dark',
    'unreadCount' => 0,
])

@auth
    <button
        type="button"
        x-data="{ unread: {{ (int) $unreadCount }} }"
        @fixlo-notif-count.window="unread = Number($event.detail?.unread ?? 0)"
        @click="$dispatch('open-fixlo-notifications', { trigger: $el })"
        aria-label="Buka pusat notifikasi"
        title="Pusat Notifikasi"
        aria-controls="fixlo-notification-manager"
        class="{{ $variant === 'light'
            ? 'relative h-10 px-3 inline-flex items-center gap-1.5 bg-white border border-[#cfd6e0] hover:border-[#11161d] text-[#101a2c] rounded-none transition-colors'
            : 'relative h-10 px-3 inline-flex items-center gap-1.5 border border-[#3a4d70] bg-[#141f35] hover:border-white text-white rounded-none transition-colors' }}"
    >
        <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M12 3.5a5.5 5.5 0 0 0-5.5 5.5v4.2L4.5 16v1.5h15V16l-2-2.8V9A5.5 5.5 0 0 0 12 3.5zm-2.2 14a2.2 2.2 0 0 0 4.4 0" />
        </svg>
        <span
            x-show="unread > 0"
            x-text="unread > 99 ? '99+' : unread"
            style="{{ (int) $unreadCount > 0 ? '' : 'display: none;' }}"
            class="px-1.5 py-0.5 text-[10.5px] font-mono font-extrabold leading-none bg-[#ffad20] text-[#11161d] rounded-none"
        >{{ (int) $unreadCount }}</span>
    </button>
@endauth
