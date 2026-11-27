import { generateNickname, generatePassphrase } from './passphrase';

const FONT_SCALES = {
    normal: { className: 'font-scale-normal', label: 'Standard' },
    large: { className: 'font-scale-large', label: 'Groß' },
    xlarge: { className: 'font-scale-xlarge', label: 'Sehr groß' },
};

const AUTH_HISTORY_KEY = 'stuebchen_has_account';

const FOCUSABLE_SELECTOR = [
    'a[href]',
    'button:not([disabled])',
    'input:not([disabled]):not([type="hidden"])',
    'textarea:not([disabled])',
    'select:not([disabled])',
    '[tabindex]:not([tabindex="-1"])',
].join(', ');

let activeScrollAnimId = null;
let toastTimeout = null;
let activeModalEl = null;
let lastFocusedBeforeModal = null;

// Prevent CSS :hover/:focus hint bubbles from lingering over newly opened modals or dropdowns.
function suppressTooltipsBriefly() {
    if (document.activeElement && document.activeElement !== document.body) {
        document.activeElement.blur();
    }
    document.body.classList.add('hide-tooltips');
    window.setTimeout(() => document.body.classList.remove('hide-tooltips'), 400);
}

function applyFontScale(scale, showNotification = false) {
    const config = FONT_SCALES[scale] ?? FONT_SCALES.normal;
    const html = document.documentElement;
    Object.values(FONT_SCALES).forEach((item) => html.classList.remove(item.className));
    html.classList.add(config.className);
    // Stored client-side so guests and members get instant scaling without user-table columns.
    localStorage.setItem('stuebchen_font_scale', scale);

    const headerLabel = document.getElementById('current-font-label');
    if (headerLabel && scale !== 'normal') {
        headerLabel.textContent = `Schrift: ${config.label}`;
    } else if (headerLabel) {
        headerLabel.textContent = 'Schriftgröße';
    }

    ['normal', 'large', 'xlarge'].forEach((choice) => {
        const btn = document.getElementById(`btn-font-${choice}`);
        if (!btn) {
            return;
        }
        const badge = btn.querySelector('.font-badge');
        const active = choice === scale;
        btn.className = active
            ? 'btn-3d btn-3d-amber w-full text-left p-5 rounded-2xl flex items-center justify-between'
            : 'btn-3d btn-3d-light w-full text-left p-5 rounded-2xl flex items-center justify-between';
        if (badge) {
            badge.textContent = active ? 'Aktiv' : 'Auswählen';
        }
    });

    if (showNotification) {
        closeAllModals();
        showToast('info', 'Schriftgröße angepasst', `Die Textgröße steht jetzt auf „${config.label}".`);
    }
}

// Custom eased scroll (550-900 ms) gives older readers gentler orientation than native smooth
// scrolling while honoring OS reduced-motion preferences.
function smoothScrollTo(targetY, options = {}) {
    const { durationMs = null, onComplete = null } = options;
    const maxScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
    const clampedTarget = Math.min(Math.max(0, targetY), maxScroll);
    const startY = window.scrollY;
    const distance = clampedTarget - startY;

    if (activeScrollAnimId !== null) {
        window.cancelAnimationFrame(activeScrollAnimId);
        activeScrollAnimId = null;
    }

    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || Math.abs(distance) < 2) {
        window.scrollTo(0, clampedTarget);
        if (typeof onComplete === 'function') {
            onComplete();
        }
        return;
    }

    const duration = durationMs ?? Math.round(Math.min(900, Math.max(550, 480 + Math.abs(distance) * 0.25)));
    const startTime = performance.now();

    function easeInOutCubic(t) {
        return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    function step(now) {
        const elapsed = now - startTime;
        const progress = Math.min(1, elapsed / duration);
        window.scrollTo(0, startY + distance * easeInOutCubic(progress));
        if (progress < 1) {
            activeScrollAnimId = window.requestAnimationFrame(step);
        } else {
            activeScrollAnimId = null;
            window.scrollTo(0, clampedTarget);
            if (typeof onComplete === 'function') {
                onComplete();
            }
        }
    }

    activeScrollAnimId = window.requestAnimationFrame(step);
}

