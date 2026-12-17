/**
 * Motion primitives shared across the site. Every effect is progressive enhancement:
 * content is fully rendered in HTML first, and all motion is skipped for users who
 * prefer reduced motion.
 */
const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = () => window.matchMedia('(hover: hover) and (pointer: fine)').matches;

/** Fade/blur-up reveal on scroll, with automatic stagger for [data-reveal-group] children. */
export function initReveal() {
    document.querySelectorAll('[data-reveal-group]').forEach((group) => {
        const step = Number(group.dataset.revealGroup) || 70;
        group.querySelectorAll(':scope > [data-reveal]').forEach((child, index) => {
            child.style.setProperty('--reveal-delay', `${Math.min(index * step, 560)}ms`);
        });
    });

    const targets = document.querySelectorAll('[data-reveal]');
    if (reduceMotion() || !('IntersectionObserver' in window)) {
        targets.forEach((target) => target.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    targets.forEach((target) => observer.observe(target));
}

/** Splits a headline into words (keeping inner elements intact) for a staggered entrance. */
export function initSplitHeadlines() {
    document.querySelectorAll('[data-split]').forEach((heading) => {
        let index = 0;
        const wrapTextNode = (node) => {
            const fragment = document.createDocumentFragment();
            node.textContent.split(/(\s+)/).forEach((part) => {
                if (part.trim() === '') {
                    fragment.appendChild(document.createTextNode(part));
                    return;
                }
                const word = document.createElement('span');
                word.className = 'split-word';
                word.style.setProperty('--i', String(index++));
                word.textContent = part;
                fragment.appendChild(word);
            });
            node.replaceWith(fragment);
        };

        Array.from(heading.childNodes).forEach((node) => {
            if (node.nodeType === Node.TEXT_NODE) {
                wrapTextNode(node);
            } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'BR') {
                node.classList.add('split-word');
                node.style.setProperty('--i', String(index++));
            }
        });

        // setTimeout (not rAF) so the entrance still completes if the tab loads in the background.
        setTimeout(() => heading.classList.add('is-split'), 30);
    });
}

/** Cursor-tracked border glow on every [data-glow] surface (single delegated listener). */
export function initGlow() {
    if (!finePointer()) {
        return;
    }

    document.addEventListener('pointermove', (event) => {
        const surface = event.target instanceof Element ? event.target.closest('[data-glow]') : null;
        if (!surface) {
            return;
        }
        const rect = surface.getBoundingClientRect();
        surface.style.setProperty('--mx', `${event.clientX - rect.left}px`);
        surface.style.setProperty('--my', `${event.clientY - rect.top}px`);
    }, { passive: true });
}

/** Subtle 3D tilt that follows the cursor on [data-tilt] elements. */
export function initTilt() {
    if (reduceMotion() || !finePointer()) {
        return;
    }

    document.querySelectorAll('[data-tilt]').forEach((element) => {
        const strength = Number(element.dataset.tilt) || 6;
        let frame = null;

        element.style.transition = 'transform 600ms cubic-bezier(0.16, 1, 0.3, 1)';
        element.style.transformStyle = 'preserve-3d';

        element.addEventListener('pointermove', (event) => {
            const rect = element.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width - 0.5;
            const y = (event.clientY - rect.top) / rect.height - 0.5;
            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(() => {
                element.style.transform = `perspective(1100px) rotateX(${(-y * strength).toFixed(2)}deg) rotateY(${(x * strength).toFixed(2)}deg)`;
            });
        });

        element.addEventListener('pointerleave', () => {
            cancelAnimationFrame(frame);
            element.style.transform = 'perspective(1100px) rotateX(0deg) rotateY(0deg)';
        });
    });
}

/** Buttons that lean slightly toward the cursor. */
export function initMagnetic() {
    if (reduceMotion() || !finePointer()) {
        return;
    }

    document.querySelectorAll('[data-magnetic]').forEach((element) => {
        element.addEventListener('pointermove', (event) => {
            const rect = element.getBoundingClientRect();
            const x = event.clientX - rect.left - rect.width / 2;
            const y = event.clientY - rect.top - rect.height / 2;
            element.style.translate = `${(x * 0.18).toFixed(1)}px ${(y * 0.28).toFixed(1)}px`;
        });
        element.addEventListener('pointerleave', () => {
            element.style.translate = '0px 0px';
        });
        element.style.transition += ', translate 400ms cubic-bezier(0.16, 1, 0.3, 1)';
    });
}

/** Counts numbers up from zero when they scroll into view. */
export function initCounters() {
    const counters = document.querySelectorAll('[data-count]');
    const render = (element, value) => {
        element.textContent = Math.round(value).toLocaleString('en-US') + (element.dataset.suffix ?? '');
    };

    if (reduceMotion() || !('IntersectionObserver' in window)) {
        counters.forEach((element) => render(element, Number(element.dataset.count)));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }
            observer.unobserve(entry.target);
            const element = entry.target;
            const target = Number(element.dataset.count) || 0;
            const duration = 1600;
            const started = performance.now();
            const tick = (now) => {
                const t = Math.min((now - started) / duration, 1);
                render(element, target * (1 - Math.pow(1 - t, 4)));
                if (t < 1) {
                    requestAnimationFrame(tick);
                }
            };
            requestAnimationFrame(tick);
        });
    }, { threshold: 0.6 });

    counters.forEach((element) => observer.observe(element));
}

