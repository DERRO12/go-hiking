import * as THREE from 'three';
import { createNoise2D, fbm, ridged, hashString, mulberry32 } from './noise';

/**
 * Topographic trail map: contour-line terrain generated from a seed (trip slug),
 * a glowing route that draws itself to the summit, and a slow orbit.
 * Usage: <div data-trailmap data-seed="rwenzori" data-label="Margherita Peak"></div>
 */
export function initTrailMap(el) {
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    } catch (e) {
        return;
    }
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const seed = hashString(el.dataset.seed || 'go-hiking');
    const rand = mulberry32(seed);
    const noise = createNoise2D(seed);
    const dark = el.dataset.theme !== 'light';

    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.75));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    el.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 500);

    const SIZE = 100, SEG = 180;
    const peakX = (rand() - 0.5) * 30, peakZ = (rand() - 0.5) * 30;
    const heightAt = (x, z) => {
        const d = Math.hypot(x - peakX, z - peakZ);
        const massif = Math.exp(-(d * d) / (2 * 26 * 26));
        const r = ridged(noise, x * 0.025 + 10, z * 0.025, 5);
        const n = fbm(noise, x * 0.06, z * 0.06, 4);
        return massif * 26 + r * 9 * (0.4 + massif) + n * 3;
    };

    const geo = new THREE.PlaneGeometry(SIZE, SIZE, SEG, SEG);
    geo.rotateX(-Math.PI / 2);
    const pa = geo.attributes.position;
    let maxH = 0, peak = new THREE.Vector3();
    for (let i = 0; i < pa.count; i++) {
        const x = pa.getX(i), z = pa.getZ(i);
        const edge = Math.min(1, (SIZE / 2 - Math.max(Math.abs(x), Math.abs(z))) / 8);
        const h = heightAt(x, z) * Math.max(0, edge);
        pa.setY(i, h);
        if (h > maxH) { maxH = h; peak.set(x, h, z); }
    }
    geo.computeVertexNormals();

    const mat = new THREE.ShaderMaterial({
        transparent: true,
        extensions: { derivatives: true },
        uniforms: {
            uMax: { value: maxH },
            uStep: { value: 1.6 },
            uReveal: { value: reduceMotion ? 1 : 0 },
            uLow: { value: new THREE.Color(dark ? '#16301f' : '#dfe6d6') },
            uHigh: { value: new THREE.Color(dark ? '#5d7a58' : '#a9b99a') },
            uLine: { value: new THREE.Color(dark ? '#cfe0b8' : '#2f4d2c') },
            uLight: { value: new THREE.Vector3(-0.5, 0.8, 0.3).normalize() },
        },
        vertexShader: `varying float vH; varying vec3 vN; varying vec2 vXZ;
            void main(){ vH = position.y; vN = normal; vXZ = position.xz; gl_Position = projectionMatrix * modelViewMatrix * vec4(position,1.0); }`,
        fragmentShader: `uniform float uMax; uniform float uStep; uniform float uReveal; uniform vec3 uLow; uniform vec3 uHigh; uniform vec3 uLine; uniform vec3 uLight;
            varying float vH; varying vec3 vN; varying vec2 vXZ;
            void main(){
                float t = clamp(vH / uMax, 0.0, 1.0);
                vec3 base = mix(uLow, uHigh, t);
                float diff = clamp(dot(normalize(vN), uLight), 0.0, 1.0);
                base *= 0.55 + diff * 0.65;
                float f = vH / uStep;
                float w = fwidth(f);
                float line = 1.0 - smoothstep(0.0, w * 1.4, abs(fract(f - 0.5) - 0.5));
                float major = 1.0 - smoothstep(0.0, w * 1.8, abs(fract(f / 5.0 - 0.5) - 0.5) * 5.0);
                vec3 col = mix(base, uLine, line * 0.32 + major * 0.38);
                float r = length(vXZ) / 50.0;
                float alpha = smoothstep(1.0, 0.8, r) * smoothstep(uReveal * 1.25, uReveal * 1.25 - 0.08, r);
                gl_FragColor = vec4(col, alpha);
            }`,
    });
    // Real-photo mode: drape the trip's actual photograph over the relief instead of drawn contours.
    let terrainMat = mat;
    const photoSrc = el.dataset.photoSrc;
    if (photoSrc) {
        terrainMat = new THREE.MeshStandardMaterial({ roughness: 0.95, metalness: 0, transparent: true, opacity: 0 });
        new THREE.TextureLoader().load(photoSrc, (t) => {
            t.colorSpace = THREE.SRGBColorSpace;
            terrainMat.map = t;
            terrainMat.needsUpdate = true;
        });
        scene.add(new THREE.HemisphereLight('#ffffff', '#3a4a3a', 1.6));
        const sunL = new THREE.DirectionalLight('#fff3e0', 1.8);
        sunL.position.set(-40, 60, 30);
        scene.add(sunL);
    }
    const terrain = new THREE.Mesh(geo, terrainMat);
    scene.add(terrain);

    // route: from a trailhead on the edge, wandering up to the summit
    const startAngle = rand() * Math.PI * 2;
    const start = new THREE.Vector3(Math.cos(startAngle) * 38, 0, Math.sin(startAngle) * 38);
    const pts = [];
    const N = 9;
    for (let i = 0; i <= N; i++) {
        const k = i / N;
        const x = THREE.MathUtils.lerp(start.x, peak.x, k) + Math.sin(k * Math.PI * 2.5 + seed) * 7 * (1 - k);
        const z = THREE.MathUtils.lerp(start.z, peak.z, k) + Math.cos(k * Math.PI * 2 + seed) * 7 * (1 - k);
        pts.push(new THREE.Vector3(x, 0, z));
    }
    const curve2 = new THREE.CatmullRomCurve3(pts);
    const dense = curve2.getPoints(220).map((v) => {
        const edge = Math.min(1, (SIZE / 2 - Math.max(Math.abs(v.x), Math.abs(v.z))) / 8);
        return new THREE.Vector3(v.x, heightAt(v.x, v.z) * Math.max(0, edge) + 0.45, v.z);
    });
    const route = new THREE.CatmullRomCurve3(dense);
    const tube = new THREE.TubeGeometry(route, 400, 0.32, 6, false);
    const routeMat = new THREE.ShaderMaterial({
        transparent: true,
        uniforms: { uProgress: { value: reduceMotion ? 1 : 0 }, uTime: { value: 0 } },
        vertexShader: `varying vec2 vUv; void main(){ vUv = uv; gl_Position = projectionMatrix * modelViewMatrix * vec4(position,1.0); }`,
        fragmentShader: `uniform float uProgress; uniform float uTime; varying vec2 vUv;
            void main(){
                if (vUv.x > uProgress) discard;
                float dash = step(0.45, fract(vUv.x * 60.0 - uTime * 0.6));
                vec3 c = mix(vec3(0.88, 0.48, 0.18), vec3(1.0, 0.75, 0.42), dash);
                gl_FragColor = vec4(c, 1.0);
            }`,
    });
    scene.add(new THREE.Mesh(tube, routeMat));

    // markers
    const pinMat = new THREE.MeshBasicMaterial({ color: '#f2efe6' });
    const startPin = new THREE.Mesh(new THREE.CylinderGeometry(0.7, 0.7, 0.3, 24), pinMat);
    startPin.position.copy(dense[0]);
    scene.add(startPin);
    const summit = new THREE.Group();
    const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 4, 6), pinMat);
    pole.position.y = 2;
    const flag = new THREE.Mesh(new THREE.PlaneGeometry(1.8, 1.1), new THREE.MeshBasicMaterial({ color: '#e07a2f', side: THREE.DoubleSide }));
    flag.position.set(0.9, 3.4, 0);
    summit.add(pole, flag);
    summit.position.copy(dense[dense.length - 1]);
    summit.scale.setScalar(0.001);
    scene.add(summit);
    const ring = new THREE.Mesh(new THREE.RingGeometry(1, 1.25, 40), new THREE.MeshBasicMaterial({ color: '#e07a2f', transparent: true, side: THREE.DoubleSide }));
    ring.rotation.x = -Math.PI / 2;
    ring.position.copy(dense[dense.length - 1]).add(new THREE.Vector3(0, 0.1, 0));
    scene.add(ring);

    // label overlays positioned in screen space
    const label = el.querySelector('[data-trailmap-label]');

    const resize = () => {
        const w = el.clientWidth, h = el.clientHeight;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    };
    resize();
    window.addEventListener('resize', resize);

    let started = reduceMotion, visible = false;
    new IntersectionObserver(([e]) => { visible = e.isIntersecting; if (visible) started = true; }, { threshold: 0.25 }).observe(el);

    let dragging = false, lastX = 0, userAngle = 0;
    el.addEventListener('pointerdown', (e) => { dragging = true; lastX = e.clientX; el.setPointerCapture(e.pointerId); });
    el.addEventListener('pointermove', (e) => { if (dragging) { userAngle += (e.clientX - lastX) * 0.006; lastX = e.clientX; } });
    el.addEventListener('pointerup', () => { dragging = false; });

    const clock = new THREE.Clock();
    let progress = 0, startT = null;
    const v = new THREE.Vector3();
    const tick = () => {
        requestAnimationFrame(tick);
        if (!visible) return;
        const dt = Math.min(clock.getDelta(), 0.05);
        const t = clock.elapsedTime;
        if (started && startT === null) startT = t;
        if (started) progress = Math.min(1, (t - startT) * 0.36);
        const e = 1 - Math.pow(1 - progress, 3);
        mat.uniforms.uReveal.value = Math.min(1, e * 1.4);
        if (terrainMat !== mat) terrainMat.opacity = terrainMat.map ? Math.min(1, e * 1.6) : 0;
        routeMat.uniforms.uProgress.value = reduceMotion ? 1 : Math.max(0, (e - 0.25) / 0.75);
        routeMat.uniforms.uTime.value = t;
        const sc = Math.max(0.001, Math.min(1, (progress - 0.85) / 0.15));
        summit.scale.setScalar(sc);
        flag.rotation.y = Math.sin(t * 3) * 0.25;
        const pulse = (t * 0.6) % 1;
        ring.scale.setScalar(1 + pulse * 3);
        ring.material.opacity = (1 - pulse) * sc;

        const ang = (reduceMotion ? 0.6 : t * 0.06) + userAngle + startAngle;
        const dist = 150 - e * 22;
        camera.position.set(Math.cos(ang) * dist, 96 - e * 14, Math.sin(ang) * dist);
        camera.lookAt(0, 6, 0);

        if (label) {
            v.copy(summit.position).add(new THREE.Vector3(0, 5, 0)).project(camera);
            label.style.transform = `translate(${(v.x * 0.5 + 0.5) * el.clientWidth}px, ${(-v.y * 0.5 + 0.5) * el.clientHeight}px) translate(-50%, -100%)`;
            label.style.opacity = sc;
        }
        renderer.render(scene, camera);
    };
    tick();
}