function smoothScrollToElement(el, options = {}) {
    if (!el) {
        return;
    }
    const { block = 'center', focus = false, durationMs = null } = options;
    const rect = el.getBoundingClientRect();
    const targetY = block === 'start'
        ? window.scrollY + rect.top - 24
        : window.scrollY + rect.top - (window.innerHeight - rect.height) / 2;

    smoothScrollTo(targetY, {
        durationMs,
        onComplete: () => {
            if (focus && typeof el.focus === 'function') {
                // Deferring focus without scroll prevents the browser from snapping away mid-animation.
                el.focus({ preventScroll: true });
            }
        },
    });
}

function getFocusableElements(container) {
    if (!container) {
        return [];
    }

    return Array.from(container.querySelectorAll(FOCUSABLE_SELECTOR)).filter((el) => {
        if (!(el instanceof HTMLElement)) {
            return false;
        }
        if (el.getAttribute('aria-hidden') === 'true') {
            return false;
        }

        return el.offsetParent !== null;
    });
}

function openModal(id) {
    const modal = document.getElementById(id);
    if (!modal) {
        return;
    }

    // Remember the external trigger before blurring so keyboard focus returns on close (WAI-ARIA APG).
    if (!activeModalEl && document.activeElement instanceof HTMLElement && document.activeElement !== document.body) {
        if (!document.activeElement.closest('.modal-backdrop')) {
            lastFocusedBeforeModal = document.activeElement;
        }
    }

    hideHintPortal();
    suppressTooltipsBriefly();
    closeAllSortDropdowns();

    modal.classList.add('is-open');
    modal.scrollTop = 0;
    document.body.classList.add('modal-open');
    activeModalEl = modal;

    window.requestAnimationFrame(() => {
        if (activeModalEl !== modal) {
            return;
        }

        const focusables = getFocusableElements(modal);
        const preferredInput = modal.getAttribute('role') === 'alertdialog'
            ? null
            : focusables.find((el) => ['INPUT', 'TEXTAREA', 'SELECT'].includes(el.tagName));
        const target = preferredInput || focusables[0];

        if (target) {
            target.focus({ preventScroll: true });
        } else {
            const panel = modal.querySelector('.modal-panel');
            if (panel instanceof HTMLElement) {
                panel.setAttribute('tabindex', '-1');
                panel.focus({ preventScroll: true });
            }
        }
    });
}

function closeAllModals() {
    hideHintPortal();
    suppressTooltipsBriefly();
    document.querySelectorAll('.modal-backdrop.is-open').forEach((modal) => {
        modal.classList.remove('is-open');
    });
    document.body.classList.remove('modal-open');
    activeModalEl = null;

    if (lastFocusedBeforeModal && document.body.contains(lastFocusedBeforeModal)) {
        lastFocusedBeforeModal.focus({ preventScroll: true });
    }
    lastFocusedBeforeModal = null;
}

function switchAuthTab(mode) {
    const regForm = document.getElementById('form-register');
    const logForm = document.getElementById('form-login');
    const regTab = document.getElementById('tab-auth-register');
    const logTab = document.getElementById('tab-auth-login');
    const sheet = document.getElementById('auth-tab-sheet');
    if (!regForm || !logForm || !regTab || !logTab || !sheet) {
        return;
    }

    if (mode === 'register') {
        logForm.classList.add('hidden');
        regForm.classList.remove('hidden');
        regTab.className = 'auth-tab-btn is-active-sage text-center';
        regTab.setAttribute('aria-selected', 'true');
        logTab.className = 'auth-tab-btn is-inactive text-center';
        logTab.setAttribute('aria-selected', 'false');
        sheet.style.borderColor = '#266344';
    } else {
        regForm.classList.add('hidden');
        logForm.classList.remove('hidden');
        logTab.className = 'auth-tab-btn is-active-amber text-center';
        logTab.setAttribute('aria-selected', 'true');
        regTab.className = 'auth-tab-btn is-inactive text-center';
        regTab.setAttribute('aria-selected', 'false');
        sheet.style.borderColor = '#B45309';
    }
}

