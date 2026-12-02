import{a as se,b as ne}from"./three-YGUWIXG7.js";import{F as $,Fa as te,G as U,Ga as oe,H as E,I as z,T as m,Y as V,c as W,e as q,ea as X,g as N,ha as I,ia as L,ja as J,sa as K,ua as Q,va as Z,wa as ee,y as A,ya as D}from"./three-FVP35ZZO.js";var H=class extends z{constructor(){super(),this.name="RoomEnvironment",this.position.y=-3.5;let t=new X;t.deleteAttribute("uv");let o=new I({side:q}),l=new I,i=new ee(16777215,900,28,2);i.position.set(.418,16.199,.3),this.add(i);let r=new m(t,o);r.position.set(-.757,13.219,.717),r.scale.set(31.713,28.305,28.591),this.add(r);let a=new V(t,l,6),e=new $;e.position.set(-10.906,2.009,1.846),e.rotation.set(0,-.195,0),e.scale.set(2.328,7.905,4.651),e.updateMatrix(),a.setMatrixAt(0,e.matrix),e.position.set(-5.607,-.754,-.758),e.rotation.set(0,.994,0),e.scale.set(1.97,1.534,3.955),e.updateMatrix(),a.setMatrixAt(1,e.matrix),e.position.set(6.167,.857,7.803),e.rotation.set(0,.561,0),e.scale.set(3.927,6.285,3.687),e.updateMatrix(),a.setMatrixAt(2,e.matrix),e.position.set(-2.017,.018,6.124),e.rotation.set(0,.333,0),e.scale.set(2.002,4.566,2.064),e.updateMatrix(),a.setMatrixAt(3,e.matrix),e.position.set(2.291,-.756,-2.621),e.rotation.set(0,-.286,0),e.scale.set(1.546,1.552,1.496),e.updateMatrix(),a.setMatrixAt(4,e.matrix),e.position.set(-2.193,-.369,-5.547),e.rotation.set(0,.516,0),e.scale.set(3.875,3.487,2.986),e.updateMatrix(),a.setMatrixAt(5,e.matrix),this.add(a);let c=new m(t,y(50));c.position.set(-16.116,14.37,8.208),c.scale.set(.1,2.428,2.739),this.add(c);let h=new m(t,y(50));h.position.set(-16.109,18.021,-8.207),h.scale.set(.1,2.425,2.751),this.add(h);let f=new m(t,y(17));f.position.set(14.904,12.198,-1.832),f.scale.set(.15,4.265,6.331),this.add(f);let g=new m(t,y(43));g.position.set(-.462,8.89,14.52),g.scale.set(4.38,5.441,.088),this.add(g);let u=new m(t,y(20));u.position.set(3.235,11.486,-12.541),u.scale.set(2.5,2,.1),this.add(u);let x=new m(t,y(100));x.position.set(0,20,0),x.scale.set(1,.1,1),this.add(x)}dispose(){let t=new Set;this.traverse(o=>{o.isMesh&&(t.add(o.geometry),t.add(o.material))});for(let o of t)o.dispose()}};function y(s){return new J({color:0,emissive:16777215,emissiveIntensity:s})}var ae=`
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
}`;var de=s=>new URL(`../../3d/${s}`,import.meta.url).href,ie=.72,pe=2.36,me=28,j={uFocusY:{value:0},uBand:{value:1},uRim:{value:.55},uRimColor:{value:new E("#FFE9C9")}};function re(s,t){return s.onBeforeCompile=o=>{Object.assign(o.uniforms,j,{uBump:{value:t.bump},uMottle:{value:t.mottle}}),o.vertexShader=o.vertexShader.replace("#include <common>",`#include <common>
varying float vWorldY;
varying vec3 vObjPos;`).replace("#include <project_vertex>",`#include <project_vertex>
vWorldY = (modelMatrix * vec4(transformed, 1.0)).y;
vObjPos = position;`),o.fragmentShader=o.fragmentShader.replace("#include <common>",`#include <common>
varying float vWorldY;
varying vec3 vObjPos;
uniform float uFocusY, uBand, uRim, uBump, uMottle;
uniform vec3 uRimColor;
${ae}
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
totalEmissiveRadiance += uRimColor * uRim * hhBand * hhRim;`)},s}async function ue(s){let t=s.querySelector("[data-spine-anchor]"),o=s.querySelector("[data-hero-3d]");if(!t||!o)return;let l=document.createElement("div");l.className="absolute left-1/2 -translate-x-1/2 top-0 pointer-events-none opacity-0 transition-opacity duration-700",o.append(l);let i=new oe({antialias:!0,alpha:!0});i.toneMapping=N,i.shadowMap.enabled=!0,i.shadowMap.type=W,l.append(i.domElement);let r=new z,a=new Q(45,1,.1,100);a.position.set(0,0,6),r.add(new K("#FFFFFF","#1B3B2B",.5));let e=new Z("#FFF6E8",1.4,0,.32,1,0);r.add(e,e.target);let c=new D("#FFF8EE",1.7);c.position.set(-4,3,5),c.castShadow=!0,c.shadow.mapSize.set(2048,2048),c.shadow.bias=-4e-4,c.shadow.normalBias=.02,Object.assign(c.shadow.camera,{left:-3,right:3,top:3,bottom:-3});let h=new D("#E8EFEA",.4);h.position.set(5,1,-3),r.add(c,h);let f=re(new L({color:"#E3D6BC",roughness:.42,metalness:0,clearcoat:.55,clearcoatRoughness:.22,sheen:.5,sheenColor:new E("#FFF1DC"),sheenRoughness:.45,transmission:.06,thickness:.6,attenuationColor:new E("#C9A27A"),attenuationDistance:.8,envMapIntensity:.75,vertexColors:!0}),{bump:.7,mottle:.09}),g=re(new L({color:"#CFDCE3",roughness:.3,metalness:0,clearcoat:.8,clearcoatRoughness:.15,transmission:.22,thickness:.4,attenuationColor:new E("#9FB9CC"),attenuationDistance:.6,envMapIntensity:.8,vertexColors:!0}),{bump:.25,mottle:.04}),u=await new se().setMeshoptDecoder(ne).loadAsync(de("spine.glb")),x=new te(i);r.environment=x.fromScene(new H,.04).texture,r.environmentIntensity=.9,x.dispose(),u.scene.traverse(n=>{n.isMesh&&(n.material=/disc/i.test(n.name)?g:f,n.castShadow=n.receiveShadow=!0)}),u.scene.position.y=-ie/2;let M=new U;M.add(u.scene),r.add(M);let R=1,d=1,b=0,v=1,P=()=>{b=t.getBoundingClientRect().bottom-s.getBoundingClientRect().top+me,v=Math.min(innerHeight*.68,620),s.style.minHeight=`${Math.ceil(b+v+40)}px`,R=Math.round(Math.min(v*.62,innerWidth)),d=Math.round(b+v+24),l.style.width=`${R}px`,l.style.height=`${d}px`;let n=Math.min(2,Math.max(1,Math.round((devicePixelRatio||1)*4)/4));i.setPixelRatio(n),i.setSize(R,d),a.aspect=R/d,a.updateProjectionMatrix();let w=2*Math.tan(A.degToRad(22.5))*6/d;M.scale.setScalar(v*w/ie),M.position.y=(d/2-(b+v/2))*w,C()},O=matchMedia("(prefers-reduced-motion: reduce)").matches,F=0,p=null,T=0,S=0,Y=!0,ce=n=>{S=0;let w=Math.min((n-(T||n))/1e3,.1);T=n;let B=s.getBoundingClientRect(),G=2*Math.tan(A.degToRad(22.5))*6/d,k=Math.min(1,Math.max(0,-B.top/B.height)),_=(d/2-(innerHeight/2-B.top))*G,le=O?1:1-Math.exp(-w*2.5);F+=(k-F)*le,p=p===null?_:p+(_-p)*(O?1:1-Math.exp(-w*6)),M.rotation.y=pe+F*Math.PI*2,j.uFocusY.value=p,j.uBand.value=innerHeight*.32*G,e.position.set(-1.6,p+.6,4.2),e.target.position.set(0,p,0),i.render(r,a),Math.abs(k-F)>1e-4||Math.abs(_-p)>1e-4?C():T=0};function C(){!S&&Y&&(S=requestAnimationFrame(ce))}new IntersectionObserver(([n])=>{Y=n.isIntersecting,C()}).observe(s),new ResizeObserver(P).observe(s),addEventListener("resize",P),addEventListener("scroll",C,{passive:!0}),P(),requestAnimationFrame(()=>l.classList.remove("opacity-0"))}export{ue as default};
