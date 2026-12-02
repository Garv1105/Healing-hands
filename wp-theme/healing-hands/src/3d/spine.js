// Hero spine: vanilla port of the draft's KineticWave.tsx HeroScene (desktop tier, light theme only).
// Loaded by assets/js/main.js on desktop (min-width 1024px, fine pointer) once the page is idle.
// Model: assets/3d/spine.glb (BodyParts3D, CC BY-SA 2.1 JP, see spine.LICENSE.txt; simplified to 64k triangles, 2 Dec 2026), meshopt-compressed,
// baked AO in COLOR_0. Renders on demand only: while the turn eases, on resize, never while the hero is off screen.
import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';
import { MeshoptDecoder } from 'three/examples/jsm/libs/meshopt_decoder.module.js';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';
// Speed (2 Dec 2026): the 512 KB HDR studio map is replaced by three's built-in RoomEnvironment (generated, no download),
// and the per-frame GTAO post-pass is gone (the model's baked AO in COLOR_0 already shades between the vertebrae).
import { simplex } from './simplex.js';

const asset = (f) => new URL(`../../3d/${f}`, import.meta.url).href;
const SPINE_HEIGHT = 0.72; // model units, base at origin
const SPINE_FACING = 2.36; // back three-quarter view
const SPINE_GAP = 28; // px between the CTA row and the top of the spine

const focus = {
  uFocusY: { value: 0 },
  uBand: { value: 1 },
  uRim: { value: 0.55 },
  uRimColor: { value: new THREE.Color('#FFE9C9') },
};

// Scroll-following rim shine + procedural bone grain/pores/mottling (the model has no UVs). Same shader as the draft.
function withFocusShine(mat, detail) {
  mat.onBeforeCompile = (sh) => {
    Object.assign(sh.uniforms, focus, { uBump: { value: detail.bump }, uMottle: { value: detail.mottle } });
    sh.vertexShader = sh.vertexShader
      .replace('#include <common>', '#include <common>\nvarying float vWorldY;\nvarying vec3 vObjPos;')
      .replace('#include <project_vertex>', '#include <project_vertex>\nvWorldY = (modelMatrix * vec4(transformed, 1.0)).y;\nvObjPos = position;');
    sh.fragmentShader = sh.fragmentShader
      .replace('#include <common>', `#include <common>
varying float vWorldY;
varying vec3 vObjPos;
uniform float uFocusY, uBand, uRim, uBump, uMottle;
uniform vec3 uRimColor;
${simplex}
float hhBoneH(vec3 p){
  float grain = snoise(p * 180.0) * 0.55 + snoise(p * 410.0) * 0.25;
  float pores = smoothstep(0.55, 0.9, snoise(p * 520.0 + 11.0));
  return grain - pores * 0.9;
}`)
      .replace('#include <color_fragment>', `#include <color_fragment>
float hhM = snoise(vObjPos * 38.0) * 0.6 + snoise(vObjPos * 95.0 + 4.0) * 0.4;
diffuseColor.rgb *= 1.0 + uMottle * hhM;`)
      .replace('#include <normal_fragment_maps>', `#include <normal_fragment_maps>
{
  vec3 hhPos = -vViewPosition;
  vec3 dpx = dFdx(hhPos), dpy = dFdy(hhPos);
  float hh = hhBoneH(vObjPos);
  float dhx = dFdx(hh) * uBump * 0.0004, dhy = dFdy(hh) * uBump * 0.0004;
  vec3 r1 = cross(dpy, normal), r2 = cross(normal, dpx);
  float det = dot(dpx, r1);
  vec3 grad = sign(det) * (dhx * r1 + dhy * r2);
  normal = normalize(abs(det) * normal - grad);
}`)
      .replace('#include <emissivemap_fragment>', `#include <emissivemap_fragment>
float hhBand = exp(-pow((vWorldY - uFocusY) / uBand, 2.0));
float hhRim = pow(1.0 - abs(dot(normal, normalize(vViewPosition))), 2.6);
totalEmissiveRadiance += uRimColor * uRim * hhBand * hhRim;`);
  };
  return mat;
}

