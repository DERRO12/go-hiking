import * as THREE from 'three';

/**
 * Three.js renderer for the hero slideshow. Every slide is a REAL photo (or real video) texture;
 * WebGL adds what CSS can't:
 *  - an organic "mist" transition (fbm-noise displacement wipe) between slides
 *  - depth parallax: the photo is split into near/far by luminance + vertical position and shifts with the pointer
 *  - slow cinematic push-in (Ken Burns) and scroll dolly
 * The DOM slider (slider.js) owns timing, controls and text; it emits `hs:change` with the new index.
 */
export function initSlidesGL(hero) {
    const slides = [...hero.querySelectorAll('.hs-slide')];
    if (!slides.length) return;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ antialias: false, alpha: false, powerPreference: 'high-performance' });
    } catch (e) {
        return; // no WebGL: the CSS slider keeps working on its own
    }
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    const canvas = renderer.domElement;
    canvas.className = 'hs-gl';
    hero.prepend(canvas);

    const scene = new THREE.Scene();
    const camera = new THREE.OrthographicCamera(-1, 1, 1, -1, 0, 1);
    const loader = new THREE.TextureLoader();
    const blank = new THREE.DataTexture(new Uint8Array([14, 31, 23, 255]), 1, 1);
    blank.needsUpdate = true;

    // one texture (photo or video) per slide, loaded lazily
    const tex = slides.map(() => ({ t: null, aspect: 16 / 9, loading: false }));
    const load = (i) => {
        const s = tex[i];
        if (!s || s.t || s.loading) return;
        s.loading = true;
        const v = slides[i].querySelector('video');
        const img = slides[i].querySelector('img');
        if (v) {
            v.crossOrigin = 'anonymous';
            v.muted = true;
            const ready = () => {
                s.t = new THREE.VideoTexture(v);
                s.t.colorSpace = THREE.SRGBColorSpace;
                s.aspect = (v.videoWidth / v.videoHeight) || s.aspect;
                if (i === current) setSlot('A', i);
            };
            v.readyState >= 2 ? ready() : v.addEventListener('loadeddata', ready, { once: true });
            v.preload = 'auto';
            v.play().catch(() => {});
        } else if (img) {
            loader.load(img.currentSrc || img.src, (t) => {
                t.colorSpace = THREE.SRGBColorSpace;
                t.minFilter = THREE.LinearMipmapLinearFilter;
                t.anisotropy = renderer.capabilities.getMaxAnisotropy();
                t.generateMipmaps = true;
                s.t = t;
                s.aspect = t.image.width / t.image.height;
                if (i === current) setSlot('A', i);
                if (i === next) setSlot('B', i);
            });
        }
    };

    const uniforms = {
        uA: { value: blank }, uB: { value: blank },
        uAspectA: { value: 16 / 9 }, uAspectB: { value: 16 / 9 },
        uScreen: { value: 16 / 9 },
        uProgress: { value: 0 },
        uTime: { value: 0 },
        uZoomA: { value: 1.02 }, uZoomB: { value: 1.02 },
        uPointer: { value: new THREE.Vector2() },
        uScroll: { value: 0 },
        uReady: { value: 0 },
    };

    const material = new THREE.ShaderMaterial({
        uniforms,
        vertexShader: 'varying vec2 vUv; void main(){ vUv = uv; gl_Position = vec4(position.xy, 0.0, 1.0); }',
        fragmentShader: `
            precision highp float;
            uniform sampler2D uA; uniform sampler2D uB;
            uniform float uAspectA, uAspectB, uScreen, uProgress, uTime, uZoomA, uZoomB, uScroll, uReady;
            uniform vec2 uPointer;
            varying vec2 vUv;

            float hash(vec2 p){ return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453); }
            float noise(vec2 p){ vec2 i = floor(p), f = fract(p); vec2 u = f*f*(3.0-2.0*f);
                return mix(mix(hash(i), hash(i+vec2(1,0)), u.x), mix(hash(i+vec2(0,1)), hash(i+vec2(1,1)), u.x), u.y); }
            float fbm(vec2 p){ float v = 0.0, a = 0.5; for (int i = 0; i < 5; i++){ v += a*noise(p); p *= 2.02; a *= 0.5; } return v; }

            // object-fit: cover + zoom about the centre
            vec2 cover(vec2 uv, float imgAspect, float zoom){
                vec2 s = uScreen > imgAspect ? vec2(1.0, imgAspect / uScreen) : vec2(uScreen / imgAspect, 1.0);
                return (uv - 0.5) * s / zoom + 0.5;
            }
            float lum(vec3 c){ return dot(c, vec3(0.299, 0.587, 0.114)); }

            // depth parallax on a real photo: lower in frame = nearer; bright sky = far
            vec3 sampleDepth(sampler2D t, vec2 uv){
                vec3 c0 = texture2D(t, uv).rgb;
                float sky = smoothstep(0.6, 0.95, lum(c0)) * smoothstep(0.45, 0.9, uv.y);
                float depth = clamp((1.0 - uv.y) * 0.9 - sky * 0.7, 0.0, 1.0);
                vec2 off = uPointer * vec2(0.005, 0.003) * (depth - 0.35);
                return texture2D(t, uv + off).rgb;
            }

            void main(){
                vec2 uv = vUv;
                uv.y += uScroll * 0.015; // gentle scroll dolly (kept inside the zoom margin)

                // mist wipe: noise field decides which pixels have switched to the next photo
                float n = fbm(uv * 3.0 + vec2(uTime * 0.05, 0.0));
                float p = uProgress * 1.4 - 0.2;
                float edge = smoothstep(p - 0.12, p + 0.12, n + (1.0 - uv.x) * 0.25);
                float mixAmt = 1.0 - edge;

                // displacement along the wipe front for a liquid feel
                float front = 1.0 - abs(mixAmt * 2.0 - 1.0);
                vec2 disp = vec2(n - 0.5, fbm(uv * 4.0 + 7.3) - 0.5) * 0.08 * front;

                vec2 ua = cover(uv + disp * (1.0 - mixAmt), uAspectA, uZoomA);
                vec2 ub = cover(uv - disp * mixAmt, uAspectB, uZoomB);
                vec3 a = sampleDepth(uA, clamp(ua, 0.001, 0.999));
                vec3 b = sampleDepth(uB, clamp(ub, 0.001, 0.999));
                vec3 col = mix(a, b, mixAmt);
                // soft light bloom along the mist front
                col += vec3(1.0, 0.92, 0.82) * front * 0.10;
                gl_FragColor = vec4(mix(vec3(0.055, 0.12, 0.09), col, uReady), 1.0);
                #include <colorspace_fragment>
            }`,
    });
    scene.add(new THREE.Mesh(new THREE.PlaneGeometry(2, 2), material));

    let current = 0, next = 0, transitionStart = -1, slideStart = 0;
    const DURATION = reduceMotion ? 0.01 : 1.6;

    function setSlot(slot, i) {
        const s = tex[i];
        uniforms['u' + slot].value = s.t || blank;
        uniforms['uAspect' + slot].value = s.aspect;
        if (s.t) uniforms.uReady.value = 1;
    }

    const resize = () => {
        const w = hero.clientWidth, h = hero.clientHeight;
        renderer.setSize(w, h, false);
        uniforms.uScreen.value = w / h;
    };
    resize();
    window.addEventListener('resize', resize);

    hero.addEventListener('hs:change', (e) => {
        const to = e.detail.index;
        if (to === current && transitionStart < 0) return;
        load(to);
        load((to + 1) % slides.length);
        // if a transition is mid-way, snap it to finished before starting a new one
        if (transitionStart >= 0) { current = next; setSlot('A', current); }
        next = to;
        setSlot('B', next);
        transitionStart = clock.getElapsedTime();
    });

    const pointer = new THREE.Vector2(), smooth = new THREE.Vector2();
    hero.addEventListener('pointermove', (e) => {
        const r = hero.getBoundingClientRect();
        pointer.set(((e.clientX - r.left) / r.width) * 2 - 1, -(((e.clientY - r.top) / r.height) * 2 - 1));
    }, { passive: true });

    let visible = true;
    new IntersectionObserver(([e]) => { visible = e.isIntersecting; }).observe(hero);

    const clock = new THREE.Clock();
    load(0);
    load(1 % slides.length);
    setSlot('A', 0);
    hero.classList.add('hs-gl-on');

    const tick = () => {
        requestAnimationFrame(tick);
        if (!visible || document.hidden) return;
        const t = clock.getElapsedTime();
        uniforms.uTime.value = t;
        smooth.lerp(pointer, 0.06);
        uniforms.uPointer.value.copy(smooth);
        const r = hero.getBoundingClientRect();
        uniforms.uScroll.value = Math.min(1, Math.max(0, -r.top / r.height));

        if (transitionStart >= 0) {
            const p = Math.min(1, (t - transitionStart) / DURATION);
            uniforms.uProgress.value = p * p * (3 - 2 * p);
            uniforms.uZoomB.value = reduceMotion ? 1.02 : 1.05 - 0.03 * p;
            if (p >= 1) {
                current = next;
                setSlot('A', current);
                uniforms.uZoomA.value = uniforms.uZoomB.value;
                uniforms.uProgress.value = 0;
                transitionStart = -1;
                slideStart = t;
            }
        } else if (!reduceMotion) {
            // slow push-in while a slide is on screen
            uniforms.uZoomA.value = Math.min(1.05, uniforms.uZoomA.value + 0.00004);
        }
        renderer.render(scene, camera);
    };
    tick();
}
