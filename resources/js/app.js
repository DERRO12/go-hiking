import { initHeroSlider } from './slider';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// ---------- 3D scenes (lazy-loaded so pages without them stay light) ----------
const hero = document.querySelector('[data-hero-scene]');
if (hero) {
    import('./three/hero').then(({ initHero }) => initHero(hero));
}
const fx3d = document.body.classList.contains('fx-3d');
document.querySelectorAll(fx3d ? '[data-trailmap]' : '[data-trailmap]:not(*)').forEach((el) => {
    const io = new IntersectionObserver(([e]) => {
        if (e.isIntersecting) {
            io.disconnect();
            import('./three/trailmap').then(({ initTrailMap }) => initTrailMap(el));
        }
    }, { rootMargin: '200px' });
    io.observe(el);
});

// ---------- header ----------
const header = document.querySelector('[data-header]');
if (header) {
    let last = 0;
    const onScroll = () => {
        const y = window.scrollY;
        header.classList.toggle('is-scrolled', y > 24);
        header.classList.toggle('is-hidden', y > 400 && y > last);
        last = y;
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

const menuBtn = document.querySelector('[data-menu-toggle]');
menuBtn?.addEventListener('click', () => {
    document.body.classList.toggle('menu-open');
    menuBtn.setAttribute('aria-expanded', document.body.classList.contains('menu-open'));
});

// ---------- reveal animations ----------
if (!reduceMotion) {
    gsap.utils.toArray('[data-reveal]').forEach((el) => {
        const kids = el.hasAttribute('data-reveal-stagger') ? el.children : [el];
        gsap.from(kids, {
            y: 36,
            opacity: 0.35,
            duration: 0.8,
            ease: 'power3.out',
            stagger: 0.08,
            scrollTrigger: { trigger: el, start: 'top 86%' },
        });
    });

    // split headline words
    document.querySelectorAll('[data-split]').forEach((el) => {
        const words = el.innerHTML.split(/(<[^>]+>|\s+)/).filter(Boolean);
        let html = '';
        let inTag = 0;
        words.forEach((w) => {
            if (w.startsWith('<')) { html += w; return; }
            if (/^\s+$/.test(w)) { html += ' '; return; }
            html += `<span class="split-w"><span>${w}</span></span>`;
        });
        el.innerHTML = html;
        gsap.from(el.querySelectorAll('.split-w > span'), {
            yPercent: 110,
            duration: 1.1,
            ease: 'power4.out',
            stagger: 0.06,
            delay: el.dataset.delay ? parseFloat(el.dataset.delay) : 0.1,
            scrollTrigger: el.closest('[data-hero-scene-wrap]') ? undefined : { trigger: el, start: 'top 88%' },
        });
    });

    gsap.utils.toArray('[data-parallax]').forEach((el) => {
        gsap.to(el, {
            yPercent: parseFloat(el.dataset.parallax || '-12'),
            ease: 'none',
            scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true },
        });
    });

    // hero copy drifts and fades as you scroll into the forest
    const heroCopy = document.querySelector('[data-hero-copy]');
    if (heroCopy) {
        gsap.to(heroCopy, {
            y: -80, opacity: 0, ease: 'none',
            scrollTrigger: { trigger: heroCopy.closest('section'), start: 'top top', end: 'bottom 30%', scrub: true },
        });
    }

    // horizontal marquee
    document.querySelectorAll('[data-marquee]').forEach((track) => {
        track.innerHTML += track.innerHTML;
        gsap.to(track, { xPercent: -50, ease: 'none', duration: parseFloat(track.dataset.marquee || '40'), repeat: -1 });
    });
}

// ---------- counters ----------
document.querySelectorAll('[data-count]').forEach((el) => {
    const target = parseFloat(el.dataset.count);
    const io = new IntersectionObserver(([e]) => {
        if (!e.isIntersecting) return;
        io.disconnect();
        const obj = { v: 0 };
        gsap.to(obj, {
            v: target, duration: reduceMotion ? 0 : 1.8, ease: 'power2.out',
            onUpdate: () => { el.textContent = Math.round(obj.v).toLocaleString(); },
        });
    });
    io.observe(el);
});

// ---------- tilt cards ----------
if (!reduceMotion && window.matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('[data-tilt]').forEach((card) => {
        card.addEventListener('pointermove', (e) => {
            const r = card.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;
            card.style.setProperty('--rx', `${-y * 6}deg`);
            card.style.setProperty('--ry', `${x * 8}deg`);
            card.style.setProperty('--mx', `${(x + 0.5) * 100}%`);
            card.style.setProperty('--my', `${(y + 0.5) * 100}%`);
        });
        card.addEventListener('pointerleave', () => {
            card.style.setProperty('--rx', '0deg');
            card.style.setProperty('--ry', '0deg');
        });
    });

    document.querySelectorAll('[data-magnetic]').forEach((btn) => {
        btn.addEventListener('pointermove', (e) => {
            const r = btn.getBoundingClientRect();
            gsap.to(btn, { x: (e.clientX - r.left - r.width / 2) * 0.25, y: (e.clientY - r.top - r.height / 2) * 0.35, duration: 0.4 });
        });
        btn.addEventListener('pointerleave', () => gsap.to(btn, { x: 0, y: 0, duration: 0.6, ease: 'elastic.out(1, 0.4)' }));
    });
}

// ---------- product gallery ----------
document.querySelectorAll('[data-gallery]').forEach((g) => {
    const main = g.querySelector('[data-gallery-main]');
    g.querySelectorAll('[data-gallery-thumb]').forEach((t) => {
        t.addEventListener('click', () => {
            g.querySelectorAll('[data-gallery-thumb]').forEach((x) => x.classList.remove('is-active'));
            t.classList.add('is-active');
            main.src = t.dataset.galleryThumb;
        });
    });
});

// ---------- tabs ----------
document.querySelectorAll('[data-tabs]').forEach((tabs) => {
    const btns = tabs.querySelectorAll('[data-tab]');
    btns.forEach((b) => b.addEventListener('click', () => {
        btns.forEach((x) => x.classList.toggle('is-active', x === b));
        tabs.querySelectorAll('[data-panel]').forEach((p) => p.hidden = p.dataset.panel !== b.dataset.tab);
    }));
});

// ---------- qty steppers ----------
document.querySelectorAll('[data-stepper]').forEach((s) => {
    const input = s.querySelector('input');
    s.querySelectorAll('[data-step]').forEach((b) => b.addEventListener('click', () => {
        const min = parseInt(input.min || '0', 10), max = parseInt(input.max || '99', 10);
        input.value = Math.min(max, Math.max(min, (parseInt(input.value, 10) || 0) + parseInt(b.dataset.step, 10)));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }));
});

// ---------- live price estimate for hire / campsite / trip forms ----------
document.querySelectorAll('[data-estimate]').forEach((form) => {
    const out = form.querySelector('[data-estimate-out]');
    const rate = () => parseInt(form.dataset.estimate, 10) || 0;
    const perDay = form.dataset.per !== 'seat';
    const unit = form.dataset.unit || 'day';
    const calc = () => {
        const qty = parseInt(form.querySelector('[name=qty]')?.value || '1', 10);
        let days = 1;
        if (perDay) {
            const s = form.querySelector('[name=start]')?.value, e = form.querySelector('[name=end]')?.value;
            if (s && e) days = Math.max(1, Math.round((new Date(e) - new Date(s)) / 86400000));
        }
        const total = rate() * days * qty;
        out.textContent = 'UGX ' + total.toLocaleString() + (perDay ? ` Â· ${days} ${unit}${days > 1 ? 's' : ''}` : '');
    };
    form.addEventListener('input', calc);
    form.addEventListener('change', calc);
    const start = form.querySelector('[name=start]'), end = form.querySelector('[name=end]');
    start?.addEventListener('change', () => {
        if (end && (!end.value || end.value <= start.value)) {
            const d = new Date(start.value); d.setDate(d.getDate() + 1);
            end.value = d.toISOString().slice(0, 10);
        }
        if (end) end.min = start.value;
    });
    calc();
});

// ---------- flash auto-dismiss ----------
document.querySelectorAll('[data-flash]').forEach((f) => {
    setTimeout(() => f.classList.add('is-gone'), 6000);
    f.querySelector('button')?.addEventListener('click', () => f.classList.add('is-gone'));
});

// ---------- cursor glow on dark sections ----------
document.querySelectorAll('[data-glow]').forEach((s) => {
    s.addEventListener('pointermove', (e) => {
        const r = s.getBoundingClientRect();
        s.style.setProperty('--gx', `${e.clientX - r.left}px`);
        s.style.setProperty('--gy', `${e.clientY - r.top}px`);
    });
});

// ---------- checkout: pickup vs delivery ----------
document.querySelectorAll('[data-fulfilment]').forEach((box) => {
    const fee = parseInt(box.dataset.fee, 10) || 0, base = parseInt(box.dataset.base, 10) || 0;
    const addr = document.querySelector('[data-address]'), row = document.querySelector('[data-delivery-row]');
    const out = document.querySelector('[data-delivery-out]'), total = document.querySelector('[data-total-out]');
    const fmt = (n) => 'UGX ' + n.toLocaleString();
    const upd = () => {
        const delivery = box.querySelector('input:checked')?.value === 'delivery';
        if (addr) addr.hidden = !delivery;
        if (row) { row.hidden = !delivery; out.textContent = fee ? fmt(fee) : 'Free'; }
        if (total) total.textContent = fmt(base + (delivery ? fee : 0));
    };
    box.addEventListener('change', upd);
    upd();
});

// ---------- trip booking: departure + traveller tier pricing ----------
document.querySelectorAll('[data-trip-book]').forEach((form) => {
    const prices = JSON.parse(form.dataset.prices || '{}'); // {depId: {eac, fr, fnr}}
    const out = form.querySelector('[data-estimate-out]'), each = form.querySelector('[data-each-out]');
    const calc = () => {
        const dep = form.querySelector('[name=departure]:checked')?.value || 'default';
        const tier = form.querySelector('[name=tier]')?.value || 'eac';
        const qty = parseInt(form.querySelector('[name=qty]')?.value || '1', 10);
        const pkg = form.querySelector('[name=package]:checked')?.value || 'default';
        const byDep = prices[dep] || prices.default || {};
        const p = ((byDep[pkg] || byDep[Object.keys(byDep)[0]] || {})[tier]) || 0;
        if (each) each.textContent = 'UGX ' + p.toLocaleString();
        if (out) out.textContent = 'UGX ' + (p * qty).toLocaleString();
        const left = form.querySelector('[name=departure]:checked')?.dataset.left;
        const q = form.querySelector('[name=qty]');
        if (left && q) q.max = Math.min(20, parseInt(left, 10));
    };
    form.addEventListener('change', calc);
    form.addEventListener('input', calc);
    calc();
});

// ---------- product variants (size / colour / capacity …) ----------
document.querySelectorAll('.variant-picker').forEach((picker) => {
    const variants = JSON.parse(picker.dataset.variants || '[]');
    const form = picker.closest('form');
    const panel = picker.closest('[data-panel]') || form;
    const hidden = picker.querySelector('input[name=variant]');
    const mode = picker.dataset.mode;
    const options = [...new Set([...picker.querySelectorAll('[data-opt]')].map((b) => b.dataset.opt))];
    const fmt = (n) => 'UGX ' + Number(n).toLocaleString();
    const sel = {};

    const matches = (v, s) => Object.entries(s).every(([k, val]) => v.values[k] === val);
    const usable = (v) => v.active && (mode === 'hire' || v.availability !== 'out_of_stock');

    const render = () => {
        // grey out values that have no usable variant given the other selections
        picker.querySelectorAll('[data-opt]').forEach((b) => {
            const trial = { ...sel, [b.dataset.opt]: b.dataset.val };
            const ok = variants.some((v) => matches(v, trial) && usable(v));
            b.classList.toggle('is-off', !ok);
            b.classList.toggle('is-on', sel[b.dataset.opt] === b.dataset.val);
            b.setAttribute('aria-pressed', sel[b.dataset.opt] === b.dataset.val);
        });
        picker.querySelectorAll('[data-opt-current]').forEach((el) => el.textContent = sel[el.dataset.optCurrent] || '');

        const complete = options.every((o) => sel[o]);
        const v = complete ? variants.find((x) => matches(x, sel)) : null;
        hidden.value = v && usable(v) ? v.id : '';
        form.querySelectorAll('[data-v-buy]').forEach((b) => b.disabled = !(v && usable(v)));
        if (!v) return;

        if (mode === 'buy') {
            const price = panel.querySelector('[data-v-price]'), cmp = panel.querySelector('[data-v-compare]');
            if (price) price.textContent = fmt(v.price);
            if (cmp) { cmp.hidden = !(v.compare && v.compare > v.price); if (v.compare) cmp.textContent = fmt(v.compare); }
            const av = panel.querySelector('[data-v-avail]'), eta = panel.querySelector('[data-v-eta]'), date = panel.querySelector('[data-v-date]');
            if (av) av.textContent = v.availability_label;
            if (eta) {
                eta.hidden = v.availability === 'out_of_stock';
                const d = new Date(); d.setDate(d.getDate() + (v.availability === 'in_stock' ? 1 : parseInt(eta.dataset.lead, 10)));
                if (date) date.textContent = d.toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'short' });
            }
            const wa = panel.querySelector('[data-v-wa]');
            if (wa) wa.href = picker.dataset.waBase.replace('__MSG__', encodeURIComponent(`Hi, I would like to order ${picker.dataset.name} (${v.label}) ${fmt(v.price)}. ${picker.dataset.url}`));
        } else {
            const rent = panel.querySelector('[data-v-rent]');
            if (rent && v.rent) rent.textContent = fmt(v.rent);
            if (v.rent) { form.dataset.estimate = v.rent; form.dispatchEvent(new Event('change')); }
        }
        if (v.image) {
            const main = document.querySelector('[data-gallery-main]');
            if (main) main.src = v.image;
            else {
                const box = document.querySelector('.pdp__main');
                if (box) box.innerHTML = `<img src="${v.image}" alt="" data-gallery-main>`;
            }
        }
    };

    picker.addEventListener('click', (e) => {
        const b = e.target.closest('[data-opt]');
        if (!b) return;
        sel[b.dataset.opt] = b.dataset.val;
        // if the combination doesn't exist, keep this choice and reset the others to the first usable match
        if (!variants.some((v) => matches(v, sel) && usable(v))) {
            const alt = variants.find((v) => v.values[b.dataset.opt] === b.dataset.val && usable(v));
            if (alt) Object.assign(sel, alt.values);
        }
        render();
    });

    const first = variants.find(usable) || variants[0];
    if (first) Object.assign(sel, first.values);
    render();
});

