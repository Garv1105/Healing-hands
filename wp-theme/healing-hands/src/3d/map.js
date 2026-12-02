// 3D symptom map: vanilla port of the draft's SymptomMap3D.tsx. Loaded by assets/js/main.js on desktop only, ~300px
// before the section scrolls in. Mounts into [data-map-3d] and crossfades over the still poster once drawn.
// Talks to the explorer (main.js [data-sx]) through window.hhPick(id) and the root's 'hh:pick' event.
// Differences from the draft: drei's ContactShadows → a soft radial shadow disc (the body never moves);
// drei's <Html> nodes → buttons projected each frame.
import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';
import { MeshoptDecoder } from 'three/examples/jsm/libs/meshopt_decoder.module.js';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';

const asset = (f) => new URL(`../../3d/${f}`, import.meta.url).href;
const REVEAL_R = 0.11; // radius (model units) of the anatomy window around the selected spot
const SCALE = 1.8; // model is 1 unit tall → ~1.8 m figure
const OVERVIEW = { pos: new THREE.Vector3(0, 1.05, 3.4), target: new THREE.Vector3(0, 0.9, 0) };
const MIN_POLAR = Math.PI * 0.18, MAX_POLAR = Math.PI * 0.72;
const DIRS = {
  front: new THREE.Vector3(0, 0, 1), back: new THREE.Vector3(0, 0, -1),
  left: new THREE.Vector3(1, 0, 0), right: new THREE.Vector3(-1, 0, 0),
  top: new THREE.Vector3(0, 1, 0), sole: new THREE.Vector3(0, -1, 0),
};
const ease = (t) => (t < 0.5 ? 4 * t * t * t : 1 - (-2 * t + 2) ** 3 / 2);
const damp = THREE.MathUtils.damp;

/** Snap each rough `at` point to the outermost skin vertex along its side. */
function snap(geo, conditions) {
  const P = geo.attributes.position, N = geo.attributes.normal, v = new THREE.Vector3(), out = new Map();
  for (const c of conditions) {
    const o = new THREE.Vector3(...c.at), d = DIRS[c.side];
    const reach = c.side === 'top' || c.side === 'sole' ? 0.06 : 0.3;
    let best = -1, bestAlong = -Infinity;
    for (const r2 of [0.015 ** 2, 0.03 ** 2]) {
      for (let i = 0; i < P.count; i++) {
        v.fromBufferAttribute(P, i).sub(o);
        const along = v.dot(d);
        if (along > reach || along <= bestAlong) continue;
        if (v.lengthSq() - along * along < r2) { bestAlong = along; best = i; }
      }
      if (best >= 0) break;
    }
    if (best >= 0) out.set(c.id, { p: new THREE.Vector3().fromBufferAttribute(P, best), n: new THREE.Vector3().fromBufferAttribute(N, best).normalize() });
  }
  return out;
}

const zone = {
  uHover: { value: new THREE.Vector3(0, -10, 0) }, uHoverAmt: { value: 0 },
  uActive: { value: new THREE.Vector3(0, -10, 0) }, uActiveAmt: { value: 0 },
  uPain: { value: new THREE.Color('#E8452A') }, uReveal: { value: 0 },
};
const objPos = (sh) => {
  Object.assign(sh.uniforms, zone);
  sh.vertexShader = sh.vertexShader
    .replace('#include <common>', '#include <common>\nvarying vec3 vObjPos;')
    .replace('#include <begin_vertex>', '#include <begin_vertex>\nvObjPos = position;');
};

