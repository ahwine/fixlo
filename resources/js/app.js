import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.fixloToast = function (payload) {
    window.dispatchEvent(new CustomEvent('fixlo-toast', { detail: payload || {} }));
};

Alpine.data('fixloSelect', (config) => ({
    open: false,
    dropUp: false,
    invalid: false,
    query: '',
    highlightedIndex: 0,
    selected: config.initialValue ?? '',
    placeholder: config.placeholder ?? '',
    hasPlaceholder: Boolean(config.hasPlaceholder),
    required: Boolean(config.required),
    searchable: Boolean(config.searchable),
    options: Array.isArray(config.options) ? config.options : [],

    hasSelection() {
        if (this.selected === '' || this.selected === null) {
            return false;
        }
        return this.options.some((opt) => opt.value === String(this.selected));
    },

    canClear() {
        return !this.required && this.hasPlaceholder && this.hasSelection();
    },

    displayLabel() {
        const found = this.options.find((opt) => opt.value === String(this.selected));
        if (found) {
            return found.label;
        }
        return this.placeholder || (this.options[0] ? this.options[0].label : '');
    },

    selectedIcon() {
        const found = this.options.find((opt) => opt.value === String(this.selected));
        return found && found.icon ? found.icon : '';
    },

    filteredOptions() {
        const q = this.query.trim().toLowerCase();
        if (!q) {
            return this.options;
        }
        return this.options.filter((opt) => {
            const haystack = `${opt.label || ''} ${opt.keywords || ''}`.toLowerCase();
            return haystack.includes(q);
        });
    },

    computeDirection() {
        const btn = this.$refs.triggerBtn;
        if (!btn) {
            this.dropUp = false;
            return;
        }
        const rect = btn.getBoundingClientRect();
        const spaceBelow = window.innerHeight - rect.bottom;
        this.dropUp = spaceBelow < 250 && rect.top > 260;
    },

    toggleDropdown() {
        if (this.open) {
            this.closeDropdown(false);
            return;
        }
        this.openDropdown();
    },

    openDropdown() {
        this.query = '';
        this.computeDirection();
        this.open = true;
        const list = this.filteredOptions();
        const currentIdx = list.findIndex((opt) => opt.value === String(this.selected));
        this.highlightedIndex = currentIdx >= 0 ? currentIdx : 0;

        this.$nextTick(() => {
            if (this.searchable && this.$refs.searchInput) {
                this.$refs.searchInput.focus({ preventScroll: true });
            } else if (this.$refs.listbox) {
                this.$refs.listbox.focus({ preventScroll: true });
            }
            this.scrollHighlightedIntoView();
        });
    },

    openAndMove(delta) {
        if (!this.open) {
            this.openDropdown();
            return;
        }
        this.moveHighlight(delta);
    },

    moveHighlight(delta) {
        const list = this.filteredOptions();
        if (list.length === 0) {
            this.highlightedIndex = 0;
            return;
        }
        const next = (this.highlightedIndex + delta + list.length) % list.length;
        this.highlightedIndex = next;
        this.scrollHighlightedIntoView();
    },

    scrollHighlightedIntoView() {
        this.$nextTick(() => {
            const box = this.$refs.listbox;
            if (!box) {
                return;
            }
            const items = box.querySelectorAll('[role="option"]');
            const target = items[this.highlightedIndex];
            if (target && typeof target.scrollIntoView === 'function') {
                target.scrollIntoView({ block: 'nearest' });
            }
        });
    },

    selectHighlighted() {
        const list = this.filteredOptions();
        if (list[this.highlightedIndex]) {
            this.choose(list[this.highlightedIndex]);
        }
    },

    choose(opt) {
        if (!this.required && this.hasPlaceholder && String(this.selected) === opt.value) {
            this.selected = '';
        } else {
            this.selected = opt.value;
        }
        this.invalid = false;
        this.closeDropdown(true);
    },

    clearSelection() {
        this.selected = '';
        this.invalid = false;
        this.closeDropdown(true);
    },

    closeDropdown(restoreFocus = false) {
        if (!this.open) {
            return;
        }
        this.open = false;
        this.query = '';
        if (restoreFocus && this.$refs.triggerBtn) {
            this.$nextTick(() => this.$refs.triggerBtn.focus({ preventScroll: true }));
        }
    },
}));

