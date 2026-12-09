@php
    $initialToasts = [];

    if (session('success')) {
        $initialToasts[] = [
            'type' => 'success',
            'title' => 'Berhasil',
            'message' => (string) session('success'),
        ];
    }

    if (session('error')) {
        $initialToasts[] = [
            'type' => 'error',
            'title' => 'Terjadi Kesalahan',
            'message' => (string) session('error'),
        ];
    }

    if (session('warning')) {
        $initialToasts[] = [
            'type' => 'warning',
            'title' => 'Perhatian',
            'message' => (string) session('warning'),
        ];
    }

    if (session('status')) {
        $rawStatus = (string) session('status');
        $mappedStatus = match ($rawStatus) {
            'profile-updated' => ['type' => 'success', 'title' => 'Profil Diperbarui', 'message' => 'Informasi profil akunmu berhasil disimpan.'],
            'password-updated' => ['type' => 'success', 'title' => 'Kata Sandi Diperbarui', 'message' => 'Kata sandi keamanan akunmu telah diperbarui.'],
            'verification-link-sent' => ['type' => 'info', 'title' => 'Email Verifikasi Dikirim', 'message' => 'Tautan verifikasi baru telah dikirim ke alamat email kamu.'],
            default => ['type' => 'info', 'title' => 'Status Akun', 'message' => $rawStatus],
        };
        $initialToasts[] = $mappedStatus;
    }

    $collectedErrors = [];
    if (isset($errors)) {
        foreach (['default', 'updatePassword', 'userDeletion'] as $bagName) {
            $bag = $bagName === 'default' ? $errors : $errors->getBag($bagName);
            if ($bag && $bag->any()) {
                foreach ($bag->all() as $errMsg) {
                    $collectedErrors[] = (string) $errMsg;
                }
            }
        }
    }
    $collectedErrors = array_values(array_unique($collectedErrors));

    if (count($collectedErrors) === 1) {
        $initialToasts[] = [
            'type' => 'error',
            'title' => 'Periksa Kembali Isian',
            'message' => $collectedErrors[0],
        ];
    } elseif (count($collectedErrors) > 1) {
        $extraCount = count($collectedErrors) - 1;
        $initialToasts[] = [
            'type' => 'error',
            'title' => 'Terdapat '.count($collectedErrors).' Ketidaksesuaian Isian',
            'message' => $collectedErrors[0].' (+'.$extraCount.' catatan lainnya pada formulir)',
        ];
    }
@endphp

<!-- Sistem Slide-In Alert Pojok Kanan Fixlo (Sudut Siku 0px, Berlaku untuk Guest & User Login) -->
<div
    id="fixlo-toast-region"
    x-data="fixloToastHub(@js($initialToasts))"
    @fixlo-toast.window="pushToast($event.detail)"
    aria-live="polite"
    class="fixed top-20 right-4 sm:right-6 z-[85] w-[calc(100vw-2rem)] max-w-[390px] flex flex-col gap-2.5 pointer-events-none"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="true"
            x-transition:enter="transform transition duration-200 ease-out"
            x-transition:enter-start="translate-x-full opacity-0"
            x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transform transition duration-150 ease-in"
            x-transition:leave-start="translate-x-0 opacity-100"
            x-transition:leave-end="translate-x-full opacity-0"
            @mouseenter="pause(toast.id)"
            @mouseleave="resume(toast.id)"
            @focusin="pause(toast.id)"
            @focusout="resume(toast.id)"
            :role="toast.type === 'error' || toast.type === 'warning' ? 'alert' : 'status'"
            class="pointer-events-auto relative bg-[#11161d] text-white border border-[#2a3547] border-l-4 shadow-2xl rounded-none overflow-hidden"
            :class="{
                'border-l-[#e11d48]': toast.type === 'error',
                'border-l-[#ffad20]': toast.type === 'warning',
                'border-l-[#10b981]': toast.type === 'success',
                'border-l-[#3b82f6]': toast.type === 'info',
            }"
        >
            <div class="p-3.5 sm:p-4 flex items-start gap-3">
                <!-- Ikon Status Geometris Tajam -->
                <div
                    class="w-7 h-7 flex-shrink-0 grid place-items-center rounded-none mt-0.5"
                    :class="{
                        'bg-[#e11d48] text-white': toast.type === 'error',
                        'bg-[#ffad20] text-[#11161d]': toast.type === 'warning',
                        'bg-[#047857] text-white': toast.type === 'success',
                        'bg-[#1e3a8a] text-white': toast.type === 'info',
                    }"
                    aria-hidden="true"
                >
                    <svg x-show="toast.type === 'error'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.2" d="M12 8v5m0 3.5h.01M3.5 20h17L12 4 3.5 20z" />
                    </svg>
                    <svg x-show="toast.type === 'warning'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.2" d="M12 7v6m0 3.5h.01M4 4h16v16H4V4z" />
                    </svg>
                    <svg x-show="toast.type === 'success'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.4" d="M5 13l4 4L19 7" />
                    </svg>
                    <svg x-show="toast.type === 'info'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.2" d="M12 11v6m0-9.5h.01M4 4h16v16H4V4z" />
                    </svg>
                </div>

                <div class="flex-1 min-w-0">
                    <p class="text-xs font-extrabold uppercase tracking-[0.8px] text-white leading-tight" x-text="toast.title"></p>
                    <p class="mt-1 text-xs sm:text-[13px] font-medium text-[#d8e1ee] leading-snug break-words" x-text="toast.message"></p>
                </div>

                <button
                    type="button"
                    @click="dismiss(toast.id)"
                    aria-label="Tutup peringatan"
                    class="w-7 h-7 -mr-1 -mt-0.5 flex-shrink-0 inline-flex items-center justify-center text-[#9fb0c7] hover:text-white hover:bg-[#232d3b] rounded-none transition-colors"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.2" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <!-- Bar Progres Waktu Tayang (Tertahan Saat Hover) -->
            <div class="h-[2px] w-full bg-[#1e2736]">
                <div
                    class="h-full transition-none"
                    :class="{
                        'bg-[#e11d48]': toast.type === 'error',
                        'bg-[#ffad20]': toast.type === 'warning',
                        'bg-[#10b981]': toast.type === 'success',
                        'bg-[#3b82f6]': toast.type === 'info',
                    }"
                    :style="`width: ${toast.progress}%;`"
                ></div>
            </div>
        </div>
    </template>
</div>