function clay() {
  const mat = new THREE.MeshStandardMaterial({ color: '#D8CDBE', roughness: 0.85, metalness: 0, transparent: true, side: THREE.DoubleSide });
  mat.onBeforeCompile = (s) => {
    objPos(s);
    s.fragmentShader = s.fragmentShader
      .replace('#include <common>', `#include <common>
varying vec3 vObjPos;
uniform vec3 uHover, uActive, uPain; uniform float uHoverAmt, uActiveAmt, uReveal;`)
      .replace('#include <color_fragment>', `#include <color_fragment>
float hh_core = uActiveAmt * (1.0 - smoothstep(0.012, 0.075, distance(vObjPos, uActive)));
float hh_hov = uHoverAmt * (1.0 - smoothstep(0.0, 0.045, distance(vObjPos, uHover)));
diffuseColor.rgb = mix(diffuseColor.rgb, uPain, max(hh_core, hh_hov * 0.25));
float hh_win = uReveal * (1.0 - smoothstep(${REVEAL_R * 0.55}, ${REVEAL_R * 1.05}, distance(vObjPos, uActive)));
if (!gl_FrontFacing && hh_win > 0.01) discard;
diffuseColor.a *= 1.0 - 0.78 * hh_win * (1.0 - 0.35 * hh_core);`)
      .replace('#include <emissivemap_fragment>', `#include <emissivemap_fragment>
totalEmissiveRadiance += uPain * 0.35 * uActiveAmt * (1.0 - smoothstep(0.0, 0.06, distance(vObjPos, uActive)));`);
  };
  return mat;
}

function boneMat() {
  const mat = new THREE.MeshStandardMaterial({ color: '#EFE8DA', roughness: 0.55, metalness: 0, transparent: true });
  mat.onBeforeCompile = (s) => {
    objPos(s);
    s.fragmentShader = s.fragmentShader
      .replace('#include <common>', `#include <common>
varying vec3 vObjPos;
uniform vec3 uActive, uPain; uniform float uReveal;`)
      .replace('#include <color_fragment>', `#include <color_fragment>
float hh_d = distance(vObjPos, uActive);
float hh_a = uReveal * (1.0 - smoothstep(${REVEAL_R * 0.75}, ${REVEAL_R}, hh_d));
if (hh_a < 0.01) discard;
diffuseColor.a *= hh_a;
diffuseColor.rgb = mix(diffuseColor.rgb, uPain, 0.85 * (1.0 - smoothstep(0.0, ${REVEAL_R * 0.55}, hh_d)));`);
  };
  return mat;
}

function shadowDisc() {
  const c = document.createElement('canvas');
  c.width = c.height = 128;
  const g = c.getContext('2d'), grad = g.createRadialGradient(64, 64, 0, 64, 64, 64);
  grad.addColorStop(0, 'rgba(61,52,39,.35)');
  grad.addColorStop(1, 'rgba(61,52,39,0)');
  g.fillStyle = grad;
  g.fillRect(0, 0, 128, 128);
  const m = new THREE.Mesh(new THREE.PlaneGeometry(1.1, 0.7), new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(c), transparent: true, depthWrite: false }));
  m.rotation.x = -Math.PI / 2;
  m.position.y = 0.001;
  return m;
}

const UI = {
  home: 'absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 border border-[#E5E1D8] backdrop-blur px-3.5 py-2 text-[12px] font-semibold text-[#0F2A5C] shadow-sm hover:bg-[#E3ECFA] cursor-pointer',
  dial: 'absolute bottom-3 right-3 flex items-center gap-1.5 rounded-full bg-white/80 border border-[#E5E1D8] backdrop-blur px-1.5 py-1.5 text-[#0F2A5C] shadow-sm',
  arrow: 'grid size-8 place-items-center rounded-full hover:bg-[#E3ECFA] cursor-pointer',
  hint: 'pointer-events-none absolute bottom-4 left-4 max-w-[50%] text-[11px] leading-snug text-[#55627A]',
};

