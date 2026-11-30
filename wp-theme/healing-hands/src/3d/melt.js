// "Your first visit" liquid melt: the draft ProcessRipple.tsx shader, vanilla three.js. Desktop only, loaded by
// assets/js/main.js as the section nears. Lays a canvas over the CSS crossfade photos (under the scrim); main.js's
// scroll scrub calls root.hhMelt(t) with its timeline time (0 → 2.5): melt 1→2 at 0.4–1.15, 2→3 at 1.5–2.25.
import * as THREE from 'three';

const frag = /* glsl */ `
uniform sampler2D tex1, tex2, tex3, dispMap;
uniform vec2 size1, size2, size3, uRes;
uniform float uProgress, uStrength;
varying vec2 vUv;
vec2 cover(vec2 uv, vec2 img, float zoom) {
  float s = uRes.x / uRes.y, i = img.x / img.y;
  vec2 scale = s > i ? vec2(1.0, i / s) : vec2(s / i, 1.0);
  return (uv - 0.5) * scale / zoom + 0.5;
}
vec4 melt(sampler2D a, vec2 sa, sampler2D b, vec2 sb, float p) {
  float d = texture2D(dispMap, vUv).r;
  float m = smoothstep(0.0, 1.0, clamp(p * 1.8 - 0.4 + (d - 0.5) * 0.8, 0.0, 1.0));
  vec2 push = (vec2(d, 1.0 - d) - 0.5) * uStrength;
  vec4 A = texture2D(a, cover(vUv + push * m, sa, 1.04 + 0.05 * p));
  vec4 B = texture2D(b, cover(vUv - push * (1.0 - m), sb, 0.99 + 0.05 * p));
  return mix(A, B, m);
}
void main() {
  float p = clamp(uProgress, 0.0, 2.0);
  gl_FragColor = p < 1.0 ? melt(tex1, size1, tex2, size2, p) : melt(tex2, size2, tex3, size3, p - 1.0);
  #include <colorspace_fragment>
}`;

const sineInOut = (x) => -(Math.cos(Math.PI * x) - 1) / 2;
const clamp = (v) => Math.min(1, Math.max(0, v));

export default async function mount(root) {
  const visual = root.querySelector('[data-visual]');
  const imgs = [...root.querySelectorAll('[data-ripple-img]')];
  const loader = new THREE.TextureLoader();
  const [t1, t2, t3, disp] = await Promise.all([
    ...imgs.map((i) => loader.loadAsync(i.currentSrc || i.src)),
    loader.loadAsync(new URL('../../3d/displacement.jpg', import.meta.url).href),
  ]);
  [t1, t2, t3].forEach((t) => { t.colorSpace = THREE.SRGBColorSpace; });
  disp.wrapS = disp.wrapT = THREE.RepeatWrapping;
  const dims = (t) => new THREE.Vector2(t.image.width, t.image.height);

  const renderer = new THREE.WebGLRenderer({ antialias: false, alpha: false });
  renderer.setPixelRatio(Math.min(devicePixelRatio, 1.5));
  const canvas = renderer.domElement;
  canvas.className = 'absolute inset-0 h-full w-full';
  const uniforms = {
    tex1: { value: t1 }, tex2: { value: t2 }, tex3: { value: t3 }, dispMap: { value: disp },
    size1: { value: dims(t1) }, size2: { value: dims(t2) }, size3: { value: dims(t3) },
    uRes: { value: new THREE.Vector2(1, 1) }, uProgress: { value: 0 }, uStrength: { value: 0.18 },
  };
  const scene = new THREE.Scene();
  const quad = new THREE.Mesh(new THREE.PlaneGeometry(2, 2), new THREE.ShaderMaterial({
    uniforms, fragmentShader: frag, depthWrite: false, depthTest: false,
    vertexShader: 'varying vec2 vUv; void main(){ vUv = uv; gl_Position = vec4(position.xy, 0.0, 1.0); }',
  }));
  quad.frustumCulled = false;
  scene.add(quad);
  const camera = new THREE.Camera();

  let t = root.hhT || 0;
  const draw = () => {
    uniforms.uProgress.value = sineInOut(clamp((t - 0.4) / 0.75)) + sineInOut(clamp((t - 1.5) / 0.75));
    renderer.render(scene, camera);
  };
  const resize = () => {
    const { width, height } = visual.getBoundingClientRect();
    renderer.setSize(width, height, false);
    uniforms.uRes.value.set(width, height);
    draw();
  };
  new ResizeObserver(resize).observe(visual);
  visual.lastElementChild.before(canvas); // above the photos, under the legibility scrim
  root.hhMelt = (v) => { t = v; draw(); };
  resize();
}
