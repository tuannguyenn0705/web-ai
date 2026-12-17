/**
 * Site chrome: auto-hiding glass navbar, sliding nav indicator, mobile sheet and
 * accessible dialogs (command-palette search + newsletter) driven by data attributes.
 */
export function initHeader() {
    const header = document.querySelector('[data-site-header]');
    if (!header) {
        return;
    }

    let lastY = window.scrollY;
    let ticking = false;

    const update = () => {
        const y = window.scrollY;
        header.dataset.scrolled = y > 24 ? 'true' : 'false';

        if (y > 140 && y > lastY + 4 && !document.body.dataset.dialogOpen) {
            header.dataset.hidden = 'true';
            closeMobileSheet();
        } else if (y < lastY - 4 || y <= 140) {
            header.dataset.hidden = 'false';
        }

        lastY = y;
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(update);
            ticking = true;
        }
    }, { passive: true });
    update();

    initNavIndicator(header);
    initMobileSheet();
}

function initNavIndicator(header) {
    const nav = header.querySelector('[data-nav]');
    const indicator = header.querySelector('[data-nav-indicator]');
    if (!nav || !indicator) {
        return;
    }

    const links = Array.from(nav.querySelectorAll('[data-nav-item]'));
    const active = links.find((link) => link.dataset.active === 'true') ?? null;

    const moveTo = (target, animate = true) => {
        if (!target) {
            indicator.style.opacity = '0';
            return;
        }
        indicator.style.transition = animate
            ? 'transform 420ms cubic-bezier(0.16, 1, 0.3, 1), width 420ms cubic-bezier(0.16, 1, 0.3, 1), opacity 200ms'
            : 'none';
        indicator.style.width = `${target.offsetWidth}px`;
        indicator.style.transform = `translateX(${target.offsetLeft}px)`;
        indicator.style.opacity = '1';
    };

    links.forEach((link) => link.addEventListener('mouseenter', () => moveTo(link)));
    nav.addEventListener('mouseleave', () => moveTo(active));

    moveTo(active, false);
    document.fonts?.ready.then(() => moveTo(active, false));
    window.addEventListener('resize', () => moveTo(active, false));
}

function closeMobileSheet() {
    const sheet = document.querySelector('[data-mobile-sheet]');
    const toggle = document.querySelector('[data-mobile-toggle]');
    if (sheet && toggle && sheet.dataset.open === 'true') {
        sheet.dataset.open = 'false';
        toggle.setAttribute('aria-expanded', 'false');
    }
}

function initMobileSheet() {
    const sheet = document.querySelector('[data-mobile-sheet]');
    const toggle = document.querySelector('[data-mobile-toggle]');
    if (!sheet || !toggle) {
        return;
    }

    toggle.addEventListener('click', () => {
        const open = sheet.dataset.open !== 'true';
        sheet.dataset.open = open ? 'true' : 'false';
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
}

/** Generic dialogs: [data-dialog="id"] containers, opened by [data-dialog-open="id"]. */
export function initDialogs() {
    let current = null;
    let returnFocus = null;

    const open = (id) => {
        const dialog = document.querySelector(`[data-dialog="${id}"]`);
        if (!dialog) {
            return;
        }
        if (current && current !== dialog) {
            close();
        }
        returnFocus = document.activeElement;
        dialog.dataset.open = 'true';
        dialog.setAttribute('aria-hidden', 'false');
        document.body.dataset.dialogOpen = id;
        document.documentElement.style.overflow = 'hidden';
        current = dialog;
        setTimeout(() => dialog.querySelector('[data-autofocus]')?.focus(), 60);
    };

    const close = () => {
        if (!current) {
            return;
        }
        current.dataset.open = 'false';
        current.setAttribute('aria-hidden', 'true');
        delete document.body.dataset.dialogOpen;
        document.documentElement.style.overflow = '';
        current = null;
        returnFocus?.focus?.();
    };

    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        const opener = target?.closest('[data-dialog-open]');
        if (opener) {
            event.preventDefault();
            open(opener.dataset.dialogOpen);
            return;
        }
        if (target?.closest('[data-dialog-close]')) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        const typing = event.target instanceof HTMLElement
            && (event.target.isContentEditable || ['INPUT', 'TEXTAREA', 'SELECT'].includes(event.target.tagName));

        if (event.key === 'Escape') {
            close();
        } else if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            current ? close() : open('search');
        } else if (event.key === '/' && !typing && !current) {
            event.preventDefault();
            open('search');
        }
    });
}
