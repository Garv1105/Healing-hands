import{a as ie,b as ae}from"./three-YGUWIXG7.js";import{F as V,Fa as ne,G as X,Ga as se,H as R,I as B,T as h,Y as J,c as N,e as $,ea as K,g as U,ha as I,ia as L,ja as Q,sa as Z,ua as ee,va as te,wa as oe,y as D,ya as j}from"./three-FVP35ZZO.js";var H=class extends B{constructor(){super(),this.name="RoomEnvironment",this.position.y=-3.5;let o=new K;o.deleteAttribute("uv");let n=new I({side:$}),l=new I,i=new oe(16777215,900,28,2);i.position.set(.418,16.199,.3),this.add(i);let a=new h(o,n);a.position.set(-.757,13.219,.717),a.scale.set(31.713,28.305,28.591),this.add(a);let r=new J(o,l,6),e=new V;e.position.set(-10.906,2.009,1.846),e.rotation.set(0,-.195,0),e.scale.set(2.328,7.905,4.651),e.updateMatrix(),r.setMatrixAt(0,e.matrix),e.position.set(-5.607,-.754,-.758),e.rotation.set(0,.994,0),e.scale.set(1.97,1.534,3.955),e.updateMatrix(),r.setMatrixAt(1,e.matrix),e.position.set(6.167,.857,7.803),e.rotation.set(0,.561,0),e.scale.set(3.927,6.285,3.687),e.updateMatrix(),r.setMatrixAt(2,e.matrix),e.position.set(-2.017,.018,6.124),e.rotation.set(0,.333,0),e.scale.set(2.002,4.566,2.064),e.updateMatrix(),r.setMatrixAt(3,e.matrix),e.position.set(2.291,-.756,-2.621),e.rotation.set(0,-.286,0),e.scale.set(1.546,1.552,1.496),e.updateMatrix(),r.setMatrixAt(4,e.matrix),e.position.set(-2.193,-.369,-5.547),e.rotation.set(0,.516,0),e.scale.set(3.875,3.487,2.986),e.updateMatrix(),r.setMatrixAt(5,e.matrix),this.add(r);let d=new h(o,y(50));d.position.set(-16.116,14.37,8.208),d.scale.set(.1,2.428,2.739),this.add(d);let c=new h(o,y(50));c.position.set(-16.109,18.021,-8.207),c.scale.set(.1,2.425,2.751),this.add(c);let m=new h(o,y(17));m.position.set(14.904,12.198,-1.832),m.scale.set(.15,4.265,6.331),this.add(m);let f=new h(o,y(43));f.position.set(-.462,8.89,14.52),f.scale.set(4.38,5.441,.088),this.add(f);let g=new h(o,y(20));g.position.set(3.235,11.486,-12.541),g.scale.set(2.5,2,.1),this.add(g);let v=new h(o,y(100));v.position.set(0,20,0),v.scale.set(1,.1,1),this.add(v)}dispose(){let o=new Set;this.traverse(n=>{n.isMesh&&(o.add(n.geometry),o.add(n.material))});for(let n of o)n.dispose()}};function y(s){return new Q({color:0,emissive:16777215,emissiveIntensity:s})}var re=`
vec3 mod289(vec3 x){return x-floor(x*(1./289.))*289.;}
vec4 mod289(vec4 x){return x-floor(x*(1./289.))*289.;}
vec4 permute(vec4 x){return mod289(((x*34.)+1.)*x);}
vec4 taylorInvSqrt(vec4 r){return 1.79284291400159-.85373472095314*r;}
float snoise(vec3 v){
  const vec2 C=vec2(1./6.,1./3.);const vec4 D=vec4(0.,.5,1.,2.);
  vec3 i=floor(v+dot(v,C.yyy));vec3 x0=v-i+dot(i,C.xxx);
  vec3 g=step(x0.yzx,x0.xyz);vec3 l=1.-g;
  vec3 i1=min(g.xyz,l.zxy);vec3 i2=max(g.xyz,l.zxy);
  vec3 x1=x0-i1+C.xxx;vec3 x2=x0-i2+C.yyy;vec3 x3=x0-D.yyy;
  i=mod289(i);
  vec4 p=permute(permute(permute(i.z+vec4(0.,i1.z,i2.z,1.))+i.y+vec4(0.,i1.y,i2.y,1.))+i.x+vec4(0.,i1.x,i2.x,1.));
  float n_=.142857142857;vec3 ns=n_*D.wyz-D.xzx;
  vec4 j=p-49.*floor(p*ns.z*ns.z);
  vec4 x_=floor(j*ns.z);vec4 y_=floor(j-7.*x_);
  vec4 x=x_*ns.x+ns.yyyy;vec4 y=y_*ns.x+ns.yyyy;vec4 h=1.-abs(x)-abs(y);
  vec4 b0=vec4(x.xy,y.xy);vec4 b1=vec4(x.zw,y.zw);
  vec4 s0=floor(b0)*2.+1.;vec4 s1=floor(b1)*2.+1.;vec4 sh=-step(h,vec4(0.));
  vec4 a0=b0.xzyw+s0.xzyw*sh.xxyy;vec4 a1=b1.xzyw+s1.xzyw*sh.zzww;
  vec3 p0=vec3(a0.xy,h.x);vec3 p1=vec3(a0.zw,h.y);vec3 p2=vec3(a1.xy,h.z);vec3 p3=vec3(a1.zw,h.w);
  vec4 norm=taylorInvSqrt(vec4(dot(p0,p0),dot(p1,p1),dot(p2,p2),dot(p3,p3)));
  p0*=norm.x;p1*=norm.y;p2*=norm.z;p3*=norm.w;
  vec4 m=max(.6-vec4(dot(x0,x0),dot(x1,x1),dot(x2,x2),dot(x3,x3)),0.);m=m*m;
  return 42.*dot(m*m,vec4(dot(p0,x0),dot(p1,x1),dot(p2,x2),dot(p3,x3)));
}`;var pe=s=>new URL(`../../3d/${s}`,import.meta.url).href,ce=.72,ue=2.36,he=28,b={uFocusY:{value:0},uBand:{value:1},uRim:{value:.55},uRimColor:{value:new R("#FFE9C9")}};function le(s,o){return s.onBeforeCompile=n=>{Object.assign(n.uniforms,b,{uBump:{value:o.bump},uMottle:{value:o.mottle}}),n.vertexShader=n.vertexShader.replace("#include <common>",`#include <common>
varying float vWorldY;
varying vec3 vObjPos;`).replace("#include <project_vertex>",`#include <project_vertex>
vWorldY = (modelMatrix * vec4(transformed, 1.0)).y;
vObjPos = position;`),n.fragmentShader=n.fragmentShader.replace("#include <common>",`#include <common>
varying float vWorldY;
varying vec3 vObjPos;
uniform float uFocusY, uBand, uRim, uBump, uMottle;
uniform vec3 uRimColor;
${re}
float hhBoneH(vec3 p){
  float grain = snoise(p * 180.0) * 0.55 + snoise(p * 410.0) * 0.25;
  float pores = smoothstep(0.55, 0.9, snoise(p * 520.0 + 11.0));
  return grain - pores * 0.9;
}`).replace("#include <color_fragment>",`#include <color_fragment>
float hhM = snoise(vObjPos * 38.0) * 0.6 + snoise(vObjPos * 95.0 + 4.0) * 0.4;
diffuseColor.rgb *= 1.0 + uMottle * hhM;`).replace("#include <normal_fragment_maps>",`#include <normal_fragment_maps>
{
  vec3 hhPos = -vViewPosition;
  vec3 dpx = dFdx(hhPos), dpy = dFdy(hhPos);
  float hh = hhBoneH(vObjPos);
  float dhx = dFdx(hh) * uBump * 0.0004, dhy = dFdy(hh) * uBump * 0.0004;
  vec3 r1 = cross(dpy, normal), r2 = cross(normal, dpx);
  float det = dot(dpx, r1);
  vec3 grad = sign(det) * (dhx * r1 + dhy * r2);
  normal = normalize(abs(det) * normal - grad);
}`).replace("#include <emissivemap_fragment>",`#include <emissivemap_fragment>
float hhBand = exp(-pow((vWorldY - uFocusY) / uBand, 2.0));
float hhRim = pow(1.0 - abs(dot(normal, normalize(vViewPosition))), 2.6);
totalEmissiveRadiance += uRimColor * uRim * hhBand * hhRim;`)},s}async function ve(s){let o=s.querySelector("[data-spine-anchor]"),n=s.querySelector("[data-hero-3d]");if(!o||!n)return;let l=document.createElement("div");l.className="absolute left-1/2 -translate-x-1/2 top-0 pointer-events-none opacity-0 transition-opacity duration-700",n.append(l);let i=new se({antialias:!0,alpha:!0});i.toneMapping=U,i.shadowMap.enabled=!0,i.shadowMap.type=N,l.append(i.domElement);let a=new B,r=new ee(45,1,.1,100);r.position.set(0,0,6);let e=new Z("#FFFFFF","#1B3B2B",.5);a.add(e);let d=new te("#FFF6E8",1.4,0,.32,1,0);a.add(d,d.target);let c=new j("#FFF8EE",1.7);c.position.set(-4,3,5),c.castShadow=!0,c.shadow.mapSize.set(2048,2048),c.shadow.bias=-4e-4,c.shadow.normalBias=.02,Object.assign(c.shadow.camera,{left:-3,right:3,top:3,bottom:-3});let m=new j("#E8EFEA",.4);m.position.set(5,1,-3),a.add(c,m);let f=le(new L({color:"#E3D6BC",roughness:.42,metalness:0,clearcoat:.55,clearcoatRoughness:.22,sheen:.5,sheenColor:new R("#FFF1DC"),sheenRoughness:.45,transmission:.06,thickness:.6,attenuationColor:new R("#C9A27A"),attenuationDistance:.8,envMapIntensity:.75,vertexColors:!0}),{bump:.7,mottle:.09}),g=le(new L({color:"#CFDCE3",roughness:.3,metalness:0,clearcoat:.8,clearcoatRoughness:.15,transmission:.22,thickness:.4,attenuationColor:new R("#9FB9CC"),attenuationDistance:.6,envMapIntensity:.8,vertexColors:!0}),{bump:.25,mottle:.04}),v=await new ie().setMeshoptDecoder(ae).loadAsync(pe("spine.glb")),O=new ne(i);a.environment=O.fromScene(new H,.04).texture,a.environmentIntensity=.9,O.dispose(),v.scene.traverse(t=>{t.isMesh&&(t.material=/disc/i.test(t.name)?g:f,t.castShadow=t.receiveShadow=!0)}),v.scene.position.y=-ce/2;let k=()=>{let t=document.documentElement.classList.contains("dark");i.toneMappingExposure=t?.8:1,a.environmentIntensity=t?.55:.9,e.intensity=t?.32:.5,e.groundColor.set(t?"#0B1220":"#1B3B2B"),c.intensity=t?1.45:1.7,m.color.set(t?"#8DB8FF":"#E8EFEA"),m.intensity=t?1.1:.4,b.uRimColor.value.set(t?"#B8D4FF":"#FFE9C9"),b.uRim.value=t?.75:.55,E()};new MutationObserver(k).observe(document.documentElement,{attributes:!0,attributeFilter:["class"]});let M=new X;M.add(v.scene),a.add(M);let F=1,p=1,C=0,x=1,P=()=>{C=o.getBoundingClientRect().bottom-s.getBoundingClientRect().top+he,x=Math.min(innerHeight*.68,620),s.style.minHeight=`${Math.ceil(C+x+40)}px`,F=Math.round(Math.min(x*.62,innerWidth)),p=Math.round(C+x+24),l.style.width=`${F}px`,l.style.height=`${p}px`;let t=Math.min(2,Math.max(1,Math.round((devicePixelRatio||1)*4)/4));i.setPixelRatio(t),i.setSize(F,p),r.aspect=F/p,r.updateProjectionMatrix();let w=2*Math.tan(D.degToRad(22.5))*6/p;M.scale.setScalar(x*w/ce),M.position.y=(p/2-(C+x/2))*w,E()},Y=matchMedia("(prefers-reduced-motion: reduce)").matches,z=0,u=null,T=0,S=0,G=!0,de=t=>{S=0;let w=Math.min((t-(T||t))/1e3,.1);T=t;let _=s.getBoundingClientRect(),W=2*Math.tan(D.degToRad(22.5))*6/p,q=Math.min(1,Math.max(0,-_.top/_.height)),A=(p/2-(innerHeight/2-_.top))*W,me=Y?1:1-Math.exp(-w*2.5);z+=(q-z)*me,u=u===null?A:u+(A-u)*(Y?1:1-Math.exp(-w*6)),M.rotation.y=ue+z*Math.PI*2,b.uFocusY.value=u,b.uBand.value=innerHeight*.32*W,d.position.set(-1.6,u+.6,4.2),d.target.position.set(0,u,0),i.render(a,r),Math.abs(q-z)>1e-4||Math.abs(A-u)>1e-4?E():T=0};function E(){!S&&G&&(S=requestAnimationFrame(de))}new IntersectionObserver(([t])=>{G=t.isIntersecting,E()}).observe(s),new ResizeObserver(P).observe(s),addEventListener("resize",P),addEventListener("scroll",E,{passive:!0}),P(),k(),requestAnimationFrame(()=>l.classList.remove("opacity-0"))}export{ve as default};
