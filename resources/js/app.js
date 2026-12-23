const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

/* Navigation, scroll progress */
const nav = document.querySelector('[data-nav]');
const burger = document.querySelector('[data-burger]');

const onScroll = () => {
    const max = document.documentElement.scrollHeight - innerHeight;
    document.documentElement.style.setProperty('--scroll', max > 0 ? scrollY / max : 0);
    nav?.classList.toggle('stuck', scrollY > 10);
};
addEventListener('scroll', onScroll, { passive: true });
onScroll();

const setMenu = (open) => {
    nav.classList.toggle('open', open);
    burger.setAttribute('aria-expanded', open);
    document.body.style.overflow = open ? 'hidden' : '';
};
burger?.addEventListener('click', () => setMenu(!nav.classList.contains('open')));
addEventListener('keydown', (event) => event.key === 'Escape' && nav && setMenu(false));

const drop = document.querySelector('.drop');
const dropButton = drop?.querySelector('.drop-btn');
dropButton?.addEventListener('click', () => dropButton.setAttribute('aria-expanded', drop.classList.toggle('open')));

/* Light / dark theme */
const root = document.documentElement;
const themeButton = document.querySelector('[data-theme-toggle]');
const applyTheme = (light) => {
    if (light) root.dataset.theme = 'light';
    else delete root.dataset.theme;
    themeButton?.setAttribute('aria-pressed', light);
    document.querySelector('meta[name="theme-color"]')?.setAttribute('content', light ? '#f5f7fd' : '#04060f');
    dispatchEvent(new Event('themechange'));
};
themeButton?.addEventListener('click', () => {
    const light = root.dataset.theme !== 'light';
    try { localStorage.setItem('theme', light ? 'light' : 'dark'); } catch { /* private mode */ }
    applyTheme(light);
});
applyTheme(root.dataset.theme === 'light');

/* Reveal on scroll + counters */
const countUp = (element) => {
    const target = parseFloat(element.dataset.count);
    const start = performance.now();
    const tick = (now) => {
        const progress = Math.min((now - start) / 1600, 1);
        element.textContent = Math.round(target * (1 - (1 - progress) ** 3));
        if (progress < 1) requestAnimationFrame(tick);
    };
    if (!reduced && Number.isFinite(target)) requestAnimationFrame(tick);
};

const revealer = new IntersectionObserver((entries) => {
    entries.filter((entry) => entry.isIntersecting).forEach(({ target }) => {
        target.classList.add('in');
        $$('[data-count]', target).forEach(countUp);
        revealer.unobserve(target);
    });
}, { threshold: 0.12 });
$$('[data-reveal]').forEach((element) => revealer.observe(element));

