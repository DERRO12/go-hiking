import{E as e,S as t,_ as n,b as r,d as i,f as a,g as o,r as s,t as c,w as l,x as u,y as d}from"./three.module-De8cQ7GA.js";function f(f){let p=f.dataset.src;if(!p)return;let m=f.dataset.type===`video`,h=window.matchMedia(`(prefers-reduced-motion: reduce)`).matches,g;try{g=new c({antialias:!0,alpha:!1})}catch{return}g.setPixelRatio(Math.min(window.devicePixelRatio,1.75)),g.outputColorSpace=d,f.appendChild(g.domElement);let _=new r,v=new o(40,1,.1,100);v.position.set(0,0,6);let y,b=16/9,x,S={uMap:{value:null},uDepthAmt:{value:.55},uPointer:{value:new l},uTime:{value:0},uFade:{value:0}},C=new u({uniforms:S,vertexShader:`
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
            }`,fragmentShader:`
            uniform sampler2D uMap; uniform float uFade; varying vec2 vUv; varying float vDepth;
            void main(){
                vec3 col = texture2D(uMap, vUv).rgb;
                gl_FragColor = vec4(col * uFade, 1.0);
                #include <colorspace_fragment>
            }`}),w=new n(1,1,220,130),T=new a(w,C);_.add(T);let E=()=>{let e=f.clientWidth,t=f.clientHeight;g.setSize(e,t,!1),v.aspect=e/t,v.updateProjectionMatrix();let n=2*Math.tan(i.degToRad(v.fov/2))*v.position.z,r=n*v.aspect,a=Math.max(r/b,n)*1.14;T.scale.set(a*b,a,1)},D=()=>{S.uMap.value=y,E(),f.classList.add(`is-ready`)};m?(x=document.createElement(`video`),Object.assign(x,{src:p,muted:!0,loop:!0,playsInline:!0,autoplay:!0,crossOrigin:`anonymous`}),f.dataset.poster&&(x.poster=f.dataset.poster),x.addEventListener(`loadeddata`,()=>{b=x.videoWidth/x.videoHeight||b,y=new e(x),y.colorSpace=d,S.uDepthAmt.value=.35,D()},{once:!0}),x.play().catch(()=>{})):new t().load(p,e=>{e.colorSpace=d,e.anisotropy=g.capabilities.getMaxAnisotropy(),b=e.image.width/e.image.height,y=e,D()});let O=new l,k=new l;window.addEventListener(`pointermove`,e=>O.set(e.clientX/innerWidth*2-1,e.clientY/innerHeight*2-1),{passive:!0});let A=0;window.addEventListener(`scroll`,()=>{let e=f.getBoundingClientRect();A=Math.min(1,Math.max(0,-e.top/Math.max(1,e.height)))},{passive:!0}),window.addEventListener(`resize`,E);let j=!0;new IntersectionObserver(([e])=>{j=e.isIntersecting,x&&(j?x.play().catch(()=>{}):x.pause())}).observe(f);let M=new s,N=()=>{if(requestAnimationFrame(N),!j||!y)return;let e=M.getElapsedTime();S.uTime.value=h?0:e,S.uFade.value=Math.min(1,S.uFade.value+.02),k.lerp(O,.05);let t=h?0:Math.max(0,1-e/3.5);v.position.x=k.x*.28,v.position.y=-k.y*.16,v.position.z=6-A*1.1+t*.9,v.lookAt(k.x*.05,-k.y*.03,0),g.render(_,v)};N()}export{f as initHero};