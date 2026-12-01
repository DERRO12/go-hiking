import { gsap } from 'gsap';

// Auto-scrolling hero slides: crossfade + slow zoom on real photos/videos, progress bars,
// arrows, keyboard, swipe, pause button, pause while reading (hover on the text).
export function initHeroSlider(hero) {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const slides = [...hero.querySelectorAll('.hs-slide')];
    if (slides.length < 2) {
        slides[0]?.querySelector('video')?.play().catch(() => {});
        hero.dispatchEvent(new CustomEvent('hs:change', { detail: { index: 0 } }));
        return;
    }
    const bars = [...hero.querySelectorAll('.hs-bar')];
    const counter = hero.querySelector('[data-hs-current]');
    const pauseBtn = hero.querySelector('[data-pause]');
    let i = 0;
    let timer = null;
    let started = 0;
    let remaining = 0;
    let paused = reduceMotion;
    let hoverPause = false;

    const duration = (n) => (parseFloat(slides[n].dataset.seconds) || 7) * 1000;
    const fillOf = (n) => bars[n]?.querySelector('i');

    const setBars = (n, ms) => {
        bars.forEach((b, k) => {
            const fill = b.querySelector('i');
            fill.style.transition = 'none';
            fill.style.width = k < n ? '100%' : '0%';
            b.classList.toggle('is-on', k === n);
        });
        const fill = fillOf(n);
        if (fill && !paused && !hoverPause) {
            requestAnimationFrame(() => requestAnimationFrame(() => {
                fill.style.transition = 'width ' + ms + 'ms linear';
                fill.style.width = '100%';
            }));
        }
    };

    const freezeBar = () => {
        const fill = fillOf(i);
        if (!fill) return;
        const w = getComputedStyle(fill).width;
        fill.style.transition = 'none';
        fill.style.width = w;
    };

    const schedule = (ms) => {
        clearTimeout(timer);
        remaining = ms;
        setBars(i, ms);
        if (paused || hoverPause) return;
        started = performance.now();
        timer = setTimeout(() => show(i + 1), ms);
    };

    const hold = () => {
        clearTimeout(timer);
        remaining = Math.max(0, remaining - (performance.now() - started));
        freezeBar();
    };

    const resume = () => {
        if (paused || hoverPause) return;
        const fill = fillOf(i);
        if (fill) {
            fill.style.transition = 'width ' + remaining + 'ms linear';
            fill.style.width = '100%';
        }
        started = performance.now();
        timer = setTimeout(() => show(i + 1), remaining);
    };

    function show(n) {
        const prev = slides[i];
        i = (n + slides.length) % slides.length;
        const cur = slides[i];
        if (prev !== cur) {
            prev.classList.remove('is-active');
            prev.setAttribute('aria-hidden', 'true');
            prev.querySelector('video')?.pause();
        }
        cur.classList.add('is-active');
        cur.removeAttribute('aria-hidden');
        const v = cur.querySelector('video');
        if (v) {
            v.preload = 'auto';
            v.currentTime = 0;
            v.play().catch(() => {});
        }
        slides[(i + 1) % slides.length].querySelector('img')?.removeAttribute('loading');
        if (counter) counter.textContent = String(i + 1).padStart(2, '0');
        hero.dispatchEvent(new CustomEvent('hs:change', { detail: { index: i } }));
        if (!reduceMotion) {
            gsap.fromTo(cur.querySelectorAll('.eyebrow, .hs-title, .hero__lead, .hero__cta'),
                { y: 28, opacity: 0 },
                { y: 0, opacity: 1, duration: 0.9, ease: 'power3.out', stagger: 0.08, delay: 0.25 });
        }
        schedule(duration(i));
    }

    hero.querySelector('[data-next]')?.addEventListener('click', () => show(i + 1));
    hero.querySelector('[data-prev]')?.addEventListener('click', () => show(i - 1));
    bars.forEach((b) => b.addEventListener('click', () => show(parseInt(b.dataset.go, 10))));
    pauseBtn?.addEventListener('click', () => {
        paused = !paused;
        pauseBtn.classList.toggle('is-paused', paused);
        pauseBtn.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
        if (paused) hold(); else resume();
    });
    hero.querySelectorAll('.hs-copy .hero__cta, .hs-copy .hero__lead').forEach((c) => {
        c.addEventListener('mouseenter', () => { hoverPause = true; hold(); });
        c.addEventListener('mouseleave', () => { hoverPause = false; resume(); });
    });
    document.addEventListener('visibilitychange', () => (document.hidden ? hold() : resume()));
    window.addEventListener('keydown', (e) => {
        if (hero.getBoundingClientRect().bottom < 0 || /input|textarea|select/i.test(e.target.tagName)) return;
        if (e.key === 'ArrowRight') show(i + 1);
        if (e.key === 'ArrowLeft') show(i - 1);
    });
    let x0 = null;
    hero.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
    hero.addEventListener('touchend', (e) => {
        if (x0 === null) return;
        const dx = e.changedTouches[0].clientX - x0;
        if (Math.abs(dx) > 50) show(i + (dx < 0 ? 1 : -1));
        x0 = null;
    });
    if (paused) pauseBtn?.classList.add('is-paused');
    show(0);
}