function syncAuthTabPreference() {
    const authModal = document.getElementById('auth-modal');

    if (!authModal) {
        localStorage.setItem(AUTH_HISTORY_KEY, '1');
        return;
    }

    const errorTab = authModal.dataset.authErrorTab;
    if (errorTab === 'login' || errorTab === 'register') {
        switchAuthTab(errorTab);
        openModal('auth-modal');
        return;
    }

    if (localStorage.getItem(AUTH_HISTORY_KEY) === '1') {
        switchAuthTab('login');
    }
}

function showToast(type, title, message) {
    const container = document.getElementById('toast-container');
    const box = document.getElementById('toast-box');
    const icon = document.getElementById('toast-icon');
    const titleEl = document.getElementById('toast-title');
    const msgEl = document.getElementById('toast-message');
    const bar = document.getElementById('toast-bar');
    if (!container || !box || !icon || !titleEl || !msgEl || !bar) {
        return;
    }

    container.classList.remove('hidden', 'opacity-0', 'translate-x-8');
    box.classList.remove('border-sage', 'border-amberwarm', 'border-terracotta');
    icon.classList.remove('bg-sage', 'bg-amberwarm', 'bg-terracotta');
    titleEl.classList.remove('text-sagedark', 'text-amberdark', 'text-terracottadark');
    bar.classList.remove('bg-sage', 'bg-amberwarm', 'bg-terracotta', 'toast-progress');

    if (type === 'warning') {
        box.classList.add('border-terracotta');
        icon.classList.add('bg-terracotta');
        titleEl.classList.add('text-terracottadark');
        bar.classList.add('bg-terracotta');
    } else if (type === 'info') {
        box.classList.add('border-amberwarm');
        icon.classList.add('bg-amberwarm');
        titleEl.classList.add('text-amberdark');
        bar.classList.add('bg-amberwarm');
    } else {
        box.classList.add('border-sage');
        icon.classList.add('bg-sage');
        titleEl.classList.add('text-sagedark');
        bar.classList.add('bg-sage');
    }

    titleEl.textContent = title;
    msgEl.textContent = message;

    // Force a reflow so re-applying .toast-progress restarts the CSS countdown animation.
    void bar.offsetWidth;
    bar.classList.add('toast-progress');

    if (toastTimeout) {
        window.clearTimeout(toastTimeout);
    }
    toastTimeout = window.setTimeout(() => hideToast(), 5500);
}

function hideToast() {
    const container = document.getElementById('toast-container');
    if (!container) {
        return;
    }
    container.classList.add('opacity-0', 'translate-x-8');
    window.setTimeout(() => container.classList.add('hidden'), 300);
}

function updateScrollTopButton() {
    const wrapper = document.getElementById('scroll-top-wrapper');
    const btn = document.getElementById('scroll-top-btn');
    if (!wrapper || !btn) {
        return;
    }
    const show = window.scrollY > 320;
    wrapper.classList.toggle('opacity-100', show);
    wrapper.classList.toggle('translate-y-0', show);
    wrapper.classList.toggle('pointer-events-auto', show);
    wrapper.classList.toggle('opacity-0', !show);
    wrapper.classList.toggle('translate-y-3', !show);
    wrapper.classList.toggle('pointer-events-none', !show);
    btn.setAttribute('tabindex', show ? '0' : '-1');
    btn.setAttribute('aria-hidden', show ? 'false' : 'true');
}

function closeAllSortDropdowns() {
    document.querySelectorAll('.sort-dropdown').forEach((dd) => {
        const btn = dd.querySelector('.sort-dropdown-btn');
        const menu = dd.querySelector('.sort-dropdown-menu');
        const chevron = dd.querySelector('.sort-chevron');
        btn?.setAttribute('aria-expanded', 'false');
        menu?.classList.add('hidden');
        chevron?.classList.remove('rotate-180');
    });
}