/* Pointer effects: card glow, screen tilt, magnetic buttons */
if (finePointer) {
    $$('[data-glow]').forEach((card) => card.addEventListener('pointermove', (event) => {
        const box = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${event.clientX - box.left}px`);
        card.style.setProperty('--my', `${event.clientY - box.top}px`);
    }));
}

if (finePointer && !reduced) {
    $$('[data-tilt]').forEach((element) => {
        element.addEventListener('pointermove', (event) => {
            const box = element.getBoundingClientRect();
            element.style.setProperty('--ry', `${((event.clientX - box.left) / box.width - 0.5) * 8}deg`);
            element.style.setProperty('--rx', `${((event.clientY - box.top) / box.height - 0.5) * -8}deg`);
        });
        element.addEventListener('pointerleave', () => {
            element.style.removeProperty('--rx');
            element.style.removeProperty('--ry');
        });
    });

    $$('[data-magnetic]').forEach((button) => {
        button.addEventListener('pointermove', (event) => {
            const box = button.getBoundingClientRect();
            button.style.translate = `${(event.clientX - box.left - box.width / 2) * 0.2}px ${(event.clientY - box.top - box.height / 2) * 0.3}px`;
        });
        button.addEventListener('pointerleave', () => { button.style.translate = ''; });
    });
}

/* Product showcase: tabs and auto-advancing screenshots */
$$('[data-tabs]').forEach((showcase) => {
    const tabs = $$('[role="tab"]', showcase);
    const panels = $$('[role="tabpanel"]', showcase);

    const select = (index) => tabs.forEach((tab, i) => {
        tab.setAttribute('aria-selected', i === index);
        tab.tabIndex = i === index ? 0 : -1;
        panels[i].hidden = i !== index;
    });

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => select(index));
        tab.addEventListener('keydown', (event) => {
            const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
            if (!step) return;
            const next = (index + step + tabs.length) % tabs.length;
            select(next);
            tabs[next].focus();
        });
    });
    select(0);

    panels.forEach((panel) => {
        const buttons = $$('[data-slide]', panel);
        const slides = $$('.slide', panel);
        const show = (index) => {
            buttons.forEach((button, i) => button.setAttribute('aria-pressed', i === index));
            slides.forEach((slide, i) => slide.classList.toggle('on', i === index));
        };
        buttons.forEach((button, index) => {
            button.addEventListener('click', () => show(index));
            // The progress bar under the label drives the auto-advance.
            button.querySelector('i')?.addEventListener('animationend', () => show((index + 1) % buttons.length));
        });
    });
});

/* Hero: projector beam with floating dust */
$$('[data-beam]').forEach((canvas) => {
    const context = canvas.getContext('2d');
    const readAccent = () => getComputedStyle(canvas).getPropertyValue('--accent').trim() || '#5b8cff';
    let accent = readAccent();
    let width = 0;
    let height = 0;
    let visible = true;
    let frame = 0;

    const dust = Array.from({ length: 110 }, () => ({
        x: Math.random(), y: Math.random(), r: Math.random() * 1.8 + 0.3,
        vx: (Math.random() - 0.5) * 0.00025, vy: -Math.random() * 0.0004 - 0.00005, phase: Math.random() * 6.28,
    }));

    const resize = () => {
        const ratio = Math.min(devicePixelRatio, 2);
        width = canvas.clientWidth;
        height = canvas.clientHeight;
        canvas.width = width * ratio;
        canvas.height = height * ratio;
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
    };

    const draw = (time) => {
        context.clearRect(0, 0, width, height);

        const sway = Math.sin(time / 4200) * 0.05;
        const gradient = context.createLinearGradient(width, 0, width * 0.2, height);
        gradient.addColorStop(0, `${accent}55`);
        gradient.addColorStop(1, `${accent}00`);
        context.fillStyle = gradient;
        [[0.05, 0.55], [0.2, 0.42], [0.34, 0.3]].forEach(([from, to], i) => {
            context.globalAlpha = 0.45 - i * 0.08 + Math.sin(time / 900 + i * 2) * 0.05;
            context.beginPath();
            context.moveTo(width * 1.02, -20);
            context.lineTo(width * (from + sway), height);
            context.lineTo(width * (to + sway), height);
            context.fill();
        });

        context.fillStyle = accent;
        dust.forEach((particle) => {
            particle.x = (particle.x + particle.vx + 1) % 1;
            particle.y = (particle.y + particle.vy + 1) % 1;
            context.globalAlpha = 0.25 + Math.sin(time / 700 + particle.phase) * 0.22;
            context.beginPath();
            context.arc(particle.x * width, particle.y * height, particle.r, 0, 6.28);
            context.fill();
        });
        context.globalAlpha = 1;
    };

    const loop = (time) => {
        draw(time);
        if (visible) frame = requestAnimationFrame(loop);
    };

    addEventListener('themechange', () => { accent = readAccent(); draw(performance.now()); });

    resize();
    new ResizeObserver(() => { resize(); draw(performance.now()); }).observe(canvas);

    if (reduced) return;

    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        cancelAnimationFrame(frame);
        if (visible) frame = requestAnimationFrame(loop);
    }).observe(canvas);
});

/* Lightbox for screenshots */
const lightbox = document.querySelector('[data-lightbox]');
document.addEventListener('click', (event) => {
    const image = event.target.closest('img[data-zoom], .prose img');
    if (image && lightbox) {
        const preview = lightbox.querySelector('img');
        preview.src = image.currentSrc || image.src;
        preview.alt = image.alt;
        lightbox.showModal();
    } else if (event.target === lightbox) {
        lightbox.close();
    }
});

/* Help center: module search */
document.querySelector('[data-filter]')?.addEventListener('input', (event) => {
    const query = event.target.value.trim().toLowerCase();
    $$('[data-filter-item]').forEach((item) => {
        item.hidden = !item.textContent.toLowerCase().includes(query);
    });
});

/* Highlight the current section in an article's table of contents */
const tocLinks = $$('.toc a');
if (tocLinks.length) {
    const spy = new IntersectionObserver((entries) => {
        entries.filter((entry) => entry.isIntersecting).forEach(({ target }) => {
            tocLinks.forEach((link) => link.classList.toggle('active', link.hash === `#${target.id}`));
        });
    }, { rootMargin: '-90px 0px -70% 0px' });
    $$('.prose :is(h2, h3)[id]').forEach((heading) => spy.observe(heading));
}
