import{E as e,S as t,_ as n,b as r,f as i,h as a,o,r as s,t as c,u as l,w as u,x as d,y as f}from"./three.module-DDMCpJuY.js";function p(p){let m=[...p.querySelectorAll(`.hs-slide`)];if(!m.length)return;let h=window.matchMedia(`(prefers-reduced-motion: reduce)`).matches,g;try{g=new c({antialias:!1,alpha:!1,powerPreference:`high-performance`})}catch{return}g.setPixelRatio(Math.min(window.devicePixelRatio,2)),g.outputColorSpace=f;let _=g.domElement;_.className=`hs-gl`,p.prepend(_);let v=new r,y=new a(-1,1,1,-1,0,1),b=new t,x=new o(new Uint8Array([14,31,23,255]),1,1);x.needsUpdate=!0;let S=m.map(()=>({t:null,aspect:16/9,loading:!1})),C=t=>{let n=S[t];if(!n||n.t||n.loading)return;n.loading=!0;let r=m[t].querySelector(`video`),i=m[t].querySelector(`img`);if(r){r.crossOrigin=`anonymous`,r.muted=!0;let i=()=>{n.t=new e(r),n.t.colorSpace=f,n.aspect=r.videoWidth/r.videoHeight||n.aspect,t===E&&A(`A`,t)};r.readyState>=2?i():r.addEventListener(`loadeddata`,i,{once:!0}),r.preload=`auto`,r.play().catch(()=>{})}else i&&b.load(i.currentSrc||i.src,e=>{e.colorSpace=f,e.minFilter=l,e.anisotropy=g.capabilities.getMaxAnisotropy(),e.generateMipmaps=!0,n.t=e,n.aspect=e.image.width/e.image.height,t===E&&A(`A`,t),t===D&&A(`B`,t)})},w={uA:{value:x},uB:{value:x},uAspectA:{value:16/9},uAspectB:{value:16/9},uScreen:{value:16/9},uProgress:{value:0},uTime:{value:0},uZoomA:{value:1.02},uZoomB:{value:1.02},uPointer:{value:new u},uScroll:{value:0},uReady:{value:0}},T=new d({uniforms:w,vertexShader:`varying vec2 vUv; void main(){ vUv = uv; gl_Position = vec4(position.xy, 0.0, 1.0); }`,fragmentShader:`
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
            }`});v.add(new i(new n(2,2),T));let E=0,D=0,O=-1,k=h?.01:1.6;function A(e,t){let n=S[t];w[`u`+e].value=n.t||x,w[`uAspect`+e].value=n.aspect,n.t&&(w.uReady.value=1)}let j=()=>{let e=p.clientWidth,t=p.clientHeight;g.setSize(e,t,!1),w.uScreen.value=e/t};j(),window.addEventListener(`resize`,j),p.addEventListener(`hs:change`,e=>{let t=e.detail.index;t===E&&O<0||(C(t),C((t+1)%m.length),O>=0&&(E=D,A(`A`,E)),D=t,A(`B`,D),O=F.getElapsedTime())});let M=new u,N=new u;p.addEventListener(`pointermove`,e=>{let t=p.getBoundingClientRect();M.set((e.clientX-t.left)/t.width*2-1,-((e.clientY-t.top)/t.height*2-1))},{passive:!0});let P=!0;new IntersectionObserver(([e])=>{P=e.isIntersecting}).observe(p);let F=new s;C(0),C(1%m.length),A(`A`,0),p.classList.add(`hs-gl-on`);let I=()=>{if(requestAnimationFrame(I),!P||document.hidden)return;let e=F.getElapsedTime();w.uTime.value=e,N.lerp(M,.06),w.uPointer.value.copy(N);let t=p.getBoundingClientRect();if(w.uScroll.value=Math.min(1,Math.max(0,-t.top/t.height)),O>=0){let t=Math.min(1,(e-O)/k);w.uProgress.value=t*t*(3-2*t),w.uZoomB.value=h?1.02:1.05-.03*t,t>=1&&(E=D,A(`A`,E),w.uZoomA.value=w.uZoomB.value,w.uProgress.value=0,O=-1)}else h||(w.uZoomA.value=Math.min(1.05,w.uZoomA.value+4e-5));g.render(v,y)};I()}export{p as initSlidesGL};