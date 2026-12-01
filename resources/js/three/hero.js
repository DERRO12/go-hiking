import * as THREE from 'three';

/**
 * Real-footage 3D hero: the admin's real photo or video is mapped onto a finely subdivided plane.
 * A depth map estimated from the image (sky = far, foreground = near) pushes the surface in Z,
 * so pointer movement and scrolling give true parallax on the real scenery. No drawn elements.
 *
 * <div data-hero-scene data-src="/images/photos/hero.jpg" data-type="image|video" data-poster="..."></div>
 */
export function initHero(container) {
    const src = container.dataset.src;
    if (!src) return;
    const isVideo = container.dataset.type === 'video';
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });
    } catch (e) {
        return;
    }
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.75));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    container.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(40, 1, 0.1, 100);
    camera.position.set(0, 0, 6);

    let texture, aspect = 16 / 9, video;
    const uniforms = {
        uMap: { value: null },
        uDepthAmt: { value: 0.55 },
        uPointer: { value: new THREE.Vector2() },
        uTime: { value: 0 },
        uFade: { value: 0 },
    };

    const material = new THREE.ShaderMaterial({
        uniforms,
        vertexShader: `
            uniform sampler2D uMap; uniform float uDepthAmt; uniform vec2 uPointer; uniform float uTime;
            varying vec2 vUv; varying float vDepth;
            float lum(vec3 c){ return dot(c, vec3(0.299, 0.587, 0.114)); }
            void main(){
                vUv = uv;
                // depth heuristic for landscape photos: lower in frame = nearer, very bright/blue sky = far
                vec3 c = texture2D(uMap, uv).rgb;
                float sky = smoothstep(0.55, 0.95, lum(c)) * smoothstep(0.35, 0.8, uv.y);
                float near = 1.0 - uv.y;
                float depth = clamp(near * 0.9 - sky * 0.6, 0.0, 1.0);
                vDepth = depth;
                vec3 p = position;
                p.z += depth * uDepthAmt;
                // gentle breathing so even a still photo feels alive
                p.z += sin(uTime * 0.35 + uv.x * 3.0) * 0.015 * depth;
                gl_Position = projectionMatrix * modelViewMatrix * vec4(p, 1.0);
            }`,
        fragmentShader: `
            uniform sampler2D uMap; uniform float uFade; varying vec2 vUv; varying float vDepth;
            void main(){
                vec3 col = texture2D(uMap, vUv).rgb;
                gl_FragColor = vec4(col * uFade, 1.0);
                #include <colorspace_fragment>
            }`,
    });

    const geo = new THREE.PlaneGeometry(1, 1, 220, 130);
    const mesh = new THREE.Mesh(geo, material);
    scene.add(mesh);

    const fit = () => {
        const w = container.clientWidth, h = container.clientHeight;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        // scale plane to cover the viewport at z=0 with a margin for parallax
        const vh = 2 * Math.tan(THREE.MathUtils.degToRad(camera.fov / 2)) * camera.position.z;
        const vw = vh * camera.aspect;
        const scale = Math.max(vw / aspect, vh) * 1.14;
        mesh.scale.set(scale * aspect, scale, 1);
    };

    const start = () => {
        uniforms.uMap.value = texture;
        fit();
        container.classList.add('is-ready');
    };

    if (isVideo) {
        video = document.createElement('video');
        Object.assign(video, { src, muted: true, loop: true, playsInline: true, autoplay: true, crossOrigin: 'anonymous' });
        if (container.dataset.poster) video.poster = container.dataset.poster;
        video.addEventListener('loadeddata', () => {
            aspect = video.videoWidth / video.videoHeight || aspect;
            texture = new THREE.VideoTexture(video);
            texture.colorSpace = THREE.SRGBColorSpace;
            uniforms.uDepthAmt.value = 0.35;
            start();
        }, { once: true });
        video.play().catch(() => {});
    } else {
        new THREE.TextureLoader().load(src, (t) => {
            t.colorSpace = THREE.SRGBColorSpace;
            t.anisotropy = renderer.capabilities.getMaxAnisotropy();
            aspect = t.image.width / t.image.height;
            texture = t;
            start();
        });
    }

    const pointer = new THREE.Vector2(), smooth = new THREE.Vector2();
    window.addEventListener('pointermove', (e) => pointer.set((e.clientX / innerWidth) * 2 - 1, (e.clientY / innerHeight) * 2 - 1), { passive: true });
    let scrollP = 0;
    window.addEventListener('scroll', () => {
        const r = container.getBoundingClientRect();
        scrollP = Math.min(1, Math.max(0, -r.top / Math.max(1, r.height)));
    }, { passive: true });
    window.addEventListener('resize', fit);

    let visible = true;
    new IntersectionObserver(([e]) => { visible = e.isIntersecting; if (video) visible ? video.play().catch(() => {}) : video.pause(); }).observe(container);

    const clock = new THREE.Clock();
    const tick = () => {
        requestAnimationFrame(tick);
        if (!visible || !texture) return;
        const t = clock.getElapsedTime();
        uniforms.uTime.value = reduceMotion ? 0 : t;
        uniforms.uFade.value = Math.min(1, uniforms.uFade.value + 0.02);
        smooth.lerp(pointer, 0.05);
        const intro = reduceMotion ? 0 : Math.max(0, 1 - t / 3.5);
        camera.position.x = smooth.x * 0.28;
        camera.position.y = -smooth.y * 0.16;
        camera.position.z = 6 - scrollP * 1.1 + intro * 0.9;
        camera.lookAt(smooth.x * 0.05, -smooth.y * 0.03, 0);
        renderer.render(scene, camera);
    };
    tick();
}