// lite (phones, loaded on tap from main.js): full antialias and pixel ratio ≤2 for crisp edges (owner, 2 Dec: ≤1.5 without
// antialias looked blurry), but no auto-spin (draws only while touched),
// ≤30 fps, skeleton fetched only when a region is opened, and vertical drags keep scrolling the page.
export default async function mount(slot, conditions, startId, { lite = false } = {}) {
  const root = slot.closest('[data-sx]');
  const poster = slot.previousElementSibling;
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;

  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
  renderer.toneMapping = THREE.NeutralToneMapping;
  renderer.setPixelRatio(Math.min(devicePixelRatio, lite ? 2 : 1.75));
  const canvas = renderer.domElement;
  canvas.setAttribute('aria-label', '3D body map of conditions treated. Use the region and condition buttons for keyboard access.');
  canvas.className = 'block h-full w-full';
  slot.append(canvas);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(35, 1, 0.05, 20);
  camera.position.copy(OVERVIEW.pos);
  scene.add(new THREE.HemisphereLight('#FFFFFF', '#B9AD9C', 1.3));
  const d1 = new THREE.DirectionalLight('#FFFFFF', 1.6); d1.position.set(2.5, 4, 3);
  const d2 = new THREE.DirectionalLight('#E8F1F4', 0.7); d2.position.set(-3, 2, -3);
  scene.add(d1, d2, shadowDisc());

  const loader = new GLTFLoader().setMeshoptDecoder(MeshoptDecoder);
  const firstMesh = (g) => { let m; g.scene.traverse((c) => { if (c.isMesh && !m) m = c; }); return m.geometry; };
  const geo = firstMesh(await loader.loadAsync(asset('body.glb')));
  const spots = snap(geo, conditions);

  const fig = new THREE.Group();
  fig.scale.setScalar(SCALE);
  const inner = new THREE.Mesh(geo, new THREE.MeshStandardMaterial({ color: '#9C8E7A', roughness: 0.95, metalness: 0, side: THREE.BackSide }));
  inner.renderOrder = -1;
  const skin = new THREE.Mesh(geo, clay());
  skin.renderOrder = 1;
  fig.add(inner, skin);
  scene.add(fig);

  // skeleton: fetched when idle, shown only inside the anatomy window
  let bones = null;
  const loadBones = () => bones || (bones = loader.loadAsync(asset('skeleton.glb')).then((g) => {
    const m = new THREE.Mesh(firstMesh(g), boneMat());
    m.renderOrder = 0;
    fig.add(m);
    kick();
  }).catch(() => {}));
  if (!lite) { if (window.requestIdleCallback) requestIdleCallback(loadBones, { timeout: 4000 }); else setTimeout(loadBones, 2000); }

  const controls = new OrbitControls(camera, canvas);
  Object.assign(controls, { enablePan: false, enableDamping: true, dampingFactor: 0.08, rotateSpeed: 0.6, autoRotate: !reduced, autoRotateSpeed: 0.35, enableZoom: false, minPolarAngle: MIN_POLAR, maxPolarAngle: MAX_POLAR });
  controls.target.copy(OVERVIEW.target);
  controls.update();
  if (lite) canvas.style.touchAction = 'pan-y'; // OrbitControls sets 'none'; sideways drags turn the body, up/down scrolls the page

  // overlay UI: condition nodes, "Full body", the orbit dial and the hint (same markup as the draft)
  const nodes = new Map();
  for (const c of conditions) {
    if (!spots.has(c.id)) continue;
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'hh-hotspot absolute left-0 top-0';
    b.style.zIndex = 30;
    b.setAttribute('aria-label', c.label);
    b.innerHTML = '<span class="hh-hotspot__ring"></span><span class="hh-hotspot__core"></span><span class="hh-hotspot__label"></span>';
    b.lastChild.textContent = c.label;
    b.addEventListener('click', () => pick(c.id));
    b.addEventListener('pointerenter', () => { zone.uHover.value.copy(spots.get(c.id).p); zone.uHoverAmt.value = Math.max(zone.uHoverAmt.value, 0.6); kick(); });
    slot.append(b);
    nodes.set(c.id, b);
  }
  const homeBtn = document.createElement('button');
  homeBtn.type = 'button';
  homeBtn.className = UI.home;
  homeBtn.hidden = true;
  homeBtn.innerHTML = '<svg viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 3H5a2 2 0 0 0-2 2v3M21 8V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3M16 21h3a2 2 0 0 0 2-2v-3"/></svg>Full body';
  homeBtn.addEventListener('click', () => home());
  const dial = document.createElement('div');
  dial.className = UI.dial;
  dial.innerHTML = `<button type="button" aria-label="Rotate view left" data-nudge="-1" class="${UI.arrow}">‹</button><div class="relative size-8 rounded-full border border-[#4F79B8]/50" aria-hidden="true"><span class="absolute left-1/2 top-1/2 size-1 -translate-1/2 rounded-full bg-[#4F79B8]/60"></span><div data-dial class="absolute inset-0"><span class="absolute left-1/2 bottom-[-3px] size-1.5 -translate-x-1/2 rounded-full bg-[#0F52BA]"></span></div></div><button type="button" aria-label="Rotate view right" data-nudge="1" class="${UI.arrow}">›</button>`;
  dial.addEventListener('click', (e) => { const b = e.target.closest('[data-nudge]'); if (b) nudge(+b.dataset.nudge); });
  const dialFace = dial.querySelector('[data-dial]');
  const hint = document.createElement('p');
  hint.className = UI.hint;
  hint.textContent = 'Drag to orbit · tap a point again to zoom out';
  slot.append(homeBtn, dial, hint);
  slot.addEventListener('keydown', (e) => { if (e.key === 'Escape' && focused) home(); });

  // camera glides: target moves straight, camera orbits on a sphere the shortest way round
  const tw = { active: false, t: 0, dur: 1, fromT: new THREE.Vector3(), toT: new THREE.Vector3(), fromS: new THREE.Spherical(), toS: new THREE.Spherical() };
  const sph = new THREE.Spherical();
  let focused = false, activeId = startId;
  const setFocused = (f) => { focused = f; homeBtn.hidden = !f; if (f) loadBones(); };
  const glide = (pos, target) => {
    tw.fromT.copy(controls.target);
    tw.toT.copy(target);
    tw.fromS.setFromVector3(camera.position.clone().sub(controls.target));
    tw.toS.setFromVector3(pos.clone().sub(target));
    tw.toS.phi = THREE.MathUtils.clamp(tw.toS.phi, MIN_POLAR, MAX_POLAR);
    const dTheta = THREE.MathUtils.euclideanModulo(tw.toS.theta - tw.fromS.theta + Math.PI, Math.PI * 2) - Math.PI;
    tw.toS.theta = tw.fromS.theta + dTheta;
    tw.dur = reduced ? 0 : THREE.MathUtils.clamp(0.9 + Math.abs(dTheta) * 0.35 + Math.abs(tw.toS.radius - tw.fromS.radius) * 0.25, 0.9, 1.9);
    tw.t = 0;
    tw.active = true;
    kick();
  };
  const focusOn = (id) => {
    const sp = spots.get(id);
    if (!sp) return;
    const dir = new THREE.Vector3(sp.n.x, THREE.MathUtils.clamp(sp.n.y, -0.3, 0.3) + 0.15, sp.n.z);
    if (Math.hypot(dir.x, dir.z) < 0.3) dir.set(0, 0.35, 1);
    const target = sp.p.clone().multiplyScalar(SCALE);
    glide(target.clone().addScaledVector(dir.normalize(), 0.95), target);
    setFocused(true);
  };
  const home = () => { glide(OVERVIEW.pos, OVERVIEW.target); setFocused(false); };
  const nudge = (d) => {
    const off = camera.position.clone().sub(controls.target).applyAxisAngle(THREE.Object3D.DEFAULT_UP, (d * Math.PI) / 4);
    glide(controls.target.clone().add(off), controls.target.clone());
  };
  const setActive = (id, zoom) => {
    const sp = spots.get(id);
    if (!sp) return;
    activeId = id;
    zone.uActive.value.copy(sp.p);
    zone.uActiveAmt.value = 0;
    nodes.forEach((b, k) => { b.classList.toggle('is-active', k === id); b.setAttribute('aria-pressed', k === id); });
    if (zoom) focusOn(id);
    kick();
  };
  // a node or chip: a new condition selects + zooms; the selected one toggles zoom (out to the body, or back in)
  const pick = (id) => (id === activeId ? (focused ? home() : focusOn(id)) : window.hhPick(id));
  root.addEventListener('hh:pick', (e) => { if (e.detail === activeId) (focused ? home() : focusOn(e.detail)); else setActive(e.detail, true); });
  controls.addEventListener('start', () => { tw.active = false; });
  controls.addEventListener('change', kick);

  // hover wash + click picking on the skin (a drag is an orbit, not a tap)
  const ray = new THREE.Raycaster(), ndc = new THREE.Vector2();
  let hoverTo = 0, down = null;
  const hit = (e) => {
    const r = canvas.getBoundingClientRect();
    ndc.set(((e.clientX - r.left) / r.width) * 2 - 1, -((e.clientY - r.top) / r.height) * 2 + 1);
    ray.setFromCamera(ndc, camera);
    return ray.intersectObject(skin)[0];
  };
  canvas.addEventListener('pointermove', (e) => {
    const h = hit(e);
    hoverTo = h ? 1 : 0;
    canvas.style.cursor = h ? 'pointer' : '';
    if (h) zone.uHover.value.copy(skin.worldToLocal(h.point.clone()));
    kick();
  });
  canvas.addEventListener('pointerleave', () => { hoverTo = 0; canvas.style.cursor = ''; kick(); });
  canvas.addEventListener('pointerdown', (e) => { down = [e.clientX, e.clientY]; });
  canvas.addEventListener('click', (e) => {
    if (!down || Math.hypot(e.clientX - down[0], e.clientY - down[1]) > 4) return;
    const h = hit(e);
    if (!h) return;
    const p = skin.worldToLocal(h.point.clone());
    let best = '', bestD = Infinity;
    for (const [id, s] of spots) { const d = p.distanceToSquared(s.p); if (d < bestD) { bestD = d; best = id; } }
    if (best) pick(best);
  });

  // size + render loop (stops when scrolled away, and when nothing moves)
  const resize = () => {
    const { width, height } = slot.getBoundingClientRect();
    renderer.setSize(width, height, false);
    camera.aspect = width / height;
    camera.updateProjectionMatrix();
    kick();
  };
  new ResizeObserver(resize).observe(slot);
  let visible = true, raf = 0, last = 0;
  new IntersectionObserver(([e]) => { visible = e.isIntersecting; kick(); }).observe(slot);
  const world = new THREE.Vector3(), tmp = new THREE.Vector3();
  function frame(now) {
    raf = 0;
    const dt = Math.min((now - (last || now)) / 1000, 1 / 30);
    last = now;
    zone.uHoverAmt.value = damp(zone.uHoverAmt.value, hoverTo, 8, dt);
    zone.uActiveAmt.value = reduced ? 1 : damp(zone.uActiveAmt.value, 1, 3, dt);
    zone.uReveal.value = reduced ? +focused : damp(zone.uReveal.value, +focused, 2.5, dt);
    controls.enableDamping = !tw.active;
    controls.autoRotate = !lite && !reduced && !tw.active && !focused;
    controls.update(dt);
    if (tw.active) {
      tw.t = tw.dur ? Math.min(1, tw.t + dt / tw.dur) : 1;
      const k = ease(tw.t);
      controls.target.lerpVectors(tw.fromT, tw.toT, k);
      sph.set(THREE.MathUtils.lerp(tw.fromS.radius, tw.toS.radius, k), THREE.MathUtils.lerp(tw.fromS.phi, tw.toS.phi, k), THREE.MathUtils.lerp(tw.fromS.theta, tw.toS.theta, k));
      camera.position.setFromSpherical(sph).add(controls.target);
      camera.lookAt(controls.target);
      if (tw.t >= 1) tw.active = false;
    }
    dialFace.style.transform = `rotate(${-controls.getAzimuthalAngle()}rad)`;
    renderer.render(scene, camera);
    const { width, height } = canvas.getBoundingClientRect();
    for (const [id, b] of nodes) {
      const s = spots.get(id);
      world.copy(s.p).multiplyScalar(SCALE);
      const show = tmp.copy(camera.position).sub(world).normalize().dot(s.n) > 0.2;
      b.style.opacity = show ? '1' : '0';
      b.style.pointerEvents = show ? 'auto' : 'none';
      b.tabIndex = show ? 0 : -1;
      world.project(camera);
      b.style.transform = `translate(${((world.x + 1) / 2) * width}px, ${((1 - world.y) / 2) * height}px) translate(-50%, -50%)`;
    }
    const settling = Math.abs(zone.uHoverAmt.value - hoverTo) > 1e-3 || zone.uActiveAmt.value < 0.999 || Math.abs(zone.uReveal.value - +focused) > 1e-3;
    if (tw.active || controls.autoRotate || settling) kick(); // OrbitControls' 'change' covers drags + damping
    else last = 0;
  }
  function kick() {
    if (raf || !visible) return;
    if (lite && performance.now() - last < 33) { raf = requestAnimationFrame(() => { raf = 0; kick(); }); return; } // ~30 fps cap
    raf = requestAnimationFrame(frame);
  }

  setActive(startId, false);
  resize();
  // body drawn → crossfade the live map over the still poster
  requestAnimationFrame(() => requestAnimationFrame(() => {
    slot.classList.remove('opacity-0');
    poster?.classList.add('opacity-0');
  }));
}
