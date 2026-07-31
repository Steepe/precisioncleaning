(() => {
    'use strict';

    const root = document.documentElement;
    root.classList.add('js-ready');

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hasIO = 'IntersectionObserver' in window;

    /* ---- Mobile nav toggle ---- */
    const toggle = document.querySelector('[data-nav-toggle]');
    const nav = document.querySelector('[data-nav]');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        nav.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => {
            nav.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        }));
    }

    /* ---- Header compaction + back-to-top visibility ---- */
    const header = document.querySelector('.ps-header');
    const toTop = document.querySelector('[data-to-top]');
    let ticking = false;
    const onScroll = () => {
        const y = window.scrollY;
        if (header) header.classList.toggle('is-scrolled', y > 12);
        if (toTop) toTop.classList.toggle('is-visible', y > 640);
        ticking = false;
    };
    window.addEventListener('scroll', () => {
        if (!ticking) { window.requestAnimationFrame(onScroll); ticking = true; }
    }, { passive: true });
    onScroll();

    if (toTop) {
        toTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    }

    /* ---- Counters ---- */
    const runCount = (el) => {
        const target = parseFloat(el.getAttribute('data-count'));
        const suffix = el.getAttribute('data-suffix') || '';
        if (isNaN(target)) return;
        if (reduceMotion) { el.textContent = target + suffix; return; }
        const duration = 1500;
        const start = performance.now();
        const tick = (now) => {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased) + suffix;
            if (p < 1) window.requestAnimationFrame(tick);
        };
        window.requestAnimationFrame(tick);
    };

    /* ---- Reveal + counters (IntersectionObserver with a resilient
       load/scroll sweep so content is NEVER left hidden even if IO
       callbacks are throttled or the tab isn't compositing) ---- */
    const reveals = Array.prototype.slice.call(document.querySelectorAll('[data-reveal], [data-reveal-group]'));
    const counters = Array.prototype.slice.call(document.querySelectorAll('[data-count]'));
    const counted = new WeakSet();

    const activate = (el) => {
        el.classList.add('is-in');
        el.querySelectorAll('[data-count]').forEach((c) => {
            if (!counted.has(c)) { counted.add(c); runCount(c); }
        });
    };
    const nearView = (el) => {
        const r = el.getBoundingClientRect();
        return r.top < (window.innerHeight * 0.95) && r.bottom > 0;
    };

    if (reduceMotion || !hasIO) {
        reveals.forEach(activate);
        counters.forEach((c) => { if (!counted.has(c)) { counted.add(c); runCount(c); } });
    } else if (reveals.length || counters.length) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) { activate(e.target); io.unobserve(e.target); }
            });
        }, { threshold: 0.14, rootMargin: '0px 0px -6% 0px' });
        reveals.forEach((el) => io.observe(el));

        const sweep = () => {
            reveals.forEach((el) => { if (!el.classList.contains('is-in') && nearView(el)) activate(el); });
            counters.forEach((c) => { if (!counted.has(c) && nearView(c)) { counted.add(c); runCount(c); } });
        };
        window.addEventListener('scroll', sweep, { passive: true });
        window.addEventListener('load', () => window.setTimeout(sweep, 200));
        window.setTimeout(sweep, 400);
    }
})();