Alpine.data('fixloToastHub', (initialItems = []) => ({
    toasts: [],
    counter: 0,
    ticker: null,

    init() {
        if (Array.isArray(initialItems)) {
            initialItems.forEach((item, index) => {
                setTimeout(() => {
                    this.pushToast(item);
                }, index * 90);
            });
        }

        this.ticker = setInterval(() => {
            const now = Date.now();
            this.toasts.forEach((t) => {
                if (t.paused) {
                    t.lastTick = now;
                    return;
                }
                const elapsed = now - t.lastTick;
                t.lastTick = now;
                t.remaining = Math.max(0, t.remaining - elapsed);
                t.progress = Math.max(0, Math.min(100, (t.remaining / t.duration) * 100));
                if (t.remaining <= 0) {
                    this.dismiss(t.id);
                }
            });
        }, 60);
    },

    pushToast(raw) {
        const type = ['error', 'warning', 'success', 'info'].includes(raw.type) ? raw.type : 'info';
        const defaultTitles = {
            error: 'Belum Sesuai Ketentuan',
            warning: 'Perhatian',
            success: 'Berhasil',
            info: 'Informasi',
        };
        const defaultDurations = {
            error: 7000,
            warning: 6000,
            success: 4800,
            info: 5000,
        };

        const message = String(raw.message || '').trim();
        if (!message) {
            return;
        }

        // Hindari duplikasi pesan identik yang masih tampil
        const duplicate = this.toasts.find((t) => t.type === type && t.message === message);
        if (duplicate) {
            duplicate.remaining = duplicate.duration;
            duplicate.progress = 100;
            duplicate.lastTick = Date.now();
            return;
        }

        const duration = Number(raw.duration) > 1000 ? Number(raw.duration) : defaultDurations[type];
        const id = ++this.counter;

        if (this.toasts.length >= 4) {
            this.toasts.shift();
        }

        this.toasts.push({
            id,
            type,
            title: String(raw.title || defaultTitles[type]),
            message,
            duration,
            remaining: duration,
            progress: 100,
            paused: false,
            lastTick: Date.now(),
        });
    },

    pause(id) {
        const item = this.toasts.find((t) => t.id === id);
        if (item) {
            item.paused = true;
        }
    },

    resume(id) {
        const item = this.toasts.find((t) => t.id === id);
        if (item) {
            item.paused = false;
            item.lastTick = Date.now();
        }
    },

    dismiss(id) {
        this.toasts = this.toasts.filter((t) => t.id !== id);
    },
}));

Alpine.data('fixloNotifications', (config) => ({
    drawerOpen: false,
    filter: 'all',
    busy: false,
    items: Array.isArray(config.items) ? config.items : [],
    readAllUrl: config.readAllUrl || '',
    clearAllUrl: config.clearAllUrl || '',
    csrfToken: config.csrfToken || '',
    lastTrigger: null,
    unlockTimer: null,

    unreadCount() {
        return this.items.filter((item) => !item.is_read).length;
    },

    syncBadge() {
        window.dispatchEvent(
            new CustomEvent('fixlo-notif-count', { detail: { unread: this.unreadCount() } })
        );
    },

    visibleItems() {
        if (this.filter === 'unread') {
            return this.items.filter((item) => !item.is_read);
        }
        return this.items;
    },

    lockScroll() {
        clearTimeout(this.unlockTimer);
        if (document.body.style.overflow === 'hidden') {
            return;
        }
        const sbw = window.innerWidth - document.documentElement.clientWidth;
        if (sbw > 0) {
            document.body.style.paddingRight = `${sbw}px`;
        }
        document.body.style.overflow = 'hidden';
    },

    unlockScroll() {
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    },

    openManager(triggerEl = null) {
        this.lastTrigger = triggerEl || document.activeElement;
        this.lockScroll();
        this.drawerOpen = true;
        this.$nextTick(() => {
            if (this.$refs.closeBtn) {
                this.$refs.closeBtn.focus({ preventScroll: true });
            }
        });
    },

    closeManager() {
        if (!this.drawerOpen) {
            return;
        }
        this.drawerOpen = false;
        clearTimeout(this.unlockTimer);
        this.unlockTimer = setTimeout(() => {
            if (!this.drawerOpen) {
                this.unlockScroll();
            }
        }, 170);
        if (this.lastTrigger && typeof this.lastTrigger.focus === 'function') {
            const trigger = this.lastTrigger;
            this.$nextTick(() => trigger.focus({ preventScroll: true }));
        }
    },

    trapFocus(event) {
        const panel = this.$refs.notifPanel;
        if (!panel) {
            return;
        }
        const focusables = Array.from(
            panel.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')
        ).filter((el) => el.offsetParent !== null);
        if (focusables.length === 0) {
            return;
        }
        const first = focusables[0];
        const last = focusables[focusables.length - 1];
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    },

    async requestJson(url, method = 'POST') {
        const res = await fetch(url, {
            method,
            headers: {
                'X-CSRF-TOKEN': this.csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'application/json',
            },
        });
        return res.ok;
    },

    async markRead(item, navigateAfter = false) {
        if (!item.is_read && item.read_url) {
            item.is_read = true;
            this.syncBadge();
            try {
                await this.requestJson(item.read_url, 'POST');
            } catch (_) {
                // Abaikan kegagalan jaringan sementara bila sedang berpindah halaman
            }
        }
        if (navigateAfter && item.action_url) {
            window.location.href = item.action_url;
        }
    },

    async markAllRead() {
        if (this.unreadCount() === 0 || this.busy || !this.readAllUrl) {
            return;
        }
        this.busy = true;
        try {
            const ok = await this.requestJson(this.readAllUrl, 'POST');
            if (ok) {
                this.items.forEach((i) => {
                    i.is_read = true;
                });
                this.syncBadge();
                window.fixloToast({
                    type: 'success',
                    title: 'Notifikasi Diperbarui',
                    message: 'Seluruh notifikasi telah ditandai sudah dibaca.',
                });
            }
        } finally {
            this.busy = false;
        }
    },

    async removeOne(item) {
        if (!item.delete_url || this.busy) {
            return;
        }
        const prev = [...this.items];
        this.items = this.items.filter((i) => i.id !== item.id);
        this.syncBadge();
        const ok = await this.requestJson(item.delete_url, 'DELETE');
        if (!ok) {
            this.items = prev;
            this.syncBadge();
        }
    },

    async clearAll() {
        if (this.items.length === 0 || this.busy || !this.clearAllUrl) {
            return;
        }
        this.busy = true;
        try {
            const ok = await this.requestJson(this.clearAllUrl, 'DELETE');
            if (ok) {
                this.items = [];
                this.syncBadge();
                window.fixloToast({
                    type: 'info',
                    title: 'Kotak Notifikasi Bersih',
                    message: 'Seluruh riwayat notifikasi telah dibersihkan.',
                });
            }
        } finally {
            this.busy = false;
        }
    },
}));

