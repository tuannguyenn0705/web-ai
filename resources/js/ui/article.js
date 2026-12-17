/**
 * Long-form reading enhancements: reading-progress bar, auto table of contents with
 * scrollspy, horizontally scrollable tables, and native share fallback.
 */
export function initArticle() {
    const body = document.querySelector('[data-article-body]');
    if (!body) {
        return;
    }

    wrapTables(body);
    buildTableOfContents(body);
    initReadingProgress(body);
    initShare();
}

function wrapTables(body) {
    body.querySelectorAll('table').forEach((table) => {
        if (table.parentElement?.classList.contains('table-scroll')) {
            return;
        }
        const wrapper = document.createElement('div');
        wrapper.className = 'table-scroll overflow-x-auto';
        table.parentNode.insertBefore(wrapper, table);
        wrapper.appendChild(table);
    });
}

function slugify(text, used) {
    let slug = text.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '')
        .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 64) || 'section';
    let candidate = slug;
    let suffix = 2;
    while (used.has(candidate) || document.getElementById(candidate)) {
        candidate = `${slug}-${suffix++}`;
    }
    used.add(candidate);
    return candidate;
}

function buildTableOfContents(body) {
    const lists = document.querySelectorAll('[data-toc-list]');
    const containers = document.querySelectorAll('[data-toc]');
    const headings = Array.from(body.querySelectorAll('h2, h3'))
        .filter((heading) => heading.textContent.replace(/ /g, ' ').trim().length > 0);

    if (headings.length < 2 || lists.length === 0) {
        return;
    }

    const used = new Set();
    headings.forEach((heading) => {
        if (!heading.id) {
            heading.id = slugify(heading.textContent.trim(), used);
        }
    });

    lists.forEach((list) => {
        headings.forEach((heading) => {
            const item = document.createElement('li');
            const link = document.createElement('a');
            link.href = `#${heading.id}`;
            link.className = 'toc-link';
            link.dataset.level = heading.tagName === 'H3' ? '3' : '2';
            link.dataset.target = heading.id;
            link.textContent = heading.textContent.replace(/ /g, ' ').trim();
            item.appendChild(link);
            list.appendChild(item);
        });
    });
    containers.forEach((container) => container.classList.remove('hidden'));

    const links = document.querySelectorAll('.toc-link');
    const setActive = (id) => {
        links.forEach((link) => link.classList.toggle('is-active', link.dataset.target === id));
    };

    const visible = new Map();
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => visible.set(entry.target.id, entry.isIntersecting));
        const firstVisible = headings.find((heading) => visible.get(heading.id));
        if (firstVisible) {
            setActive(firstVisible.id);
        }
    }, { rootMargin: '-90px 0px -65% 0px' });

    headings.forEach((heading) => observer.observe(heading));
}

function initReadingProgress(body) {
    const bar = document.querySelector('[data-reading-progress]');
    if (!bar) {
        return;
    }

    let ticking = false;
    const update = () => {
        const rect = body.getBoundingClientRect();
        const total = rect.height - window.innerHeight * 0.6;
        const progress = Math.min(Math.max(-rect.top / Math.max(total, 1), 0), 1);
        bar.style.setProperty('--progress', progress.toFixed(4));
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(update);
            ticking = true;
        }
    }, { passive: true });
    update();
}

function initShare() {
    document.querySelectorAll('[data-share]').forEach((button) => {
        if (!navigator.share) {
            return;
        }
        button.addEventListener('click', (event) => {
            event.preventDefault();
            navigator.share({ title: document.title, url: button.dataset.share }).catch(() => {});
        });
    });
}
