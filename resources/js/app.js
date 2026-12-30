import './bootstrap';

const onReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

/* ------------------------------------------------------------------ */
/* Navigasi seluler publik                                             */
/* ------------------------------------------------------------------ */
function initMobileNav() {
    const toggle = document.querySelector('[data-mobile-nav-toggle]');
    const panel = document.getElementById('site-mobile-nav');

    if (!toggle || !panel) {
        return;
    }

    const label = toggle.querySelector('[data-mobile-nav-label]');
    const iconOpen = toggle.querySelector('[data-mobile-nav-icon-open]');
    const iconClose = toggle.querySelector('[data-mobile-nav-icon-close]');

    const setOpen = (open) => {
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (label) {
            label.textContent = open ? 'Tutup menu navigasi' : 'Buka menu navigasi';
        }
        iconOpen?.classList.toggle('hidden', open);
        iconClose?.classList.toggle('hidden', !open);
    };

    toggle.addEventListener('click', () => {
        setOpen(panel.hidden);
    });

    panel.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) {
            setOpen(false);
            toggle.focus();
        }
    });

    window.addEventListener('resize', () => {
        if (window.matchMedia('(min-width: 1024px)').matches && !panel.hidden) {
            setOpen(false);
        }
    });
}

/* ------------------------------------------------------------------ */
/* Sidebar ruang pustakawan                                            */
/* ------------------------------------------------------------------ */
function initAdminSidebar() {
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-sidebar-backdrop');
    const toggle = document.querySelector('[data-admin-sidebar-toggle]');
    const closeButton = document.querySelector('[data-admin-sidebar-close]');

    if (!sidebar || !backdrop || !toggle) {
        return;
    }

    const isOpen = () => sidebar.hasAttribute('data-open');

    const setOpen = (open) => {
        sidebar.toggleAttribute('data-open', open);
        backdrop.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.classList.toggle('overflow-hidden', open);
        if (open) {
            closeButton?.focus();
        } else {
            toggle.focus({ preventScroll: true });
        }
    };

    toggle.addEventListener('click', () => setOpen(!isOpen()));
    closeButton?.addEventListener('click', () => setOpen(false));
    backdrop.addEventListener('click', () => setOpen(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            setOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.matchMedia('(min-width: 1024px)').matches && isOpen()) {
            sidebar.removeAttribute('data-open');
            backdrop.hidden = true;
            document.body.classList.remove('overflow-hidden');
        }
    });
}

/* ------------------------------------------------------------------ */
/* Pemberitahuan flash                                                 */
/* ------------------------------------------------------------------ */
function initFlashDismiss() {
    document.querySelectorAll('[data-flash]').forEach((flash) => {
        const close = flash.querySelector('[data-dismiss-flash]');
        close?.addEventListener('click', () => {
            flash.remove();
        });
    });
}

/* ------------------------------------------------------------------ */
/* Tombol contoh pencarian                                             */
/* ------------------------------------------------------------------ */
function initSearchExamples() {
    const buttons = document.querySelectorAll('[data-fill-search]');
    if (buttons.length === 0) {
        return;
    }

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const form = document.querySelector('[data-search-form]');
            const input = form?.querySelector('input[name="q"]');
            if (!form || !input) {
                return;
            }
            input.value = button.dataset.fillSearch ?? '';
            input.focus();
            input.setSelectionRange(input.value.length, input.value.length);
        });
    });
}

/* ------------------------------------------------------------------ */
/* Filter yang langsung diterapkan                                     */
/* ------------------------------------------------------------------ */
function initAutoSubmit() {
    document.querySelectorAll('[data-auto-submit]').forEach((field) => {
        field.addEventListener('change', () => {
            field.form?.submit();
        });
    });
}

/* ------------------------------------------------------------------ */
/* Tampilkan / sembunyikan password                                    */
/* ------------------------------------------------------------------ */
function initPasswordToggle() {
    const button = document.querySelector('[data-toggle-password]');
    const input = document.querySelector('[data-password-input]');

    if (!button || !input) {
        return;
    }

    const iconShow = button.querySelector('[data-password-icon-show]');
    const iconHide = button.querySelector('[data-password-icon-hide]');

    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', show ? 'true' : 'false');
        button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        iconShow?.classList.toggle('hidden', show);
        iconHide?.classList.toggle('hidden', !show);
    });
}

/* ------------------------------------------------------------------ */
/* Penghitung karakter abstrak                                         */
/* ------------------------------------------------------------------ */
function initAbstrakCounter() {
    const input = document.querySelector('[data-abstrak-input]');
    const output = document.querySelector('[data-abstrak-count]');

    if (!input || !output) {
        return;
    }

    const formatter = new Intl.NumberFormat('id-ID');
    const update = () => {
        output.textContent = `${formatter.format(input.value.length)} / 20.000`;
    };

    input.addEventListener('input', update);
    update();
}

