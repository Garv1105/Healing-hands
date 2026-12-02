// Kinetic wave background: plain WebGL2 port of WaveBackground in design/ai-studio/src/components/KineticWave.tsx
// (light theme, "etched ivory": two layers of strands, page scroll morphs them). Plan Task 8.
// Starts on first interaction, pauses in hidden tabs, draws one still frame under prefers-reduced-motion,
// and stays away (ivory background only) when WebGL2 is unavailable.
(() => {
  const SIMPLEX = 'vec3 mod289(vec3 x){return x-floor(x*(1./289.))*289.;}vec4 mod289(vec4 x){return x-floor(x*(1./289.))*289.;}vec4 permute(vec4 x){return mod289(((x*34.)+1.)*x);}vec4 taylorInvSqrt(vec4 r){return 1.79284291400159-.85373472095314*r;}float snoise(vec3 v){const vec2 C=vec2(1./6.,1./3.);const vec4 D=vec4(0.,.5,1.,2.);vec3 i=floor(v+dot(v,C.yyy));vec3 x0=v-i+dot(i,C.xxx);vec3 g=step(x0.yzx,x0.xyz);vec3 l=1.-g;vec3 i1=min(g.xyz,l.zxy);vec3 i2=max(g.xyz,l.zxy);vec3 x1=x0-i1+C.xxx;vec3 x2=x0-i2+C.yyy;vec3 x3=x0-D.yyy;i=mod289(i);vec4 p=permute(permute(permute(i.z+vec4(0.,i1.z,i2.z,1.))+i.y+vec4(0.,i1.y,i2.y,1.))+i.x+vec4(0.,i1.x,i2.x,1.));float n_=.142857142857;vec3 ns=n_*D.wyz-D.xzx;vec4 j=p-49.*floor(p*ns.z*ns.z);vec4 x_=floor(j*ns.z);vec4 y_=floor(j-7.*x_);vec4 x=x_*ns.x+ns.yyyy;vec4 y=y_*ns.x+ns.yyyy;vec4 h=1.-abs(x)-abs(y);vec4 b0=vec4(x.xy,y.xy);vec4 b1=vec4(x.zw,y.zw);vec4 s0=floor(b0)*2.+1.;vec4 s1=floor(b1)*2.+1.;vec4 sh=-step(h,vec4(0.));vec4 a0=b0.xzyw+s0.xzyw*sh.xxyy;vec4 a1=b1.xzyw+s1.xzyw*sh.zzww;vec3 p0=vec3(a0.xy,h.x);vec3 p1=vec3(a0.zw,h.y);vec3 p2=vec3(a1.xy,h.z);vec3 p3=vec3(a1.zw,h.w);vec4 norm=taylorInvSqrt(vec4(dot(p0,p0),dot(p1,p1),dot(p2,p2),dot(p3,p3)));p0*=norm.x;p1*=norm.y;p2*=norm.z;p3*=norm.w;vec4 m=max(.6-vec4(dot(x0,x0),dot(x1,x1),dot(x2,x2),dot(x3,x3)),0.);m=m*m;return 42.*dot(m*m,vec4(dot(p0,x0),dot(p1,x1),dot(p2,x2),dot(p3,x3)));}';
  const VERT = `#version 300 es
uniform float uTime,uScroll,uSeed;uniform mat4 uMVP;in vec3 position;in vec2 uv;out vec2 vUv;out float vGlow;${SIMPLEX}
void main(){vUv=uv;vec3 p=position;float t=uTime*0.06+uSeed;float waist=mix(0.16,1.0,smoothstep(0.0,4.5,abs(p.x)));float amp=0.55+uScroll*0.8;
float n1=snoise(vec3(p.x*0.30,p.y*0.5,t));float n2=snoise(vec3(p.x*0.85+7.0,p.y*1.6,t*1.8));
p.y=p.y*waist+(n1*amp+n2*0.18*(1.0+uScroll))*waist;p.z=snoise(vec3(p.x*0.22+3.0,p.y*0.4,t))*(0.6+uScroll*0.9);
float a=p.x*0.12*uScroll+sin(t)*0.3;p.yz=mat2(cos(a),-sin(a),sin(a),cos(a))*p.yz;
vGlow=1.0-smoothstep(0.0,6.0,abs(p.x));gl_Position=uMVP*vec4(p,1.0);}`;
  const FRAG = `#version 300 es
precision highp float;uniform vec3 uColor;uniform float uLines,uOpacity,uBright,uScroll;in vec2 vUv;in float vGlow;out vec4 o;
void main(){float v=vUv.y*uLines;float d=abs(fract(v)-0.5);float w=fwidth(v);float core=1.0-smoothstep(0.0,w*1.2,d);
float sid=floor(v);float vary=0.6+0.4*fract(sin(sid*12.9898+4.1)*43758.5453);float edge=smoothstep(0.0,0.15,vUv.x)*smoothstep(1.0,0.85,vUv.x);
float a=core*vary*edge*(0.1+0.9*vGlow)*uOpacity*uBright*(1.0-0.45*smoothstep(0.08,0.35,uScroll));o=vec4(uColor,a);}`;
  // [seed, z, lines, opacity, colour] as in WaveScene (light theme: wave #B4C4DE, back #DCE4F2, brightness 0.17)
  const LAYERS = [[11, -1.6, 30, 0.35, [0xdc, 0xe4, 0xf2]], [0, 0, 46, 1, [0xb4, 0xc4, 0xde]]];

  function start() {
    const canvas = document.createElement('canvas');
    canvas.setAttribute('aria-hidden', 'true');
    canvas.style.cssText = 'position:fixed;inset:0;width:100vw;height:100vh;z-index:-1;pointer-events:none';
    const gl = canvas.getContext('webgl2', { alpha: true, antialias: true, premultipliedAlpha: false });
    if (!gl) return;
    const sh = (type, src) => { const s = gl.createShader(type); gl.shaderSource(s, src); gl.compileShader(s); return s; };
    const prog = gl.createProgram();
    gl.attachShader(prog, sh(gl.VERTEX_SHADER, VERT));
    gl.attachShader(prog, sh(gl.FRAGMENT_SHADER, FRAG));
    gl.linkProgram(prog);
    if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) return;
    gl.useProgram(prog);

    // plane 14 × 3 like the draft; fewer segments on small screens (still smooth at that size)
    const big = matchMedia('(min-width: 1024px)').matches;
    const SX = big ? 640 : 320, SY = big ? 96 : 48;
    const pos = new Float32Array((SX + 1) * (SY + 1) * 3), uv = new Float32Array((SX + 1) * (SY + 1) * 2);
    for (let y = 0, k = 0; y <= SY; y++) for (let x = 0; x <= SX; x++, k++) {
      pos.set([(x / SX - 0.5) * 14, (0.5 - y / SY) * 3, 0], k * 3);
      uv.set([x / SX, 1 - y / SY], k * 2);
    }
    const idx = new Uint32Array(SX * SY * 6);
    for (let y = 0, k = 0; y < SY; y++) for (let x = 0; x < SX; x++) {
      const a = y * (SX + 1) + x, b = a + SX + 1;
      idx.set([a, b, a + 1, b, b + 1, a + 1], k); k += 6;
    }
    const buf = (data, name, size) => {
      gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer()); gl.bufferData(gl.ARRAY_BUFFER, data, gl.STATIC_DRAW);
      const loc = gl.getAttribLocation(prog, name); gl.enableVertexAttribArray(loc); gl.vertexAttribPointer(loc, size, gl.FLOAT, false, 0, 0);
    };
    buf(pos, 'position', 3); buf(uv, 'uv', 2);
    gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, gl.createBuffer()); gl.bufferData(gl.ELEMENT_ARRAY_BUFFER, idx, gl.STATIC_DRAW);
    const U = Object.fromEntries(['uTime', 'uScroll', 'uSeed', 'uMVP', 'uColor', 'uLines', 'uOpacity', 'uBright'].map((n) => [n, gl.getUniformLocation(prog, n)]));
    gl.enable(gl.BLEND); gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
    gl.uniform1f(U.uBright, 0.17);

    // camera like the draft: fov 45°, at z = 6; each layer is rotated -0.18 rad around z and pushed to its z
    let proj;
    const mvp = (z) => {
      const c = Math.cos(-0.18), s = Math.sin(-0.18), tz = z - 6; // model (rotZ, translate z) then view (translate -6)
      const mv = [c, s, 0, 0, -s, c, 0, 0, 0, 0, 1, 0, 0, 0, tz, 1];
      const o = new Float32Array(16);
      for (let i = 0; i < 4; i++) for (let j = 0; j < 4; j++) { let v = 0; for (let k = 0; k < 4; k++) v += proj[k * 4 + j] * mv[i * 4 + k]; o[i * 4 + j] = v; }
      return o;
    };
    const resize = () => {
      const dpr = Math.min(devicePixelRatio || 1, big ? 1.5 : 1);
      canvas.width = Math.round(innerWidth * dpr); canvas.height = Math.round(innerHeight * dpr);
      gl.viewport(0, 0, canvas.width, canvas.height);
      const f = 1 / Math.tan((45 * Math.PI) / 360), asp = canvas.width / canvas.height, n = 0.1, fa = 100;
      proj = [f / asp, 0, 0, 0, 0, f, 0, 0, 0, 0, (fa + n) / (n - fa), -1, 0, 0, (2 * fa * n) / (n - fa), 0];
    };
    resize();
    addEventListener('resize', resize);

    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const target = () => { const m = document.documentElement.scrollHeight - innerHeight; return m > 0 ? Math.min(1, scrollY / m) : 0; };
    let time = 0, scroll = target(), last = performance.now(), raf = 0;
    const draw = () => {
      gl.clearColor(0, 0, 0, 0); gl.clear(gl.COLOR_BUFFER_BIT);
      gl.uniform1f(U.uTime, time); gl.uniform1f(U.uScroll, scroll);
      for (const [seed, z, lines, opacity, rgb] of LAYERS) {
        gl.uniform1f(U.uSeed, seed); gl.uniform1f(U.uLines, lines); gl.uniform1f(U.uOpacity, opacity);
        gl.uniform3f(U.uColor, rgb[0] / 255, rgb[1] / 255, rgb[2] / 255);
        gl.uniformMatrix4fv(U.uMVP, false, mvp(z));
        gl.drawElements(gl.TRIANGLES, idx.length, gl.UNSIGNED_INT, 0);
      }
    };
    // Speed (2 Dec 2026): ~30 fps (the strands move slowly; half the GPU work) and paused while a full-screen
    // section marked [data-wave-off] covers it (the wave is invisible there).
    let paused = false, drawn = 0;
    const cover = new Set();
    const io = new IntersectionObserver((es) => { es.forEach((e) => (e.isIntersecting ? cover.add(e.target) : cover.delete(e.target))); paused = cover.size > 0; }, { rootMargin: '-35% 0px -35% 0px' });
    document.querySelectorAll('[data-wave-off]').forEach((el) => io.observe(el));
    const frame = (now) => {
      raf = requestAnimationFrame(frame);
      if (paused || now - drawn < 32) return;
      drawn = now;
      const dt = Math.min((now - last) / 1000, 0.1); last = now;
      time += dt;
      scroll += (target() - scroll) * Math.min(1, dt / 1.5 * 4); // ~1.5 s of easing, like the draft's scrub
      draw();
    };
    document.body.prepend(canvas);
    if (reduced || !big) { draw(); addEventListener('resize', draw); return; } // phones: one still frame, no animation loop
    raf = requestAnimationFrame(frame);
    document.addEventListener('visibilitychange', () => {
      cancelAnimationFrame(raf);
      if (!document.hidden) { last = performance.now(); raf = requestAnimationFrame(frame); }
    });
  }

  // Starts on the visitor's first scroll, touch, mouse move or key press: the page is fully usable first, and a
  // visitor who never interacts never pays for the GPU work (also keeps it out of the load-time measurement).
  const events = ['scroll', 'pointermove', 'touchstart', 'keydown', 'wheel'];
  const go = () => { events.forEach((e) => removeEventListener(e, go)); requestAnimationFrame(start); };
  events.forEach((e) => addEventListener(e, go, { once: true, passive: true }));
})();