export default async function mount(hero) {
  const anchor = hero.querySelector('[data-spine-anchor]');
  const slot = hero.querySelector('[data-hero-3d]');
  if (!anchor || !slot) return;

  const wrap = document.createElement('div');
  wrap.className = 'absolute left-1/2 -translate-x-1/2 top-0 pointer-events-none opacity-0 transition-opacity duration-700';
  slot.append(wrap);

  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
  renderer.toneMapping = THREE.AgXToneMapping;
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFShadowMap;
  wrap.append(renderer.domElement);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(45, 1, 0.1, 100);
  camera.position.set(0, 0, 6);

  const hemi = new THREE.HemisphereLight('#FFFFFF', '#1B3B2B', 0.5);
  scene.add(hemi);
  const spot = new THREE.SpotLight('#FFF6E8', 1.4, 0, 0.32, 1, 0);
  scene.add(spot, spot.target);
  const key = new THREE.DirectionalLight('#FFF8EE', 1.7);
  key.position.set(-4, 3, 5);
  key.castShadow = true;
  key.shadow.mapSize.set(2048, 2048);
  key.shadow.bias = -0.0004;
  key.shadow.normalBias = 0.02;
  Object.assign(key.shadow.camera, { left: -3, right: 3, top: 3, bottom: -3 });
  const fill = new THREE.DirectionalLight('#E8EFEA', 0.4);
  fill.position.set(5, 1, -3);
  scene.add(key, fill);

  const bone = withFocusShine(new THREE.MeshPhysicalMaterial({
    color: '#E3D6BC', roughness: 0.42, metalness: 0, clearcoat: 0.55, clearcoatRoughness: 0.22,
    sheen: 0.5, sheenColor: new THREE.Color('#FFF1DC'), sheenRoughness: 0.45,
    transmission: 0.06, thickness: 0.6, attenuationColor: new THREE.Color('#C9A27A'), attenuationDistance: 0.8,
    envMapIntensity: 0.75, vertexColors: true,
  }), { bump: 0.7, mottle: 0.09 });
  const disc = withFocusShine(new THREE.MeshPhysicalMaterial({
    color: '#CFDCE3', roughness: 0.3, metalness: 0, clearcoat: 0.8, clearcoatRoughness: 0.15,
    transmission: 0.22, thickness: 0.4, attenuationColor: new THREE.Color('#9FB9CC'), attenuationDistance: 0.6,
    envMapIntensity: 0.8, vertexColors: true,
  }), { bump: 0.25, mottle: 0.04 });

  const gltf = await new GLTFLoader().setMeshoptDecoder(MeshoptDecoder).loadAsync(asset('spine.glb'));
  const pmrem = new THREE.PMREMGenerator(renderer);
  scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
  scene.environmentIntensity = 0.9;
  pmrem.dispose();

  gltf.scene.traverse((m) => {
    if (!m.isMesh) return;
    m.material = /disc/i.test(m.name) ? disc : bone;
    m.castShadow = m.receiveShadow = true;
  });
  gltf.scene.position.y = -SPINE_HEIGHT / 2;

  // Dark theme (2 Dec 2026): the light-theme lighting blew the bone out to flat white on the dark page. Dark mode lowers
  // the exposure and reflections, adds a cool back light that traces the vertebrae edges, and turns the rim pale blue.
  // Same model and passes, so no extra cost; follows the theme toggle live.
  const applyTheme = () => {
    const dark = document.documentElement.classList.contains('dark');
    renderer.toneMappingExposure = dark ? 0.8 : 1;
    scene.environmentIntensity = dark ? 0.55 : 0.9;
    hemi.intensity = dark ? 0.32 : 0.5;
    hemi.groundColor.set(dark ? '#0B1220' : '#1B3B2B');
    key.intensity = dark ? 1.45 : 1.7;
    fill.color.set(dark ? '#8DB8FF' : '#E8EFEA');
    fill.intensity = dark ? 1.1 : 0.4;
    focus.uRimColor.value.set(dark ? '#B8D4FF' : '#FFE9C9');
    focus.uRim.value = dark ? 0.75 : 0.55;
    kick();
  };
  new MutationObserver(applyTheme).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
  const group = new THREE.Group();
  group.add(gltf.scene);
  scene.add(group);


  // layout: spine top just under the CTA row, ~68% of the viewport tall (max 620px). The hero's min-height is set
  // by the inline script in hero.php so the page doesn't jump when this loads.
  let W = 1, H = 1, top = 0, height = 1;
  const measure = () => {
    top = anchor.getBoundingClientRect().bottom - hero.getBoundingClientRect().top + SPINE_GAP;
    height = Math.min(innerHeight * 0.68, 620);
    hero.style.minHeight = `${Math.ceil(top + height + 40)}px`;
    W = Math.round(Math.min(height * 0.62, innerWidth));
    H = Math.round(top + height + 24);
    wrap.style.width = `${W}px`;
    wrap.style.height = `${H}px`;
    const dpr = Math.min(2, Math.max(1, Math.round((devicePixelRatio || 1) * 4) / 4));
    renderer.setPixelRatio(dpr);
    renderer.setSize(W, H);
    camera.aspect = W / H;
    camera.updateProjectionMatrix();
    const unitsPerPx = (2 * Math.tan(THREE.MathUtils.degToRad(22.5)) * 6) / H;
    group.scale.setScalar((height * unitsPerPx) / SPINE_HEIGHT);
    group.position.y = (H / 2 - (top + height / 2)) * unitsPerPx;
    kick();
  };

  // one slow full turn as the hero scrolls away; the rim shine + key light follow the viewport centre
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  let turn = 0, focusY = null, last = 0, raf = 0, visible = true;
  const frame = (now) => {
    raf = 0;
    const dt = Math.min((now - (last || now)) / 1000, 0.1);
    last = now;
    const r = hero.getBoundingClientRect();
    const unitsPerPx = (2 * Math.tan(THREE.MathUtils.degToRad(22.5)) * 6) / H;
    const turnTo = Math.min(1, Math.max(0, -r.top / r.height));
    const focusTo = (H / 2 - (innerHeight / 2 - r.top)) * unitsPerPx;
    const k = reduced ? 1 : 1 - Math.exp(-dt * 2.5);
    turn += (turnTo - turn) * k;
    focusY = focusY === null ? focusTo : focusY + (focusTo - focusY) * (reduced ? 1 : 1 - Math.exp(-dt * 6));
    group.rotation.y = SPINE_FACING + turn * Math.PI * 2;
    focus.uFocusY.value = focusY;
    focus.uBand.value = innerHeight * 0.32 * unitsPerPx;
    spot.position.set(-1.6, focusY + 0.6, 4.2);
    spot.target.position.set(0, focusY, 0);
    renderer.render(scene, camera);
    if (Math.abs(turnTo - turn) > 1e-4 || Math.abs(focusTo - focusY) > 1e-4) kick();
    else last = 0;
  };
  function kick() { if (!raf && visible) raf = requestAnimationFrame(frame); }

  new IntersectionObserver(([e]) => { visible = e.isIntersecting; kick(); }).observe(hero);
  new ResizeObserver(measure).observe(hero);
  addEventListener('resize', measure);
  addEventListener('scroll', kick, { passive: true });
  measure();
  applyTheme();
  requestAnimationFrame(() => wrap.classList.remove('opacity-0'));
}