// ---------- "Choose this package" buttons pre-select the package in the booking card ----------
document.querySelectorAll('[data-pick-package]').forEach((a) => a.addEventListener('click', () => {
    const r = document.querySelector(`[name=package][value="${a.dataset.pickPackage}"]`);
    if (r) { r.checked = true; r.dispatchEvent(new Event('change', { bubbles: true })); }
}));

document.querySelectorAll('[data-hero-slider]').forEach((el) => {
    // Three.js renders the real photos/videos (mist transitions, depth parallax); load it first so it hears the first slide event
    import('./three/slides').then(({ initSlidesGL }) => { initSlidesGL(el); initHeroSlider(el); }).catch(() => initHeroSlider(el));
});

// ---------- mobile sticky buy/book bar: shows while the real booking box is off-screen ----------
document.querySelectorAll('[data-buybar]').forEach((bar) => {
    const target = document.querySelector(bar.dataset.buybar);
    if (!target) return;
    let pastHero = false, targetVisible = false;
    const update = () => bar.classList.toggle('is-shown', pastHero && !targetVisible);
    new IntersectionObserver(([e]) => { targetVisible = e.isIntersecting; update(); }, { threshold: 0.15 }).observe(target);
    window.addEventListener('scroll', () => { pastHero = window.scrollY > window.innerHeight * 0.5; update(); }, { passive: true });
    bar.querySelector('a')?.addEventListener('click', (e) => {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});

// ---------- Hikes quick-book: pick a trip (or let it auto-cycle) to see its photo and book ----------
document.querySelectorAll('[data-quickbook]').forEach((root) => {
    const picks = [...root.querySelectorAll('[data-qb-pick]')];
    const panels = [...root.querySelectorAll('[data-qb-panel]')];
    const list = root.querySelector('.hike-list');
    if (picks.length < 2) return;
    const DUR = 6000;
    root.style.setProperty('--qb-dur', DUR + 'ms');
    let i = 0, timer = null, paused = false, visible = false, left = DUR, started = 0;

    const show = (n) => {
        i = (n + picks.length) % picks.length;
        picks.forEach((p, k) => { p.classList.toggle('is-active', k === i); p.setAttribute('aria-selected', k === i ? 'true' : 'false'); });
        panels.forEach((p, k) => {
            p.classList.toggle('is-active', k === i);
            k === i ? p.removeAttribute('aria-hidden') : p.setAttribute('aria-hidden', 'true');
            const img = p.querySelector('img');
            if (img && Math.abs(k - i) <= 1) img.loading = 'eager';
        });
        // keep the active trip visible inside the list without moving the page
        const a = picks[i].parentElement;
        if (list && list.scrollHeight > list.clientHeight) {
            const top = a.offsetTop, bottom = top + a.offsetHeight;
            if (top < list.scrollTop) list.scrollTop = top - 4;
            else if (bottom > list.scrollTop + list.clientHeight) list.scrollTop = bottom - list.clientHeight + 4;
        }
        // restart the progress bar
        const t = picks[i].querySelector('.qb-timer');
        if (t) { t.style.animation = 'none'; void t.offsetWidth; t.style.animation = ''; }
    };
    const stop = () => { clearTimeout(timer); timer = null; };
    const run = (ms = DUR) => {
        stop();
        if (paused || !visible || reduceMotion) return;
        started = Date.now(); left = ms;
        timer = setTimeout(() => { show(i + 1); run(); }, ms);
    };
    const pause = () => { if (paused) return; paused = true; root.classList.add('is-paused'); if (timer) { left = Math.max(400, left - (Date.now() - started)); stop(); } };
    const resume = () => { if (!paused) return; paused = false; root.classList.remove('is-paused'); run(left); };

    picks.forEach((p, k) => p.addEventListener('click', (e) => {
        e.preventDefault();
        show(k);
        left = DUR; if (!paused) run();
    }));
    root.addEventListener('mouseenter', pause);
    root.addEventListener('mouseleave', resume);
    root.addEventListener('focusin', pause);
    root.addEventListener('focusout', (e) => { if (!root.contains(e.relatedTarget)) resume(); });
    // on touch screens, an interaction pauses the carousel for a while
    let touchT;
    root.addEventListener('touchstart', () => { pause(); clearTimeout(touchT); touchT = setTimeout(resume, 12000); }, { passive: true });

    if (!reduceMotion) root.classList.add('is-cycling');
    new IntersectionObserver(([e]) => { visible = e.isIntersecting; visible ? run(left) : stop(); }, { threshold: 0.35 }).observe(root);
    show(0);
});

// ---------------- Header & tab bar icon motion ----------------
(() => {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const burst = (el) => {
        const b = document.createElement('span');
        b.className = 'fx-burst';
        for (let i = 0; i < 8; i++) {
            const s = document.createElement('i');
            s.style.setProperty('--a', `${i * 45 + 22}deg`);
            b.appendChild(s);
        }
        el.appendChild(b);
        setTimeout(() => b.remove(), 700);
    };
    document.querySelectorAll('[data-fx]').forEach((el) => {
        el.addEventListener('click', (e) => {
            if (reduce) return;
            el.classList.remove('fx-go');
            void el.offsetWidth; // restart the animation
            el.classList.add('fx-go');
            setTimeout(() => el.classList.remove('fx-go'), 850);
            burst(el);
            // links: let the move play briefly before leaving the page
            const href = el.getAttribute('href');
            if (el.tagName === 'A' && href && el.target !== '_blank' && !e.metaKey && !e.ctrlKey && !e.shiftKey && e.button === 0) {
                e.preventDefault();
                setTimeout(() => { window.location.href = href; }, 260);
            }
        });
    });
    // bag count pops when it changes (e.g. after adding to cart)
    document.querySelectorAll('[data-fx="bag"] .badge').forEach((b) => {
        const key = 'fx-bag-count', n = b.textContent.trim(), prev = sessionStorage.getItem(key);
        if (prev !== null && prev !== n && !reduce) b.classList.add('fx-pop');
        sessionStorage.setItem(key, n);
    });
})();