window.PlauderStuebchen = {
    openModal,
    closeAllModals,
    applyFontScale,
    switchAuthTab,
    showToast,
    hideToast,
    scrollToTop() {
        smoothScrollTo(0);
    },
    smoothScrollToElement,
    toggleSortDropdown(btn) {
        suppressTooltipsBriefly();
        const dd = btn.closest('.sort-dropdown');
        const menu = dd?.querySelector('.sort-dropdown-menu');
        const chevron = dd?.querySelector('.sort-chevron');
        if (!menu) {
            return;
        }
        const isOpen = !menu.classList.contains('hidden');
        closeAllSortDropdowns();
        if (!isOpen) {
            menu.classList.remove('hidden');
            btn.setAttribute('aria-expanded', 'true');
            chevron?.classList.add('rotate-180');
        }
    },
    toggleReplyPreview() {
        const box = document.getElementById('reply-preview-box');
        const textarea = document.getElementById('reply-textarea');
        const output = document.getElementById('reply-preview-text');
        if (!box || !textarea || !output) {
            return;
        }
        output.textContent = textarea.value;
        box.classList.toggle('hidden');
    },
    suggestNickname(inputId) {
        const input = document.getElementById(inputId);
        if (!input) {
            return;
        }
        input.value = generateNickname();
        input.focus({ preventScroll: true });
    },
    suggestPassphrase(inputId) {
        const input = document.getElementById(inputId);
        if (!input) {
            return;
        }
        input.type = 'text';
        input.value = generatePassphrase();

        const toggleBtn = document.querySelector(`[data-password-toggle="${inputId}"]`);
        if (toggleBtn) {
            toggleBtn.textContent = '🙈 Verbergen';
            toggleBtn.setAttribute('aria-pressed', 'true');
            toggleBtn.setAttribute('aria-label', 'Passwort verbergen');
        }
    },
    togglePasswordVisibility(inputId, button = null) {
        const input = document.getElementById(inputId);
        if (!input) {
            return;
        }
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';

        const toggleBtn = button || document.querySelector(`[data-password-toggle="${inputId}"]`);
        if (toggleBtn) {
            toggleBtn.textContent = isHidden ? '🙈 Verbergen' : '👁️ Anzeigen';
            toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', isHidden ? 'Passwort verbergen' : 'Passwort anzeigen');
        }
    },
    openEditTopicModal(actionUrl, titleText, bodyText) {
        const form = document.getElementById('edit-topic-form');
        const titleInput = document.getElementById('edit-topic-title');
        const bodyInput = document.getElementById('edit-topic-body');
        if (!form || !titleInput || !bodyInput) {
            return;
        }
        form.action = actionUrl;
        titleInput.value = titleText;
        bodyInput.value = bodyText;
        openModal('edit-topic-modal');
    },
    openEditModal(actionUrl, bodyText, postId = null) {
        const form = document.getElementById('edit-post-form');
        const textarea = document.getElementById('edit-post-textarea');
        const postIdInput = document.getElementById('edit-post-id');
        if (!form || !textarea) {
            return;
        }
        form.action = actionUrl;
        textarea.value = bodyText;
        if (postIdInput) {
            postIdInput.value = postId ?? '';
        }
        openModal('edit-post-modal');
    },
    openDeleteModal(actionUrl, itemLabel) {
        const form = document.getElementById('delete-confirm-form');
        const label = document.getElementById('delete-confirm-label');
        if (!form || !label) {
            return;
        }
        form.action = actionUrl;
        label.textContent = itemLabel;
        openModal('delete-confirm-modal');
    },
};

let hintPortalEl = null;
let activeHintWrapper = null;

function ensureHintPortal() {
    if (hintPortalEl) {
        return hintPortalEl;
    }

    hintPortalEl = document.createElement('div');
    hintPortalEl.id = 'hint-portal';
    hintPortalEl.className = 'hint-portal';
    hintPortalEl.setAttribute('role', 'tooltip');
    hintPortalEl.setAttribute('aria-hidden', 'true');
    document.body.appendChild(hintPortalEl);
    document.documentElement.classList.add('js-hint-portal');

    return hintPortalEl;
}

function hideHintPortal() {
    activeHintWrapper = null;
    if (!hintPortalEl) {
        return;
    }
    hintPortalEl.classList.remove('is-visible');
    hintPortalEl.setAttribute('aria-hidden', 'true');
}