function resolveFieldLabel(el, form) {
    const explicit = el.getAttribute('data-fixlo-label') || el.getAttribute('aria-label');
    if (explicit) {
        return explicit.trim();
    }
    if (el.id && form) {
        const lbl = form.querySelector(`label[for="${CSS.escape(el.id)}"]`);
        if (lbl && lbl.textContent.trim()) {
            return lbl.textContent.replace(/\s+/g, ' ').trim();
        }
    }
    const parentLabel = el.closest('label');
    if (parentLabel && parentLabel.textContent.trim()) {
        return parentLabel.textContent.replace(/\s+/g, ' ').trim();
    }
    return el.getAttribute('placeholder') || el.getAttribute('name') || 'Isian formulir';
}

function buildValidityMessage(el, label) {
    const v = el.validity;
    if (!v) {
        return `Periksa kembali kolom "${label}".`;
    }
    if (v.valueMissing) {
        if (el.type === 'radio' || el.type === 'checkbox') {
            return `Pilih opsi yang diperlukan pada "${label}".`;
        }
        return `Kolom "${label}" wajib diisi sebelum melanjutkan.`;
    }
    if (v.typeMismatch) {
        if (el.type === 'email') {
            return `Format alamat email pada "${label}" belum sesuai (contoh: nama@domain.com).`;
        }
        if (el.type === 'url') {
            return `Format URL pada "${label}" harus diawali https:// atau http://.`;
        }
    }
    if (v.tooShort) {
        return `Isian "${label}" minimal harus ${el.minLength} karakter.`;
    }
    if (v.tooLong) {
        return `Isian "${label}" melebihi batas maksimal ${el.maxLength} karakter.`;
    }
    if (v.rangeUnderflow) {
        return `Nilai "${label}" minimal adalah ${el.min}.`;
    }
    if (v.rangeOverflow) {
        return `Nilai "${label}" maksimal adalah ${el.max}.`;
    }
    if (v.stepMismatch) {
        return `Nilai "${label}" belum sesuai kelipatan angka yang diizinkan.`;
    }
    if (v.badInput) {
        return `Isian "${label}" harus berupa angka yang valid.`;
    }
    return `Isian pada kolom "${label}" belum memenuhi ketentuan.`;
}