/** Rotates through words with a "decoding" glyph-scramble transition. */
export function initWordRotators() {
    const glyphs = '01<>/{}[]#*+=_ABCDEFGHJKLMNPQRSTUVWXYZ';

    document.querySelectorAll('[data-rotate-words]').forEach((element) => {
        let words = [];
        try {
            words = JSON.parse(element.dataset.rotateWords);
        } catch {
            return;
        }
        if (words.length < 2 || reduceMotion()) {
            return;
        }

        let index = 0;
        const scrambleTo = (word) => {
            const from = element.textContent;
            const length = Math.max(from.length, word.length);
            const queue = Array.from({ length }, (_, i) => ({
                to: word[i] ?? '',
                start: Math.floor(Math.random() * 14),
                end: 14 + Math.floor(Math.random() * 22),
            }));
            let frame = 0;

            const update = () => {
                let output = '';
                let complete = 0;
                queue.forEach((item) => {
                    if (frame >= item.end) {
                        complete++;
                        output += item.to;
                    } else if (frame >= item.start) {
                        output += glyphs[Math.floor(Math.random() * glyphs.length)];
                    } else {
                        output += from[queue.indexOf(item)] ?? '';
                    }
                });
                element.textContent = output;
                if (complete < queue.length) {
                    frame++;
                    requestAnimationFrame(update);
                }
            };
            update();
        };

        setInterval(() => {
            if (document.hidden) {
                return;
            }
            index = (index + 1) % words.length;
            scrambleTo(words[index]);
        }, 3200);
    });
}

/** Types out text inside [data-typewriter] elements once visible. */
export function initTypewriters() {
    document.querySelectorAll('[data-typewriter]').forEach((element) => {
        const text = element.textContent.trim();
        if (reduceMotion() || text === '') {
            return;
        }

        element.setAttribute('aria-label', text);
        element.textContent = '';
        element.classList.add('caret');
        let position = 0;
        const startDelay = Number(element.dataset.typewriter) || 600;

        const type = () => {
            position++;
            element.textContent = text.slice(0, position);
            if (position < text.length) {
                setTimeout(type, 18 + Math.random() * 34);
            }
        };
        setTimeout(type, startDelay);
    });
}

/** Copies data-copy values to the clipboard with inline feedback. */
export function initCopyButtons() {
    document.addEventListener('click', async (event) => {
        const button = event.target instanceof Element ? event.target.closest('[data-copy]') : null;
        if (!button) {
            return;
        }
        try {
            await navigator.clipboard.writeText(button.dataset.copy);
            const label = button.querySelector('[data-copy-label]');
            if (label) {
                const original = label.textContent;
                label.textContent = button.dataset.copiedText ?? 'Copied';
                button.classList.add('is-copied');
                setTimeout(() => {
                    label.textContent = original;
                    button.classList.remove('is-copied');
                }, 1600);
            }
        } catch {
            // Clipboard unavailable (insecure context); silently ignore.
        }
    });
}