function positionHintBubble(wrapper) {
    if (!wrapper || document.body.classList.contains('modal-open') || document.body.classList.contains('hide-tooltips')) {
        hideHintPortal();
        return;
    }

    const sourceBubble = wrapper.querySelector(':scope > .hint-bubble');
    const text = sourceBubble?.textContent?.trim();
    if (!text) {
        hideHintPortal();
        return;
    }

    const portal = ensureHintPortal();
    activeHintWrapper = wrapper;
    portal.textContent = text;

    const preferred = wrapper.dataset.hintPosition
        || (wrapper.classList.contains('hint-bottom') ? 'bottom'
            : wrapper.classList.contains('hint-left') ? 'left'
                : wrapper.classList.contains('hint-right') ? 'right' : 'top');

    const rect = wrapper.getBoundingClientRect();
    const vw = window.innerWidth;
    const vh = window.innerHeight;

    // Hide if the trigger element has scrolled completely out of the viewport.
    if (rect.bottom < 0 || rect.top > vh || rect.right < 0 || rect.left > vw) {
        hideHintPortal();
        return;
    }

    const bubbleW = portal.offsetWidth;
    const bubbleH = portal.offsetHeight;
    const gap = 12;
    const margin = 12;

    const spaceTop = rect.top - margin;
    const spaceBottom = vh - rect.bottom - margin;
    const spaceLeft = rect.left - margin;
    const spaceRight = vw - rect.right - margin;

    let resolved = preferred;

    if (preferred === 'top') {
        if (spaceTop < bubbleH + gap && spaceBottom > spaceTop) {
            resolved = 'bottom';
        }
    } else if (preferred === 'bottom') {
        if (spaceBottom < bubbleH + gap && spaceTop > spaceBottom) {
            resolved = 'top';
        }
    } else if (preferred === 'left') {
        if (spaceLeft < bubbleW + gap) {
            if (spaceRight >= bubbleW + gap) {
                resolved = 'right';
            } else {
                resolved = spaceTop >= spaceBottom ? 'top' : 'bottom';
            }
        }
    } else if (preferred === 'right') {
        if (spaceRight < bubbleW + gap) {
            if (spaceLeft >= bubbleW + gap) {
                resolved = 'left';
            } else {
                resolved = spaceTop >= spaceBottom ? 'top' : 'bottom';
            }
        }
    }

    let left = 0;
    let top = 0;

    if (resolved === 'top') {
        left = rect.left + (rect.width - bubbleW) / 2;
        top = rect.top - bubbleH - gap;
    } else if (resolved === 'bottom') {
        left = rect.left + (rect.width - bubbleW) / 2;
        top = rect.bottom + gap;
    } else if (resolved === 'left') {
        left = rect.left - bubbleW - gap;
        top = rect.top + (rect.height - bubbleH) / 2;
    } else {
        left = rect.right + gap;
        top = rect.top + (rect.height - bubbleH) / 2;
    }

    left = Math.min(Math.max(margin, left), Math.max(margin, vw - margin - bubbleW));
    top = Math.min(Math.max(margin, top), Math.max(margin, vh - margin - bubbleH));

    portal.classList.remove('hint-portal-top', 'hint-portal-bottom', 'hint-portal-left', 'hint-portal-right');
    portal.classList.add(`hint-portal-${resolved}`);
    portal.style.left = `${Math.round(left)}px`;
    portal.style.top = `${Math.round(top)}px`;

    if (resolved === 'top' || resolved === 'bottom') {
        const triggerCenterX = rect.left + rect.width / 2;
        const arrowX = Math.min(Math.max(18, triggerCenterX - left), Math.max(18, bubbleW - 18));
        portal.style.setProperty('--hint-arrow-offset', `${Math.round(arrowX)}px`);
    } else {
        const triggerCenterY = rect.top + rect.height / 2;
        const arrowY = Math.min(Math.max(18, triggerCenterY - top), Math.max(18, bubbleH - 18));
        portal.style.setProperty('--hint-arrow-offset', `${Math.round(arrowY)}px`);
    }

    portal.classList.add('is-visible');
    portal.setAttribute('aria-hidden', 'false');
}