function markFieldInvalid(el) {
    el.classList.add('border-rose-600', 'ring-1', 'ring-rose-600');
    const clear = () => {
        el.classList.remove('border-rose-600', 'ring-1', 'ring-rose-600');
        el.removeEventListener('input', clear);
        el.removeEventListener('change', clear);
    };
    el.addEventListener('input', clear);
    el.addEventListener('change', clear);
}

function setupFixloFormValidation() {
    // Cegah balon peringatan membulat bawaan browser saat elemen invalid
    document.addEventListener(
        'invalid',
        (event) => {
            event.preventDefault();
        },
        true
    );

    document.addEventListener(
        'submit',
        (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || form.hasAttribute('data-no-fixlo-validate')) {
                return;
            }

            // 1. Cek custom dropdown <x-fixlo-select> yang bersifat wajib
            const requiredSelects = Array.from(
                form.querySelectorAll('input[data-fixlo-select-input="1"][data-fixlo-required="1"]')
            );
            for (const hiddenInput of requiredSelects) {
                if (!hiddenInput.value || hiddenInput.value.trim() === '') {
                    event.preventDefault();
                    const triggerId = hiddenInput.getAttribute('data-fixlo-trigger');
                    const label = hiddenInput.getAttribute('data-fixlo-label') || 'Pilihan';
                    window.dispatchEvent(new CustomEvent('fixlo-invalid', { detail: { triggerId } }));
                    const triggerBtn = triggerId ? document.getElementById(triggerId) : null;
                    if (triggerBtn) {
                        triggerBtn.focus();
                    }
                    window.fixloToast({
                        type: 'error',
                        title: 'Pilihan Wajib Belum Diisi',
                        message: `Silakan pilih "${label}" terlebih dahulu pada menu dropdown.`,
                    });
                    return;
                }
            }

            // 2. Cek batas ukuran & tipe file gambar (maks 2 MB sesuai aturan server)
            const fileInputs = Array.from(form.querySelectorAll('input[type="file"]'));
            for (const fileInput of fileInputs) {
                if (fileInput.files && fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    const label = resolveFieldLabel(fileInput, form);
                    const accept = fileInput.getAttribute('accept') || '';
                    if (accept.includes('image/') && file.type && !file.type.startsWith('image/')) {
                        event.preventDefault();
                        markFieldInvalid(fileInput);
                        fileInput.focus();
                        window.fixloToast({
                            type: 'error',
                            title: 'Format File Tidak Didukung',
                            message: `File pada "${label}" harus berupa gambar (JPG, PNG, WEBP, atau SVG).`,
                        });
                        return;
                    }
                    if (file.size > 2 * 1024 * 1024) {
                        event.preventDefault();
                        markFieldInvalid(fileInput);
                        fileInput.focus();
                        window.fixloToast({
                            type: 'error',
                            title: 'Ukuran File Terlalu Besar',
                            message: `Ukuran gambar pada "${label}" melebihi batas maksimal 2 MB.`,
                        });
                        return;
                    }
                }
            }

            // 3. Cek validitas standar HTML5 pada kontrol form yang terlihat
            const controls = Array.from(form.elements).filter(
                (el) =>
                    (el instanceof HTMLInputElement ||
                        el instanceof HTMLTextAreaElement ||
                        el instanceof HTMLSelectElement) &&
                    el.type !== 'hidden' &&
                    !el.disabled
            );

            for (const ctrl of controls) {
                if (typeof ctrl.checkValidity === 'function' && !ctrl.checkValidity()) {
                    event.preventDefault();
                    const label = resolveFieldLabel(ctrl, form);
                    if (ctrl.type !== 'radio' && ctrl.type !== 'checkbox') {
                        markFieldInvalid(ctrl);
                    }
                    ctrl.focus();
                    window.fixloToast({
                        type: 'error',
                        title: 'Belum Sesuai Ketentuan',
                        message: buildValidityMessage(ctrl, label),
                    });
                    return;
                }
            }

            // 4. Cek kecocokan konfirmasi kata sandi bila keduanya ada di dalam form yang sama
            const passInput = form.querySelector('input[type="password"][name="password"]');
            const confirmInput = form.querySelector('input[type="password"][name="password_confirmation"]');
            if (passInput && confirmInput && passInput.value !== '' && passInput.value !== confirmInput.value) {
                event.preventDefault();
                markFieldInvalid(confirmInput);
                confirmInput.focus();
                window.fixloToast({
                    type: 'error',
                    title: 'Konfirmasi Kata Sandi Berbeda',
                    message: 'Konfirmasi kata sandi harus sama persis dengan kata sandi baru yang dimasukkan.',
                });
            }
        },
        true
    );
}

setupFixloFormValidation();
Alpine.start();
