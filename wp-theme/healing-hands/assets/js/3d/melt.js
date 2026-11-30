import{Ca as z,Ea as S,O as x,Ra as H,S as v,Ta as y,aa as w,fb as M,na as T,u as R}from"./three-JAPAAW2X.js";var D=`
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
}`,P=a=>-(Math.cos(Math.PI*a)-1)/2,b=a=>Math.min(1,Math.max(0,a));async function A(a){let s=a.querySelector("[data-visual]"),U=[...a.querySelectorAll("[data-ripple-img]")],m=new H,[r,l,i,o]=await Promise.all([...U.map(e=>m.loadAsync(e.currentSrc||e.src)),m.loadAsync(new URL("../../3d/displacement.jpg",import.meta.url).href)]);[r,l,i].forEach(e=>{e.colorSpace=x}),o.wrapS=o.wrapT=R;let n=e=>new v(e.image.width,e.image.height),t=new M({antialias:!1,alpha:!1});t.setPixelRatio(Math.min(devicePixelRatio,1.5));let p=t.domElement;p.className="absolute inset-0 h-full w-full";let c={tex1:{value:r},tex2:{value:l},tex3:{value:i},dispMap:{value:o},size1:{value:n(r)},size2:{value:n(l)},size3:{value:n(i)},uRes:{value:new v(1,1)},uProgress:{value:0},uStrength:{value:.18}},d=new w,h=new T(new z(2,2),new S({uniforms:c,fragmentShader:D,depthWrite:!1,depthTest:!1,vertexShader:"varying vec2 vUv; void main(){ vUv = uv; gl_Position = vec4(position.xy, 0.0, 1.0); }"}));h.frustumCulled=!1,d.add(h);let C=new y,u=a.hhT||0,f=()=>{c.uProgress.value=P(b((u-.4)/.75))+P(b((u-1.5)/.75)),t.render(d,C)},g=()=>{let{width:e,height:E}=s.getBoundingClientRect();t.setSize(e,E,!1),c.uRes.value.set(e,E),f()};new ResizeObserver(g).observe(s),s.lastElementChild.before(p),a.hhMelt=e=>{u=e,f()},g()}export{A as default};