function repositionActiveHintBubbles() {
    if (activeHintWrapper && document.body.contains(activeHintWrapper)) {
        positionHintBubble(activeHintWrapper);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const savedScale = localStorage.getItem('stuebchen_font_scale') || 'normal';
    applyFontScale(savedScale, false);
    updateScrollTopButton();
    syncAuthTabPreference();

    const modalToOpen = document.querySelector('.modal-backdrop[data-open-on-load="true"]');
    if (modalToOpen) {
        openModal(modalToOpen.id);
    } else {
        const errorScrollTarget = document.querySelector('[data-scroll-to-error="true"]');
        if (errorScrollTarget) {
            smoothScrollToElement(errorScrollTarget, { block: 'center' });
        }
    }

    const toastEl = document.getElementById('toast-container');
    if (toastEl && !toastEl.classList.contains('hidden')) {
        toastTimeout = window.setTimeout(() => hideToast(), 5500);
    }

    document.querySelectorAll('a[data-smooth-scroll]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const targetId = link.getAttribute('href')?.replace('#', '');
            const target = targetId ? document.getElementById(targetId) : null;
            if (target) {
                event.preventDefault();
                smoothScrollToElement(target, { block: 'start', focus: true });
            }
        });
    });

    document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (event) => {
            if (event.target === backdrop) {
                closeAllModals();
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('.sort-dropdown')) {
            closeAllSortDropdowns();
        }
    });

    ensureHintPortal();

    document.addEventListener('pointerenter', (event) => {
        if (event.target instanceof Element && event.target.classList.contains('hint-wrapper')) {
            positionHintBubble(event.target);
        }
    }, true);

    document.addEventListener('pointerleave', (event) => {
        if (event.target instanceof Element && event.target === activeHintWrapper) {
            hideHintPortal();
        }
    }, true);

    document.addEventListener('focusin', (event) => {
        const wrapper = event.target instanceof Element ? event.target.closest('.hint-wrapper') : null;
        if (wrapper) {
            positionHintBubble(wrapper);
        } else if (activeHintWrapper) {
            hideHintPortal();
        }
    });

    document.addEventListener('focusout', (event) => {
        if (event.target instanceof Element && activeHintWrapper && activeHintWrapper.contains(event.target)) {
            const nextFocused = event.relatedTarget instanceof Element ? event.relatedTarget.closest('.hint-wrapper') : null;
            if (nextFocused !== activeHintWrapper) {
                hideHintPortal();
            }
        }
    });

    window.addEventListener('scroll', repositionActiveHintBubbles, { passive: true });
    window.addEventListener('resize', repositionActiveHintBubbles, { passive: true });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            hideHintPortal();
            closeAllModals();
            closeAllSortDropdowns();
            return;
        }

        if (activeModalEl && activeModalEl.classList.contains('is-open')) {
            if (event.key === 'Tab') {
                const focusables = getFocusableElements(activeModalEl);
                if (focusables.length === 0) {
                    event.preventDefault();
                    return;
                }

                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                const current = document.activeElement;

                if (event.shiftKey) {
                    if (current === first || !activeModalEl.contains(current)) {
                        event.preventDefault();
                        last.focus();
                    }
                } else if (current === last || !activeModalEl.contains(current)) {
                    event.preventDefault();
                    first.focus();
                }
            }

            return;
        }

        const tag = document.activeElement?.tagName?.toLowerCase();
        if (tag === 'input' || tag === 'textarea') {
            return;
        }

        if (event.key === '?') {
            event.preventDefault();
            openModal('help-modal');
        }

        if (event.altKey && event.key.toLowerCase() === 'n') {
            event.preventDefault();
            const newTopicModal = document.getElementById('new-topic-modal');
            openModal(newTopicModal ? 'new-topic-modal' : 'auth-modal');
        }

        if (event.altKey && event.key === '1') {
            event.preventDefault();
            const homeUrl = document.body.dataset.homeUrl;
            if (homeUrl) {
                window.location.href = homeUrl;
            }
        }

        if (event.altKey && event.key.toLowerCase() === 'a') {
            const box = document.getElementById('reply-textarea');
            if (box) {
                event.preventDefault();
                smoothScrollToElement(box, { block: 'center', focus: true });
            }
        }
    });
});

window.addEventListener('scroll', updateScrollTopButton, { passive: true });