/* ------------------------------------------------------------------ */
/* Dialog konfirmasi hapus buku                                        */
/* ------------------------------------------------------------------ */
function initDeleteDialog() {
    const dialog = document.querySelector('[data-delete-dialog]');
    const form = dialog?.querySelector('[data-delete-form]');
    const title = dialog?.querySelector('[data-delete-book-title]');
    const cancel = dialog?.querySelector('[data-delete-cancel]');

    if (!dialog || !form) {
        return;
    }

    document.querySelectorAll('[data-delete-action]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            form.setAttribute('action', trigger.dataset.deleteAction ?? '');
            if (title) {
                title.textContent = trigger.dataset.deleteTitle ?? 'ini';
            }
            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else {
                dialog.setAttribute('open', '');
            }
        });
    });

    const close = () => {
        if (typeof dialog.close === 'function') {
            dialog.close();
        } else {
            dialog.removeAttribute('open');
        }
    };

    cancel?.addEventListener('click', close);

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            close();
        }
    });
}

/* ------------------------------------------------------------------ */
/* Muat rekomendasi tambahan                                           */
/* ------------------------------------------------------------------ */
function initRecommendations() {
    const root = document.querySelector('[data-recommendations]');
    if (!root) {
        return;
    }

    const list = root.querySelector('#recommendation-list');
    const button = root.querySelector('[data-load-more-recommendations]');
    const wrapper = root.querySelector('[data-load-more-wrapper]');
    const feedback = root.querySelector('#recommendation-feedback');
    const empty = root.querySelector('#recommendation-empty');
    const endNote = root.querySelector('[data-recommendations-end]');
    const label = root.querySelector('[data-load-more-label]');
    const plus = root.querySelector('[data-load-more-plus]');
    const spinner = root.querySelector('[data-load-more-spinner]');

    if (!list || !button || !wrapper) {
        return;
    }

    const offlineMessage = 'Layanan rekomendasi sedang tidak tersedia saat ini.';

    const setLoading = (loading) => {
        button.disabled = loading;
        button.setAttribute('aria-busy', loading ? 'true' : 'false');
        plus?.classList.toggle('hidden', loading);
        spinner?.classList.toggle('hidden', !loading);
        if (label) {
            label.textContent = loading ? 'Memuat rekomendasi...' : 'Muat rekomendasi lainnya';
        }
    };

    const showFeedback = (message) => {
        if (!feedback) {
            return;
        }
        feedback.textContent = message ?? '';
        feedback.classList.toggle('text-stone', Boolean(message));
    };

    button.addEventListener('click', async () => {
        if (button.disabled) {
            return;
        }

        const offset = Number.parseInt(root.dataset.nextOffset ?? '0', 10) || 0;
        const limit = Number.parseInt(root.dataset.limit ?? '5', 10) || 5;
        const baseUrl = root.dataset.url;

        if (!baseUrl) {
            return;
        }

        const url = new URL(baseUrl, window.location.origin);
        url.searchParams.set('offset', String(offset));
        url.searchParams.set('limit', String(limit));

        setLoading(true);
        showFeedback('');

        try {
            const response = await fetch(url.toString(), {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });

            let data = null;
            try {
                data = await response.json();
            } catch {
                data = null;
            }

            if (!response.ok || !data || data.ok !== true) {
                const message = data?.message || offlineMessage;
                showFeedback(message);
                if (data && data.service_available === false) {
                    wrapper.hidden = true;
                }
                return;
            }

            if (typeof data.html === 'string' && data.html.trim() !== '') {
                list.insertAdjacentHTML('beforeend', data.html);
            }

            if (empty) {
                empty.hidden = true;
            }

            root.dataset.nextOffset = String(Number.parseInt(data.next_offset, 10) || offset);
            const hasMore = data.has_more === true && Array.isArray(data.results) && data.results.length > 0;

            if (!hasMore) {
                wrapper.hidden = true;
                if (endNote) {
                    endNote.classList.remove('hidden');
                }
            }
        } catch {
            showFeedback(offlineMessage);
        } finally {
            setLoading(false);
        }
    });
}

onReady(() => {
    initMobileNav();
    initAdminSidebar();
    initFlashDismiss();
    initSearchExamples();
    initAutoSubmit();
    initPasswordToggle();
    initAbstrakCounter();
    initDeleteDialog();
    initRecommendations();
});
