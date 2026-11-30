import{a as Vt,b as Ht}from"./three-GSGYPB5Q.js";import{$ as j,$a as Ot,A as Je,Ba as Dt,D as xt,Da as k,E as et,Ea as W,F as G,Fa as bt,G as Mt,H as _t,Ha as at,I as St,Ia as At,P as Et,Q as Pt,Qa as Nt,R as tt,S as K,Sa as Ut,U as te,Ua as Ft,V as Tt,Va as It,X as J,Xa as zt,Y as ie,Ya as st,_ as wt,aa as Rt,c as ct,ca as me,ea as it,eb as Lt,fb as Bt,g as H,ga as yt,h as ht,i as pe,j as ue,k as $e,l as Ze,m as dt,n as ft,na as Ct,o as pt,p as ut,q as mt,qa as we,r as Te,s as vt,t as gt,u as ee,x as Ke}from"./three-JAPAAW2X.js";var Re=class extends Nt{constructor(e){super(e),this.type=G}parse(e){let o=function(r,n){switch(r){case 1:throw new Error("THREE.HDRLoader: Read Error: "+(n||""));case 2:throw new Error("THREE.HDRLoader: Write Error: "+(n||""));case 3:throw new Error("THREE.HDRLoader: Bad File Format: "+(n||""));default:case 4:throw new Error("THREE.HDRLoader: Memory Error: "+(n||""))}},I=function(r,n,c){n=n||1024;let p=r.pos,g=-1,f=0,u="",m=String.fromCharCode.apply(null,new Uint16Array(r.subarray(p,p+128)));for(;0>(g=m.indexOf(`
`))&&f<n&&p<r.byteLength;)u+=m,f+=m.length,p+=128,m=String.fromCharCode.apply(null,new Uint16Array(r.subarray(p,p+128)));return-1<g?(c!==!1&&(r.pos+=f+g+1),u+m.slice(0,g)):!1},z=function(r){let n=/^#\?(\S+)/,c=/^\s*GAMMA\s*=\s*(\d+(\.\d+)?)\s*$/,d=/^\s*EXPOSURE\s*=\s*(\d+(\.\d+)?)\s*$/,p=/^\s*FORMAT=(\S+)\s*$/,g=/^\s*\-Y\s+(\d+)\s+\+X\s+(\d+)\s*$/,f={valid:0,string:"",comments:"",programtype:"RGBE",format:"",gamma:1,exposure:1,width:0,height:0},u,m;for((r.pos>=r.byteLength||!(u=I(r)))&&o(1,"no header found"),(m=u.match(n))||o(3,"bad initial token"),f.valid|=1,f.programtype=m[1],f.string+=u+`
`;u=I(r),u!==!1;){if(f.string+=u+`
`,u.charAt(0)==="#"){f.comments+=u+`
`;continue}if((m=u.match(c))&&(f.gamma=parseFloat(m[1])),(m=u.match(d))&&(f.exposure=parseFloat(m[1])),(m=u.match(p))&&(f.valid|=2,f.format=m[1]),(m=u.match(g))&&(f.valid|=4,f.height=parseInt(m[1],10),f.width=parseInt(m[2],10)),f.valid&2&&f.valid&4)break}return f.valid&2||o(3,"missing format specifier"),f.valid&4||o(3,"missing image size specifier"),f},w=function(r,n,c){let d=n;if(d<8||d>32767||r[0]!==2||r[1]!==2||r[2]&128)return new Uint8Array(r);d!==(r[2]<<8|r[3])&&o(3,"wrong scanline width");let p=new Uint8Array(4*n*c);p.length||o(4,"unable to allocate buffer space");let g=0,f=0,u=4*d,m=new Uint8Array(4),F=new Uint8Array(u),B=c;for(;B>0&&f<r.byteLength;){f+4>r.byteLength&&o(1),m[0]=r[f++],m[1]=r[f++],m[2]=r[f++],m[3]=r[f++],(m[0]!=2||m[1]!=2||(m[2]<<8|m[3])!=d)&&o(3,"bad rgbe scanline format");let P=0,D;for(;P<u&&f<r.byteLength;){D=r[f++];let N=D>128;if(N&&(D-=128),(D===0||P+D>u)&&o(3,"bad scanline data"),N){let O=r[f++];for(let Z=0;Z<D;Z++)F[P++]=O}else F.set(r.subarray(f,f+D),P),P+=D,f+=D}let V=d;for(let N=0;N<V;N++){let O=0;p[g]=F[N+O],O+=d,p[g+1]=F[N+O],O+=d,p[g+2]=F[N+O],O+=d,p[g+3]=F[N+O],g+=4}B--}return p},A=function(r,n,c,d){let p=r[n+3],g=Math.pow(2,p-128)/255;c[d+0]=r[n+0]*g,c[d+1]=r[n+1]*g,c[d+2]=r[n+2]*g,c[d+3]=1},C=function(r,n,c,d){let p=r[n+3],g=Math.pow(2,p-128)/255;c[d+0]=me.toHalfFloat(Math.min(r[n+0]*g,65504)),c[d+1]=me.toHalfFloat(Math.min(r[n+1]*g,65504)),c[d+2]=me.toHalfFloat(Math.min(r[n+2]*g,65504)),c[d+3]=me.toHalfFloat(1)},R=new Uint8Array(e);R.pos=0;let b=z(R),S=b.width,x=b.height,M=w(R.subarray(R.pos),S,x),E,y,T;switch(this.type){case et:T=M.length/4;let r=new Float32Array(T*4);for(let c=0;c<T;c++)A(M,c*4,r,c*4);E=r,y=et;break;case G:T=M.length/4;let n=new Uint16Array(T*4);for(let c=0;c<T;c++)C(M,c*4,n,c*4);E=n,y=G;break;default:throw new Error("THREE.HDRLoader: Unsupported type: "+this.type)}return{width:S,height:x,data:E,header:b.string,gamma:b.gamma,exposure:b.exposure,type:y,colorSpace:Et,minFilter:Je,magFilter:Je,generateMipmaps:!1,flipY:!0}}setDataType(e){return this.type=e,this}};var ae={name:"CopyShader",uniforms:{tDiffuse:{value:null},opacity:{value:1}},vertexShader:`

		varying vec2 vUv;

		void main() {

			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );

		}`,fragmentShader:`

		uniform float opacity;

		uniform sampler2D tDiffuse;

		varying vec2 vUv;

		void main() {

			vec4 texel = texture2D( tDiffuse, vUv );
			gl_FragColor = opacity * texel;


		}`};var L=class{constructor(){this.isPass=!0,this.enabled=!0,this.needsSwap=!0,this.clear=!1,this.renderToScreen=!1}setSize(){}render(){console.error("THREE.Pass: .render() must be implemented in derived pass.")}dispose(){}},Kt=new zt(-1,1,1,-1,0,1),ot=class extends yt{constructor(){super(),this.setAttribute("position",new it([-1,3,0,-1,-1,0,3,-1,0],3)),this.setAttribute("uv",new it([0,2,0,0,2,0],2))}},Jt=new ot,$=class{constructor(e){this._mesh=new Ct(Jt,e)}dispose(){this._mesh.geometry.dispose()}render(e){e.render(this._mesh,Kt)}get material(){return this._mesh.material}set material(e){this._mesh.material=e}};var ye=class extends L{constructor(e,t="tDiffuse"){super(),this.textureID=t,this.uniforms=null,this.material=null,e instanceof W?(this.uniforms=e.uniforms,this.material=e):e&&(this.uniforms=k.clone(e.uniforms),this.material=new W({name:e.name!==void 0?e.name:"unspecified",defines:Object.assign({},e.defines),uniforms:this.uniforms,vertexShader:e.vertexShader,fragmentShader:e.fragmentShader})),this._fsQuad=new $(this.material)}render(e,t,s){this.uniforms[this.textureID]&&(this.uniforms[this.textureID].value=s.texture),this._fsQuad.material=this.material,this.renderToScreen?(e.setRenderTarget(null),this._fsQuad.render(e)):(e.setRenderTarget(t),this.clear&&e.clear(e.autoClearColor,e.autoClearDepth,e.autoClearStencil),this._fsQuad.render(e))}dispose(){this.material.dispose(),this._fsQuad.dispose()}};var ve=class extends L{constructor(e,t){super(),this.scene=e,this.camera=t,this.clear=!0,this.needsSwap=!1,this.inverse=!1}render(e,t,s){let i=e.getContext(),a=e.state;a.buffers.color.setMask(!1),a.buffers.depth.setMask(!1),a.buffers.color.setLocked(!0),a.buffers.depth.setLocked(!0);let o,l;this.inverse?(o=0,l=1):(o=1,l=0),a.buffers.stencil.setTest(!0),a.buffers.stencil.setOp(i.REPLACE,i.REPLACE,i.REPLACE),a.buffers.stencil.setFunc(i.ALWAYS,o,4294967295),a.buffers.stencil.setClear(l),a.buffers.stencil.setLocked(!0),e.setRenderTarget(s),this.clear&&e.clear(),e.render(this.scene,this.camera),e.setRenderTarget(t),this.clear&&e.clear(),e.render(this.scene,this.camera),a.buffers.color.setLocked(!1),a.buffers.depth.setLocked(!1),a.buffers.color.setMask(!0),a.buffers.depth.setMask(!0),a.buffers.stencil.setLocked(!1),a.buffers.stencil.setFunc(i.EQUAL,1,4294967295),a.buffers.stencil.setOp(i.KEEP,i.KEEP,i.KEEP),a.buffers.stencil.setLocked(!0)}},Ce=class extends L{constructor(){super(),this.needsSwap=!1}render(e){e.state.buffers.stencil.setLocked(!1),e.state.buffers.stencil.setTest(!1)}};var De=class{constructor(e,t){if(this.renderer=e,this._pixelRatio=e.getPixelRatio(),t===void 0){let s=e.getSize(new K);this._width=s.width,this._height=s.height,t=new J(this._width*this._pixelRatio,this._height*this._pixelRatio,{type:G}),t.texture.name="EffectComposer.rt1"}else this._width=t.width,this._height=t.height;this.renderTarget1=t,this.renderTarget2=t.clone(),this.renderTarget2.texture.name="EffectComposer.rt2",this.writeBuffer=this.renderTarget1,this.readBuffer=this.renderTarget2,this.renderToScreen=!0,this.passes=[],this.copyPass=new ye(ae),this.copyPass.material.blending=H,this.timer=new Ot}swapBuffers(){let e=this.readBuffer;this.readBuffer=this.writeBuffer,this.writeBuffer=e}addPass(e){this.passes.push(e),e.setSize(this._width*this._pixelRatio,this._height*this._pixelRatio)}insertPass(e,t){this.passes.splice(t,0,e),e.setSize(this._width*this._pixelRatio,this._height*this._pixelRatio)}removePass(e){let t=this.passes.indexOf(e);t!==-1&&this.passes.splice(t,1)}isLastEnabledPass(e){for(let t=e+1;t<this.passes.length;t++)if(this.passes[t].enabled)return!1;return!0}render(e){this.timer.update(),e===void 0&&(e=this.timer.getDelta());let t=this.renderer.getRenderTarget(),s=!1;for(let i=0,a=this.passes.length;i<a;i++){let o=this.passes[i];if(o.enabled!==!1){if(o.renderToScreen=this.renderToScreen&&this.isLastEnabledPass(i),o.render(this.renderer,this.writeBuffer,this.readBuffer,e,s),o.needsSwap){if(s){let l=this.renderer.getContext(),_=this.renderer.state.buffers.stencil;_.setFunc(l.NOTEQUAL,1,4294967295),this.copyPass.render(this.renderer,this.writeBuffer,this.readBuffer,e),_.setFunc(l.EQUAL,1,4294967295)}this.swapBuffers()}ve!==void 0&&(o instanceof ve?s=!0:o instanceof Ce&&(s=!1))}}this.renderer.setRenderTarget(t)}reset(e){if(e===void 0){let t=this.renderer.getSize(new K);this._pixelRatio=this.renderer.getPixelRatio(),this._width=t.width,this._height=t.height,e=this.renderTarget1.clone(),e.setSize(this._width*this._pixelRatio,this._height*this._pixelRatio)}this.renderTarget1.dispose(),this.renderTarget2.dispose(),this.renderTarget1=e,this.renderTarget2=e.clone(),this.writeBuffer=this.renderTarget1,this.readBuffer=this.renderTarget2}setSize(e,t){this._width=e,this._height=t;let s=this._width*this._pixelRatio,i=this._height*this._pixelRatio;this.renderTarget1.setSize(s,i),this.renderTarget2.setSize(s,i);for(let a=0;a<this.passes.length;a++)this.passes[a].setSize(s,i)}setPixelRatio(e){this._pixelRatio=e,this.setSize(this._width,this._height)}dispose(){this.renderTarget1.dispose(),this.renderTarget2.dispose(),this.copyPass.dispose()}};var be=class extends L{constructor(e,t,s=null,i=null,a=null){super(),this.scene=e,this.camera=t,this.overrideMaterial=s,this.clearColor=i,this.clearAlpha=a,this.clear=!0,this.clearDepth=!1,this.needsSwap=!1,this.isRenderPass=!0,this._oldClearColor=new j}render(e,t,s){let i=e.autoClear;e.autoClear=!1;let a,o;this.overrideMaterial!==null&&(o=this.scene.overrideMaterial,this.scene.overrideMaterial=this.overrideMaterial),this.clearColor!==null&&(e.getClearColor(this._oldClearColor),e.setClearColor(this.clearColor,e.getClearAlpha())),this.clearAlpha!==null&&(a=e.getClearAlpha(),e.setClearAlpha(this.clearAlpha)),this.clearDepth==!0&&e.clearDepth(),e.setRenderTarget(this.renderToScreen?null:s),this.clear===!0&&e.clear(e.autoClearColor,e.autoClearDepth,e.autoClearStencil),e.render(this.scene,this.camera),this.clearColor!==null&&e.setClearColor(this._oldClearColor),this.clearAlpha!==null&&e.setClearAlpha(a),this.overrideMaterial!==null&&(this.scene.overrideMaterial=o),e.autoClear=i}};var ge={name:"GTAOShader",defines:{PERSPECTIVE_CAMERA:1,SAMPLES:16,NORMAL_VECTOR_TYPE:1,SCREEN_SPACE_RADIUS:0,SCREEN_SPACE_RADIUS_SCALE:100,SCENE_CLIP_BOX:0},uniforms:{tNormal:{value:null},tDepth:{value:null},tNoise:{value:null},resolution:{value:new K},cameraNear:{value:null},cameraFar:{value:null},cameraProjectionMatrix:{value:new ie},cameraProjectionMatrixInverse:{value:new ie},cameraWorldMatrix:{value:new ie},radius:{value:.25},distanceExponent:{value:1},thickness:{value:1},distanceFallOff:{value:1},scale:{value:1},sceneBoxMin:{value:new te(-1,-1,-1)},sceneBoxMax:{value:new te(1,1,1)}},vertexShader:`

		varying vec2 vUv;

		void main() {
			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
		}`,fragmentShader:`
		varying vec2 vUv;
		uniform highp sampler2D tNormal;
		uniform highp sampler2D tDepth;
		uniform sampler2D tNoise;
		uniform vec2 resolution;
		uniform float cameraNear;
		uniform float cameraFar;
		uniform mat4 cameraProjectionMatrix;
		uniform mat4 cameraProjectionMatrixInverse;
		uniform mat4 cameraWorldMatrix;
		uniform float radius;
		uniform float distanceExponent;
		uniform float thickness;
		uniform float distanceFallOff;
		uniform float scale;
		#if SCENE_CLIP_BOX == 1
			uniform vec3 sceneBoxMin;
			uniform vec3 sceneBoxMax;
		#endif

		#include <common>
		#include <packing>

		#ifndef FRAGMENT_OUTPUT
		#define FRAGMENT_OUTPUT vec4(vec3(ao), 1.)
		#endif

		vec3 getViewPosition( const in vec2 screenPosition, const in float depth ) {
			#ifdef USE_REVERSED_DEPTH_BUFFER
				vec4 clipSpacePosition = vec4( vec2( screenPosition ) * 2.0 - 1.0, depth, 1.0 );
			#else
				vec4 clipSpacePosition = vec4( vec3( screenPosition, depth ) * 2.0 - 1.0, 1.0 );
			#endif
			vec4 viewSpacePosition = cameraProjectionMatrixInverse * clipSpacePosition;
			return viewSpacePosition.xyz / viewSpacePosition.w;
		}

		float getDepth(const vec2 uv) {
			return textureLod(tDepth, uv.xy, 0.0).r;
		}

		float fetchDepth(const ivec2 uv) {
			return texelFetch(tDepth, uv.xy, 0).r;
		}

		float getViewZ(const in float depth) {
			#if PERSPECTIVE_CAMERA == 1
				return perspectiveDepthToViewZ(depth, cameraNear, cameraFar);
			#else
				return orthographicDepthToViewZ(depth, cameraNear, cameraFar);
			#endif
		}

		vec3 computeNormalFromDepth(const vec2 uv) {
			vec2 size = vec2(textureSize(tDepth, 0));
			ivec2 p = ivec2(uv * size);
			float c0 = fetchDepth(p);
			float l2 = fetchDepth(p - ivec2(2, 0));
			float l1 = fetchDepth(p - ivec2(1, 0));
			float r1 = fetchDepth(p + ivec2(1, 0));
			float r2 = fetchDepth(p + ivec2(2, 0));
			float b2 = fetchDepth(p - ivec2(0, 2));
			float b1 = fetchDepth(p - ivec2(0, 1));
			float t1 = fetchDepth(p + ivec2(0, 1));
			float t2 = fetchDepth(p + ivec2(0, 2));
			float dl = abs((2.0 * l1 - l2) - c0);
			float dr = abs((2.0 * r1 - r2) - c0);
			float db = abs((2.0 * b1 - b2) - c0);
			float dt = abs((2.0 * t1 - t2) - c0);
			vec3 ce = getViewPosition(uv, c0).xyz;
			vec3 dpdx = (dl < dr) ? ce - getViewPosition((uv - vec2(1.0 / size.x, 0.0)), l1).xyz : -ce + getViewPosition((uv + vec2(1.0 / size.x, 0.0)), r1).xyz;
			vec3 dpdy = (db < dt) ? ce - getViewPosition((uv - vec2(0.0, 1.0 / size.y)), b1).xyz : -ce + getViewPosition((uv + vec2(0.0, 1.0 / size.y)), t1).xyz;
			return normalize(cross(dpdx, dpdy));
		}

		vec3 getViewNormal(const vec2 uv) {
			#if NORMAL_VECTOR_TYPE == 2
				return normalize(textureLod(tNormal, uv, 0.).rgb);
			#elif NORMAL_VECTOR_TYPE == 1
				return unpackRGBToNormal(textureLod(tNormal, uv, 0.).rgb);
			#else
				return computeNormalFromDepth(uv);
			#endif
		}

		vec3 getSceneUvAndDepth(vec3 sampleViewPos) {
			vec4 sampleClipPos = cameraProjectionMatrix * vec4(sampleViewPos, 1.);
			vec2 sampleUv = sampleClipPos.xy / sampleClipPos.w * 0.5 + 0.5;
			float sampleSceneDepth = getDepth(sampleUv);
			return vec3(sampleUv, sampleSceneDepth);
		}

		void main() {
			float depth = getDepth(vUv.xy);

			#ifdef USE_REVERSED_DEPTH_BUFFER
				if (depth <= 0.0) {
					discard;
					return;
				}
			#else
				if (depth >= 1.0) {
					discard;
					return;
				}
			#endif
			
			vec3 viewPos = getViewPosition(vUv, depth);
			vec3 viewNormal = getViewNormal(vUv);

			float radiusToUse = radius;
			float distanceFalloffToUse = thickness;
			#if SCREEN_SPACE_RADIUS == 1
				float radiusScale = getViewPosition(vec2(0.5 + float(SCREEN_SPACE_RADIUS_SCALE) / resolution.x, 0.0), depth).x;
				radiusToUse *= radiusScale;
				distanceFalloffToUse *= radiusScale;
			#endif

			#if SCENE_CLIP_BOX == 1
				vec3 worldPos = (cameraWorldMatrix * vec4(viewPos, 1.0)).xyz;
				float boxDistance = length(max(vec3(0.0), max(sceneBoxMin - worldPos, worldPos - sceneBoxMax)));
				if (boxDistance > radiusToUse) {
					discard;
					return;
				}
			#endif

			vec2 noiseResolution = vec2(textureSize(tNoise, 0));
			vec2 noiseUv = vUv * resolution / noiseResolution;
			vec4 noiseTexel = textureLod(tNoise, noiseUv, 0.0);
			vec3 randomVec = noiseTexel.xyz * 2.0 - 1.0;
			vec3 tangent = normalize(vec3(randomVec.xy, 0.));
			vec3 bitangent = vec3(-tangent.y, tangent.x, 0.);
			mat3 kernelMatrix = mat3(tangent, bitangent, vec3(0., 0., 1.));

			const int DIRECTIONS = SAMPLES < 30 ? 3 : 5;
			const int STEPS = (SAMPLES + DIRECTIONS - 1) / DIRECTIONS;
			float ao = 0.0;
			for (int i = 0; i < DIRECTIONS; ++i) {

				float angle = float(i) / float(DIRECTIONS) * PI;
				vec4 sampleDir = vec4(cos(angle), sin(angle), 0., 0.5 + 0.5 * noiseTexel.w);
				sampleDir.xyz = normalize(kernelMatrix * sampleDir.xyz);

				#if PERSPECTIVE_CAMERA == 1
					vec3 viewDir = normalize(-viewPos.xyz);
				#else
					vec3 viewDir = vec3(0., 0., 1.);
				#endif
				vec3 sliceBitangent = normalize(cross(sampleDir.xyz, viewDir));
				vec3 sliceTangent = cross(sliceBitangent, viewDir);
				vec3 normalInSlice = normalize(viewNormal - sliceBitangent * dot(viewNormal, sliceBitangent));

				vec3 tangentToNormalInSlice = cross(normalInSlice, sliceBitangent);
				vec2 cosHorizons = vec2(dot(viewDir, tangentToNormalInSlice), dot(viewDir, -tangentToNormalInSlice));

				for (int j = 0; j < STEPS; ++j) {
					vec3 sampleViewOffset = sampleDir.xyz * radiusToUse * sampleDir.w * pow(float(j + 1) / float(STEPS), distanceExponent);

					vec3 sampleSceneUvDepth = getSceneUvAndDepth(viewPos + sampleViewOffset);
					vec3 sampleSceneViewPos = getViewPosition(sampleSceneUvDepth.xy, sampleSceneUvDepth.z);
					vec3 viewDelta = sampleSceneViewPos - viewPos;
					if (abs(viewDelta.z) < thickness) {
						float sampleCosHorizon = dot(viewDir, normalize(viewDelta));
						cosHorizons.x += max(0., (sampleCosHorizon - cosHorizons.x) * mix(1., 2. / float(j + 2), distanceFallOff));
					}

					sampleSceneUvDepth = getSceneUvAndDepth(viewPos - sampleViewOffset);
					sampleSceneViewPos = getViewPosition(sampleSceneUvDepth.xy, sampleSceneUvDepth.z);
					viewDelta = sampleSceneViewPos - viewPos;
					if (abs(viewDelta.z) < thickness) {
						float sampleCosHorizon = dot(viewDir, normalize(viewDelta));
						cosHorizons.y += max(0., (sampleCosHorizon - cosHorizons.y) * mix(1., 2. / float(j + 2), distanceFallOff));
					}
				}

				vec2 sinHorizons = sqrt(1. - cosHorizons * cosHorizons);
				float nx = dot(normalInSlice, sliceTangent);
				float ny = dot(normalInSlice, viewDir);
				float nxb = 1. / 2. * (acos(cosHorizons.y) - acos(cosHorizons.x) + sinHorizons.x * cosHorizons.x - sinHorizons.y * cosHorizons.y);
				float nyb = 1. / 2. * (2. - cosHorizons.x * cosHorizons.x - cosHorizons.y * cosHorizons.y);
				float occlusion = nx * nxb + ny * nyb;
				ao += occlusion;
			}

			ao = clamp(ao / float(DIRECTIONS), 0., 1.);
		#if SCENE_CLIP_BOX == 1
			ao = mix(ao, 1., smoothstep(0., radiusToUse, boxDistance));
		#endif
			ao = pow(ao, scale);

			gl_FragColor = FRAGMENT_OUTPUT;
		}`},xe={name:"GTAODepthShader",defines:{PERSPECTIVE_CAMERA:1},uniforms:{tDepth:{value:null},cameraNear:{value:null},cameraFar:{value:null}},vertexShader:`
		varying vec2 vUv;

		void main() {
			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
		}`,fragmentShader:`
		uniform sampler2D tDepth;
		uniform float cameraNear;
		uniform float cameraFar;
		varying vec2 vUv;

		#include <packing>

		float getLinearDepth( const in vec2 screenPosition ) {
			#if PERSPECTIVE_CAMERA == 1
				float fragCoordZ = texture2D( tDepth, screenPosition ).x;
				float viewZ = perspectiveDepthToViewZ( fragCoordZ, cameraNear, cameraFar );
				return viewZToOrthographicDepth( viewZ, cameraNear, cameraFar );
			#else
				return texture2D( tDepth, screenPosition ).x;
			#endif
		}

		void main() {
			float depth = getLinearDepth( vUv );
			gl_FragColor = vec4( vec3( 1.0 - depth ), 1.0 );

		}`},Ae={name:"GTAOBlendShader",uniforms:{tDiffuse:{value:null},intensity:{value:1}},vertexShader:`
		varying vec2 vUv;

		void main() {
			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
		}`,fragmentShader:`
		uniform float intensity;
		uniform sampler2D tDiffuse;
		varying vec2 vUv;

		void main() {
			vec4 texel = texture2D( tDiffuse, vUv );
			gl_FragColor = vec4(mix(vec3(1.), texel.rgb, intensity), texel.a);
		}`};function Gt(h=5){let e=Math.floor(h)%2===0?Math.floor(h)+1:Math.floor(h),t=ei(e),s=t.length,i=new Uint8Array(s*4);for(let o=0;o<s;++o){let l=t[o],_=2*Math.PI*l/s,v=new te(Math.cos(_),Math.sin(_),0).normalize();i[o*4]=(v.x*.5+.5)*255,i[o*4+1]=(v.y*.5+.5)*255,i[o*4+2]=127,i[o*4+3]=255}let a=new we(i,e,e);return a.wrapS=ee,a.wrapT=ee,a.needsUpdate=!0,a}function ei(h){let e=Math.floor(h)%2===0?Math.floor(h)+1:Math.floor(h),t=e*e,s=Array(t).fill(0),i=Math.floor(e/2),a=e-1;for(let o=1;o<=t;){if(i===-1&&a===e?(a=e-2,i=0):(a===e&&(a=0),i<0&&(i=e-1)),s[i*e+a]!==0){a-=2,i++;continue}else s[i*e+a]=o++;a++,i--}return s}var Me={name:"PoissonDenoiseShader",defines:{SAMPLES:16,SAMPLE_VECTORS:rt(16,2,1),NORMAL_VECTOR_TYPE:1},uniforms:{tDiffuse:{value:null},tNormal:{value:null},tDepth:{value:null},tNoise:{value:null},resolution:{value:new K},cameraProjectionMatrixInverse:{value:new ie},lumaPhi:{value:5},depthPhi:{value:5},normalPhi:{value:5},radius:{value:4},index:{value:0}},vertexShader:`

		varying vec2 vUv;

		void main() {
			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
		}`,fragmentShader:`

		varying vec2 vUv;

		uniform sampler2D tDiffuse;
		uniform sampler2D tNormal;
		uniform sampler2D tDepth;
		uniform sampler2D tNoise;
		uniform vec2 resolution;
		uniform mat4 cameraProjectionMatrixInverse;
		uniform float lumaPhi;
		uniform float depthPhi;
		uniform float normalPhi;
		uniform float radius;
		uniform int index;

		#include <common>
		#include <packing>

		#ifndef SAMPLE_LUMINANCE
		#define SAMPLE_LUMINANCE dot(vec3(0.2125, 0.7154, 0.0721), a)
		#endif

		#ifndef FRAGMENT_OUTPUT
		#define FRAGMENT_OUTPUT vec4(denoised, 1.)
		#endif

		float getLuminance(const in vec3 a) {
			return SAMPLE_LUMINANCE;
		}

		const vec3 poissonDisk[SAMPLES] = SAMPLE_VECTORS;

		vec3 getViewPosition( const in vec2 screenPosition, const in float depth ) {
			#ifdef USE_REVERSED_DEPTH_BUFFER
				vec4 clipSpacePosition = vec4( vec2( screenPosition ) * 2.0 - 1.0, depth, 1.0 );
			#else
				vec4 clipSpacePosition = vec4( vec3( screenPosition, depth ) * 2.0 - 1.0, 1.0 );
			#endif
			vec4 viewSpacePosition = cameraProjectionMatrixInverse * clipSpacePosition;
			return viewSpacePosition.xyz / viewSpacePosition.w;
		}

		float getDepth(const vec2 uv) {
			return textureLod(tDepth, uv.xy, 0.0).r;
		}

		float fetchDepth(const ivec2 uv) {
			return texelFetch(tDepth, uv.xy, 0).r;
		}

		vec3 computeNormalFromDepth(const vec2 uv) {
			vec2 size = vec2(textureSize(tDepth, 0));
			ivec2 p = ivec2(uv * size);
			float c0 = fetchDepth(p);
			float l2 = fetchDepth(p - ivec2(2, 0));
			float l1 = fetchDepth(p - ivec2(1, 0));
			float r1 = fetchDepth(p + ivec2(1, 0));
			float r2 = fetchDepth(p + ivec2(2, 0));
			float b2 = fetchDepth(p - ivec2(0, 2));
			float b1 = fetchDepth(p - ivec2(0, 1));
			float t1 = fetchDepth(p + ivec2(0, 1));
			float t2 = fetchDepth(p + ivec2(0, 2));
			float dl = abs((2.0 * l1 - l2) - c0);
			float dr = abs((2.0 * r1 - r2) - c0);
			float db = abs((2.0 * b1 - b2) - c0);
			float dt = abs((2.0 * t1 - t2) - c0);
			vec3 ce = getViewPosition(uv, c0).xyz;
			vec3 dpdx = (dl < dr) ?  ce - getViewPosition((uv - vec2(1.0 / size.x, 0.0)), l1).xyz
									: -ce + getViewPosition((uv + vec2(1.0 / size.x, 0.0)), r1).xyz;
			vec3 dpdy = (db < dt) ?  ce - getViewPosition((uv - vec2(0.0, 1.0 / size.y)), b1).xyz
									: -ce + getViewPosition((uv + vec2(0.0, 1.0 / size.y)), t1).xyz;
			return normalize(cross(dpdx, dpdy));
		}

		vec3 getViewNormal(const vec2 uv) {
		#if NORMAL_VECTOR_TYPE == 2
			return normalize(textureLod(tNormal, uv, 0.).rgb);
		#elif NORMAL_VECTOR_TYPE == 1
			return unpackRGBToNormal(textureLod(tNormal, uv, 0.).rgb);
		#else
			return computeNormalFromDepth(uv);
		#endif
		}

		void denoiseSample(in vec3 center, in vec3 viewNormal, in vec3 viewPos, in vec2 sampleUv, inout vec3 denoised, inout float totalWeight) {
			vec4 sampleTexel = textureLod(tDiffuse, sampleUv, 0.0);
			float sampleDepth = getDepth(sampleUv);
			vec3 sampleNormal = getViewNormal(sampleUv);
			vec3 neighborColor = sampleTexel.rgb;
			vec3 viewPosSample = getViewPosition(sampleUv, sampleDepth);

			float normalDiff = dot(viewNormal, sampleNormal);
			float normalSimilarity = pow(max(normalDiff, 0.), normalPhi);
			float lumaDiff = abs(getLuminance(neighborColor) - getLuminance(center));
			float lumaSimilarity = max(1.0 - lumaDiff / lumaPhi, 0.0);
			float depthDiff = abs(dot(viewPos - viewPosSample, viewNormal));
			float depthSimilarity = max(1. - depthDiff / depthPhi, 0.);
			float w = lumaSimilarity * depthSimilarity * normalSimilarity;

			denoised += w * neighborColor;
			totalWeight += w;
		}

		void main() {
			float depth = getDepth(vUv.xy);
			vec3 viewNormal = getViewNormal(vUv);
			if (depth == 1. || dot(viewNormal, viewNormal) == 0.) {
				discard;
				return;
			}
			vec4 texel = textureLod(tDiffuse, vUv, 0.0);
			vec3 center = texel.rgb;
			vec3 viewPos = getViewPosition(vUv, depth);

			vec2 noiseResolution = vec2(textureSize(tNoise, 0));
			vec2 noiseUv = vUv * resolution / noiseResolution;
			vec4 noiseTexel = textureLod(tNoise, noiseUv, 0.0);
      		vec2 noiseVec = vec2(sin(noiseTexel[index % 4] * 2. * PI), cos(noiseTexel[index % 4] * 2. * PI));
    		mat2 rotationMatrix = mat2(noiseVec.x, -noiseVec.y, noiseVec.x, noiseVec.y);

			float totalWeight = 1.0;
			vec3 denoised = texel.rgb;
			for (int i = 0; i < SAMPLES; i++) {
				vec3 sampleDir = poissonDisk[i];
				vec2 offset = rotationMatrix * (sampleDir.xy * (1. + sampleDir.z * (radius - 1.)) / resolution);
				vec2 sampleUv = vUv + offset;
				denoiseSample(center, viewNormal, viewPos, sampleUv, denoised, totalWeight);
			}

			if (totalWeight > 0.) {
				denoised /= totalWeight;
			}
			gl_FragColor = FRAGMENT_OUTPUT;
		}`};function rt(h,e,t){let s=ti(h,e,t),i="vec3[SAMPLES](";for(let a=0;a<h;a++){let o=s[a];i+=`vec3(${o.x}, ${o.y}, ${o.z})${a<h-1?",":")"}`}return i}function ti(h,e,t){let s=[];for(let i=0;i<h;i++){let a=2*Math.PI*e*i/h,o=Math.pow(i/(h-1),t);s.push(new te(Math.cos(a),Math.sin(a),o))}return s}var Ne=class{constructor(e=Math){this.grad3=[[1,1,0],[-1,1,0],[1,-1,0],[-1,-1,0],[1,0,1],[-1,0,1],[1,0,-1],[-1,0,-1],[0,1,1],[0,-1,1],[0,1,-1],[0,-1,-1]],this.grad4=[[0,1,1,1],[0,1,1,-1],[0,1,-1,1],[0,1,-1,-1],[0,-1,1,1],[0,-1,1,-1],[0,-1,-1,1],[0,-1,-1,-1],[1,0,1,1],[1,0,1,-1],[1,0,-1,1],[1,0,-1,-1],[-1,0,1,1],[-1,0,1,-1],[-1,0,-1,1],[-1,0,-1,-1],[1,1,0,1],[1,1,0,-1],[1,-1,0,1],[1,-1,0,-1],[-1,1,0,1],[-1,1,0,-1],[-1,-1,0,1],[-1,-1,0,-1],[1,1,1,0],[1,1,-1,0],[1,-1,1,0],[1,-1,-1,0],[-1,1,1,0],[-1,1,-1,0],[-1,-1,1,0],[-1,-1,-1,0]],this.p=[];for(let t=0;t<256;t++)this.p[t]=Math.floor(e.random()*256);this.perm=[];for(let t=0;t<512;t++)this.perm[t]=this.p[t&255];this.simplex=[[0,1,2,3],[0,1,3,2],[0,0,0,0],[0,2,3,1],[0,0,0,0],[0,0,0,0],[0,0,0,0],[1,2,3,0],[0,2,1,3],[0,0,0,0],[0,3,1,2],[0,3,2,1],[0,0,0,0],[0,0,0,0],[0,0,0,0],[1,3,2,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[1,2,0,3],[0,0,0,0],[1,3,0,2],[0,0,0,0],[0,0,0,0],[0,0,0,0],[2,3,0,1],[2,3,1,0],[1,0,2,3],[1,0,3,2],[0,0,0,0],[0,0,0,0],[0,0,0,0],[2,0,3,1],[0,0,0,0],[2,1,3,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[0,0,0,0],[2,0,1,3],[0,0,0,0],[0,0,0,0],[0,0,0,0],[3,0,1,2],[3,0,2,1],[0,0,0,0],[3,1,2,0],[2,1,0,3],[0,0,0,0],[0,0,0,0],[0,0,0,0],[3,1,0,2],[0,0,0,0],[3,2,0,1],[3,2,1,0]]}noise(e,t){let s,i,a,o=.5*(Math.sqrt(3)-1),l=(e+t)*o,_=Math.floor(e+l),v=Math.floor(t+l),U=(3-Math.sqrt(3))/6,I=(_+v)*U,z=_-I,w=v-I,A=e-z,C=t-w,R,b;A>C?(R=1,b=0):(R=0,b=1);let S=A-R+U,x=C-b+U,M=A-1+2*U,E=C-1+2*U,y=_&255,T=v&255,r=this.perm[y+this.perm[T]]%12,n=this.perm[y+R+this.perm[T+b]]%12,c=this.perm[y+1+this.perm[T+1]]%12,d=.5-A*A-C*C;d<0?s=0:(d*=d,s=d*d*this._dot(this.grad3[r],A,C));let p=.5-S*S-x*x;p<0?i=0:(p*=p,i=p*p*this._dot(this.grad3[n],S,x));let g=.5-M*M-E*E;return g<0?a=0:(g*=g,a=g*g*this._dot(this.grad3[c],M,E)),70*(s+i+a)}noise3d(e,t,s){let i,a,o,l,v=(e+t+s)*.3333333333333333,U=Math.floor(e+v),I=Math.floor(t+v),z=Math.floor(s+v),w=1/6,A=(U+I+z)*w,C=U-A,R=I-A,b=z-A,S=e-C,x=t-R,M=s-b,E,y,T,r,n,c;S>=x?x>=M?(E=1,y=0,T=0,r=1,n=1,c=0):S>=M?(E=1,y=0,T=0,r=1,n=0,c=1):(E=0,y=0,T=1,r=1,n=0,c=1):x<M?(E=0,y=0,T=1,r=0,n=1,c=1):S<M?(E=0,y=1,T=0,r=0,n=1,c=1):(E=0,y=1,T=0,r=1,n=1,c=0);let d=S-E+w,p=x-y+w,g=M-T+w,f=S-r+2*w,u=x-n+2*w,m=M-c+2*w,F=S-1+3*w,B=x-1+3*w,P=M-1+3*w,D=U&255,V=I&255,N=z&255,O=this.perm[D+this.perm[V+this.perm[N]]]%12,Z=this.perm[D+E+this.perm[V+y+this.perm[N+T]]]%12,Ee=this.perm[D+r+this.perm[V+n+this.perm[N+c]]]%12,Pe=this.perm[D+1+this.perm[V+1+this.perm[N+1]]]%12,q=.6-S*S-x*x-M*M;q<0?i=0:(q*=q,i=q*q*this._dot3(this.grad3[O],S,x,M));let Y=.6-d*d-p*p-g*g;Y<0?a=0:(Y*=Y,a=Y*Y*this._dot3(this.grad3[Z],d,p,g));let Q=.6-f*f-u*u-m*m;Q<0?o=0:(Q*=Q,o=Q*Q*this._dot3(this.grad3[Ee],f,u,m));let X=.6-F*F-B*B-P*P;return X<0?l=0:(X*=X,l=X*X*this._dot3(this.grad3[Pe],F,B,P)),32*(i+a+o+l)}noise4d(e,t,s,i){let a=this.grad4,o=this.simplex,l=this.perm,_=(Math.sqrt(5)-1)/4,v=(5-Math.sqrt(5))/20,U,I,z,w,A,C=(e+t+s+i)*_,R=Math.floor(e+C),b=Math.floor(t+C),S=Math.floor(s+C),x=Math.floor(i+C),M=(R+b+S+x)*v,E=R-M,y=b-M,T=S-M,r=x-M,n=e-E,c=t-y,d=s-T,p=i-r,g=n>c?32:0,f=n>d?16:0,u=c>d?8:0,m=n>p?4:0,F=c>p?2:0,B=d>p?1:0,P=g+f+u+m+F+B,D=o[P][0]>=3?1:0,V=o[P][1]>=3?1:0,N=o[P][2]>=3?1:0,O=o[P][3]>=3?1:0,Z=o[P][0]>=2?1:0,Ee=o[P][1]>=2?1:0,Pe=o[P][2]>=2?1:0,q=o[P][3]>=2?1:0,Y=o[P][0]>=1?1:0,Q=o[P][1]>=1?1:0,X=o[P][2]>=1?1:0,lt=o[P][3]>=1?1:0,Fe=n-D+v,Ie=c-V+v,ze=d-N+v,Oe=p-O+v,Le=n-Z+2*v,Be=c-Ee+2*v,Ve=d-Pe+2*v,He=p-q+2*v,Ge=n-Y+3*v,ke=c-Q+3*v,je=d-X+3*v,We=p-lt+3*v,qe=n-1+4*v,Ye=c-1+4*v,Qe=d-1+4*v,Xe=p-1+4*v,se=R&255,oe=b&255,re=S&255,ne=x&255,Yt=l[se+l[oe+l[re+l[ne]]]]%32,Qt=l[se+D+l[oe+V+l[re+N+l[ne+O]]]]%32,Xt=l[se+Z+l[oe+Ee+l[re+Pe+l[ne+q]]]]%32,$t=l[se+Y+l[oe+Q+l[re+X+l[ne+lt]]]]%32,Zt=l[se+1+l[oe+1+l[re+1+l[ne+1]]]]%32,le=.6-n*n-c*c-d*d-p*p;le<0?U=0:(le*=le,U=le*le*this._dot4(a[Yt],n,c,d,p));let ce=.6-Fe*Fe-Ie*Ie-ze*ze-Oe*Oe;ce<0?I=0:(ce*=ce,I=ce*ce*this._dot4(a[Qt],Fe,Ie,ze,Oe));let he=.6-Le*Le-Be*Be-Ve*Ve-He*He;he<0?z=0:(he*=he,z=he*he*this._dot4(a[Xt],Le,Be,Ve,He));let de=.6-Ge*Ge-ke*ke-je*je-We*We;de<0?w=0:(de*=de,w=de*de*this._dot4(a[$t],Ge,ke,je,We));let fe=.6-qe*qe-Ye*Ye-Qe*Qe-Xe*Xe;return fe<0?A=0:(fe*=fe,A=fe*fe*this._dot4(a[Zt],qe,Ye,Qe,Xe)),27*(U+I+z+w+A)}_dot(e,t,s){return e[0]*t+e[1]*s}_dot3(e,t,s,i){return e[0]*t+e[1]*s+e[2]*i}_dot4(e,t,s,i,a){return e[0]*t+e[1]*s+e[2]*i+e[3]*a}};var _e=class h extends L{constructor(e,t,s=512,i=512,a,o,l){super(),this.width=s,this.height=i,this.clear=!0,this.camera=t,this.scene=e,this.output=0,this._renderGBuffer=!0,this._visibilityCache=[],this.blendIntensity=1,this.pdRings=2,this.pdRadiusExponent=2,this.pdSamples=16,this.gtaoNoiseTexture=Gt(),this.pdNoiseTexture=this._generateNoise(),this.gtaoRenderTarget=new J(this.width,this.height,{type:G,depthBuffer:!1}),this.pdRenderTarget=this.gtaoRenderTarget.clone(),this.gtaoMaterial=new W({defines:Object.assign({},ge.defines),uniforms:k.clone(ge.uniforms),vertexShader:ge.vertexShader,fragmentShader:ge.fragmentShader,blending:H,depthTest:!1,depthWrite:!1}),this.gtaoMaterial.defines.PERSPECTIVE_CAMERA=this.camera.isPerspectiveCamera?1:0,this.gtaoMaterial.uniforms.tNoise.value=this.gtaoNoiseTexture,this.gtaoMaterial.uniforms.resolution.value.set(this.width,this.height),this.gtaoMaterial.uniforms.cameraNear.value=this.camera.near,this.gtaoMaterial.uniforms.cameraFar.value=this.camera.far,this.normalMaterial=new At,this.normalMaterial.blending=H,this.pdMaterial=new W({defines:Object.assign({},Me.defines),uniforms:k.clone(Me.uniforms),vertexShader:Me.vertexShader,fragmentShader:Me.fragmentShader,depthTest:!1,depthWrite:!1}),this.pdMaterial.uniforms.tDiffuse.value=this.gtaoRenderTarget.texture,this.pdMaterial.uniforms.tNoise.value=this.pdNoiseTexture,this.pdMaterial.uniforms.resolution.value.set(this.width,this.height),this.pdMaterial.uniforms.lumaPhi.value=10,this.pdMaterial.uniforms.depthPhi.value=2,this.pdMaterial.uniforms.normalPhi.value=3,this.pdMaterial.uniforms.radius.value=8,this.depthRenderMaterial=new W({defines:Object.assign({},xe.defines),uniforms:k.clone(xe.uniforms),vertexShader:xe.vertexShader,fragmentShader:xe.fragmentShader,blending:H}),this.depthRenderMaterial.uniforms.cameraNear.value=this.camera.near,this.depthRenderMaterial.uniforms.cameraFar.value=this.camera.far,this.copyMaterial=new W({uniforms:k.clone(ae.uniforms),vertexShader:ae.vertexShader,fragmentShader:ae.fragmentShader,transparent:!0,depthTest:!1,depthWrite:!1,blendSrc:Ze,blendDst:ue,blendEquation:pe,blendSrcAlpha:$e,blendDstAlpha:ue,blendEquationAlpha:pe}),this.blendMaterial=new W({uniforms:k.clone(Ae.uniforms),vertexShader:Ae.vertexShader,fragmentShader:Ae.fragmentShader,transparent:!0,depthTest:!1,depthWrite:!1,blending:ht,blendSrc:Ze,blendDst:ue,blendEquation:pe,blendSrcAlpha:$e,blendDstAlpha:ue,blendEquationAlpha:pe}),this._fsQuad=new $(null),this._originalClearColor=new j,this.setGBuffer(a?a.depthTexture:void 0,a?a.normalTexture:void 0),o!==void 0&&this.updateGtaoMaterial(o),l!==void 0&&this.updatePdMaterial(l)}setSize(e,t){this.width=e,this.height=t,this.gtaoRenderTarget.setSize(e,t),this.normalRenderTarget&&this.normalRenderTarget.setSize(e,t),this.pdRenderTarget.setSize(e,t),this.gtaoMaterial.uniforms.resolution.value.set(e,t),this.gtaoMaterial.uniforms.cameraProjectionMatrix.value.copy(this.camera.projectionMatrix),this.gtaoMaterial.uniforms.cameraProjectionMatrixInverse.value.copy(this.camera.projectionMatrixInverse),this.pdMaterial.uniforms.resolution.value.set(e,t),this.pdMaterial.uniforms.cameraProjectionMatrixInverse.value.copy(this.camera.projectionMatrixInverse)}dispose(){this.gtaoNoiseTexture.dispose(),this.pdNoiseTexture.dispose(),this.normalRenderTarget&&this.normalRenderTarget.dispose(),this.gtaoRenderTarget.dispose(),this.pdRenderTarget.dispose(),this.normalMaterial.dispose(),this.pdMaterial.dispose(),this.copyMaterial.dispose(),this.depthRenderMaterial.dispose(),this._fsQuad.dispose()}get gtaoMap(){return this.pdRenderTarget.texture}setGBuffer(e,t){if(e!==void 0)this.depthTexture=e,this.normalTexture=t,this._renderGBuffer=!1;else{if(this.normalRenderTarget===void 0){let i=new Dt;i.format=St,i.type=Mt,this.normalRenderTarget=new J(this.width,this.height,{minFilter:Ke,magFilter:Ke,type:G,depthTexture:i})}this.depthTexture=this.normalRenderTarget.depthTexture,this.normalTexture=this.normalRenderTarget.texture,this._renderGBuffer=!0}let s=this.normalTexture?1:0;this.gtaoMaterial.defines.NORMAL_VECTOR_TYPE=s,this.gtaoMaterial.needsUpdate=!0,this.gtaoMaterial.uniforms.tNormal.value=this.normalTexture,this.gtaoMaterial.uniforms.tDepth.value=this.depthTexture,this.pdMaterial.defines.NORMAL_VECTOR_TYPE=s,this.pdMaterial.needsUpdate=!0,this.pdMaterial.uniforms.tNormal.value=this.normalTexture,this.pdMaterial.uniforms.tDepth.value=this.depthTexture,this.depthRenderMaterial.uniforms.tDepth.value=this.depthTexture}setSceneClipBox(e){e?(this.gtaoMaterial.needsUpdate=this.gtaoMaterial.defines.SCENE_CLIP_BOX!==1,this.gtaoMaterial.defines.SCENE_CLIP_BOX=1,this.gtaoMaterial.uniforms.sceneBoxMin.value.copy(e.min),this.gtaoMaterial.uniforms.sceneBoxMax.value.copy(e.max)):(this.gtaoMaterial.needsUpdate=this.gtaoMaterial.defines.SCENE_CLIP_BOX===0,this.gtaoMaterial.defines.SCENE_CLIP_BOX=0)}updateGtaoMaterial(e){e.radius!==void 0&&(this.gtaoMaterial.uniforms.radius.value=e.radius),e.distanceExponent!==void 0&&(this.gtaoMaterial.uniforms.distanceExponent.value=e.distanceExponent),e.thickness!==void 0&&(this.gtaoMaterial.uniforms.thickness.value=e.thickness),e.distanceFallOff!==void 0&&(this.gtaoMaterial.uniforms.distanceFallOff.value=e.distanceFallOff,this.gtaoMaterial.needsUpdate=!0),e.scale!==void 0&&(this.gtaoMaterial.uniforms.scale.value=e.scale),e.samples!==void 0&&e.samples!==this.gtaoMaterial.defines.SAMPLES&&(this.gtaoMaterial.defines.SAMPLES=e.samples,this.gtaoMaterial.needsUpdate=!0),e.screenSpaceRadius!==void 0&&(e.screenSpaceRadius?1:0)!==this.gtaoMaterial.defines.SCREEN_SPACE_RADIUS&&(this.gtaoMaterial.defines.SCREEN_SPACE_RADIUS=e.screenSpaceRadius?1:0,this.gtaoMaterial.needsUpdate=!0)}updatePdMaterial(e){let t=!1;e.lumaPhi!==void 0&&(this.pdMaterial.uniforms.lumaPhi.value=e.lumaPhi),e.depthPhi!==void 0&&(this.pdMaterial.uniforms.depthPhi.value=e.depthPhi),e.normalPhi!==void 0&&(this.pdMaterial.uniforms.normalPhi.value=e.normalPhi),e.radius!==void 0&&e.radius!==this.radius&&(this.pdMaterial.uniforms.radius.value=e.radius),e.radiusExponent!==void 0&&e.radiusExponent!==this.pdRadiusExponent&&(this.pdRadiusExponent=e.radiusExponent,t=!0),e.rings!==void 0&&e.rings!==this.pdRings&&(this.pdRings=e.rings,t=!0),e.samples!==void 0&&e.samples!==this.pdSamples&&(this.pdSamples=e.samples,t=!0),t&&(this.pdMaterial.defines.SAMPLES=this.pdSamples,this.pdMaterial.defines.SAMPLE_VECTORS=rt(this.pdSamples,this.pdRings,this.pdRadiusExponent),this.pdMaterial.needsUpdate=!0)}render(e,t,s){switch(this._renderGBuffer&&(this._overrideVisibility(),this._renderOverride(e,this.normalMaterial,this.normalRenderTarget,7829503,1),this._restoreVisibility()),this.gtaoMaterial.uniforms.cameraNear.value=this.camera.near,this.gtaoMaterial.uniforms.cameraFar.value=this.camera.far,this.gtaoMaterial.uniforms.cameraProjectionMatrix.value.copy(this.camera.projectionMatrix),this.gtaoMaterial.uniforms.cameraProjectionMatrixInverse.value.copy(this.camera.projectionMatrixInverse),this.gtaoMaterial.uniforms.cameraWorldMatrix.value.copy(this.camera.matrixWorld),this._renderPass(e,this.gtaoMaterial,this.gtaoRenderTarget,16777215,1),this.pdMaterial.uniforms.cameraProjectionMatrixInverse.value.copy(this.camera.projectionMatrixInverse),this._renderPass(e,this.pdMaterial,this.pdRenderTarget,16777215,1),this.output){case h.OUTPUT.Off:break;case h.OUTPUT.Diffuse:this.copyMaterial.uniforms.tDiffuse.value=s.texture,this.copyMaterial.blending=H,this._renderPass(e,this.copyMaterial,this.renderToScreen?null:t);break;case h.OUTPUT.AO:this.copyMaterial.uniforms.tDiffuse.value=this.gtaoRenderTarget.texture,this.copyMaterial.blending=H,this._renderPass(e,this.copyMaterial,this.renderToScreen?null:t);break;case h.OUTPUT.Denoise:this.copyMaterial.uniforms.tDiffuse.value=this.pdRenderTarget.texture,this.copyMaterial.blending=H,this._renderPass(e,this.copyMaterial,this.renderToScreen?null:t);break;case h.OUTPUT.Depth:this.depthRenderMaterial.uniforms.cameraNear.value=this.camera.near,this.depthRenderMaterial.uniforms.cameraFar.value=this.camera.far,this._renderPass(e,this.depthRenderMaterial,this.renderToScreen?null:t);break;case h.OUTPUT.Normal:this.copyMaterial.uniforms.tDiffuse.value=this.normalTexture||null,this.copyMaterial.blending=H,this._renderPass(e,this.copyMaterial,this.renderToScreen?null:t);break;case h.OUTPUT.Default:this.copyMaterial.uniforms.tDiffuse.value=s.texture,this.copyMaterial.blending=H,this._renderPass(e,this.copyMaterial,this.renderToScreen?null:t),this.blendMaterial.uniforms.intensity.value=this.blendIntensity,this.blendMaterial.uniforms.tDiffuse.value=this.pdRenderTarget.texture,this._renderPass(e,this.blendMaterial,this.renderToScreen?null:t);break;default:console.warn("THREE.GTAOPass: Unknown output type.")}}_renderPass(e,t,s,i,a){e.getClearColor(this._originalClearColor);let o=e.getClearAlpha(),l=e.autoClear;e.setRenderTarget(s),e.autoClear=!1,i!=null&&(e.setClearColor(i),e.setClearAlpha(a||0),e.clear()),this._fsQuad.material=t,this._fsQuad.render(e),e.autoClear=l,e.setClearColor(this._originalClearColor),e.setClearAlpha(o)}_renderOverride(e,t,s,i,a){e.getClearColor(this._originalClearColor);let o=e.getClearAlpha(),l=e.autoClear;e.setRenderTarget(s),e.autoClear=!1,i=t.clearColor||i,a=t.clearAlpha||a,i!=null&&(e.setClearColor(i),e.setClearAlpha(a||0),e.clear()),this.scene.overrideMaterial=t,e.render(this.scene,this.camera),this.scene.overrideMaterial=null,e.autoClear=l,e.setClearColor(this._originalClearColor),e.setClearAlpha(o)}_overrideVisibility(){let e=this.scene,t=this._visibilityCache;e.traverse(function(s){(s.isPoints||s.isLine||s.isLine2)&&s.visible&&(s.visible=!1,t.push(s))})}_restoreVisibility(){let e=this._visibilityCache;for(let t=0;t<e.length;t++)e[t].visible=!0;e.length=0}_generateNoise(e=64){let t=new Ne,s=e*e*4,i=new Uint8Array(s);for(let o=0;o<e;o++)for(let l=0;l<e;l++){let _=o,v=l;i[(o*e+l)*4]=(t.noise(_,v)*.5+.5)*255,i[(o*e+l)*4+1]=(t.noise(_+e,v)*.5+.5)*255,i[(o*e+l)*4+2]=(t.noise(_,v+e)*.5+.5)*255,i[(o*e+l)*4+3]=(t.noise(_+e,v+e)*.5+.5)*255}let a=new we(i,e,e,_t,xt);return a.wrapS=ee,a.wrapT=ee,a.needsUpdate=!0,a}};_e.OUTPUT={Off:-1,Default:0,Diffuse:1,Depth:2,Normal:3,AO:4,Denoise:5};var Se={name:"OutputShader",uniforms:{tDiffuse:{value:null},toneMappingExposure:{value:1}},vertexShader:`
		precision highp float;

		uniform mat4 modelViewMatrix;
		uniform mat4 projectionMatrix;

		attribute vec3 position;
		attribute vec2 uv;

		varying vec2 vUv;

		void main() {

			vUv = uv;
			gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );

		}`,fragmentShader:`

		precision highp float;

		uniform sampler2D tDiffuse;

		#include <tonemapping_pars_fragment>
		#include <colorspace_pars_fragment>

		varying vec2 vUv;

		void main() {

			gl_FragColor = texture2D( tDiffuse, vUv );

			// tone mapping

			#ifdef LINEAR_TONE_MAPPING

				gl_FragColor.rgb = LinearToneMapping( gl_FragColor.rgb );

			#elif defined( REINHARD_TONE_MAPPING )

				gl_FragColor.rgb = ReinhardToneMapping( gl_FragColor.rgb );

			#elif defined( CINEON_TONE_MAPPING )

				gl_FragColor.rgb = CineonToneMapping( gl_FragColor.rgb );

			#elif defined( ACES_FILMIC_TONE_MAPPING )

				gl_FragColor.rgb = ACESFilmicToneMapping( gl_FragColor.rgb );

			#elif defined( AGX_TONE_MAPPING )

				gl_FragColor.rgb = AgXToneMapping( gl_FragColor.rgb );

			#elif defined( NEUTRAL_TONE_MAPPING )

				gl_FragColor.rgb = NeutralToneMapping( gl_FragColor.rgb );

			#elif defined( CUSTOM_TONE_MAPPING )

				gl_FragColor.rgb = CustomToneMapping( gl_FragColor.rgb );

			#endif

			// color space

			#ifdef SRGB_TRANSFER

				gl_FragColor = sRGBTransferOETF( gl_FragColor );

			#endif

		}`};var Ue=class extends L{constructor(){super(),this.isOutputPass=!0,this.uniforms=k.clone(Se.uniforms),this.material=new bt({name:Se.name,uniforms:this.uniforms,vertexShader:Se.vertexShader,fragmentShader:Se.fragmentShader}),this._fsQuad=new $(this.material),this._outputColorSpace=null,this._toneMapping=null}render(e,t,s){this.uniforms.tDiffuse.value=s.texture,this.uniforms.toneMappingExposure.value=e.toneMappingExposure,(this._outputColorSpace!==e.outputColorSpace||this._toneMapping!==e.toneMapping)&&(this._outputColorSpace=e.outputColorSpace,this._toneMapping=e.toneMapping,this.material.defines={},Tt.getTransfer(this._outputColorSpace)===Pt&&(this.material.defines.SRGB_TRANSFER=""),this._toneMapping===dt?this.material.defines.LINEAR_TONE_MAPPING="":this._toneMapping===ft?this.material.defines.REINHARD_TONE_MAPPING="":this._toneMapping===pt?this.material.defines.CINEON_TONE_MAPPING="":this._toneMapping===ut?this.material.defines.ACES_FILMIC_TONE_MAPPING="":this._toneMapping===Te?this.material.defines.AGX_TONE_MAPPING="":this._toneMapping===vt?this.material.defines.NEUTRAL_TONE_MAPPING="":this._toneMapping===mt&&(this.material.defines.CUSTOM_TONE_MAPPING=""),this.material.needsUpdate=!0),this.renderToScreen===!0?(e.setRenderTarget(null),this._fsQuad.render(e)):(e.setRenderTarget(t),this.clear&&e.clear(e.autoClearColor,e.autoClearDepth,e.autoClearStencil),this._fsQuad.render(e))}dispose(){this.material.dispose(),this._fsQuad.dispose()}};var kt=`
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
}`;var jt=h=>new URL(`../../3d/${h}`,import.meta.url).href,Wt=.72,ii=2.36,ai=28,nt={uFocusY:{value:0},uBand:{value:1},uRim:{value:.55},uRimColor:{value:new j("#FFE9C9")}};function qt(h,e){return h.onBeforeCompile=t=>{Object.assign(t.uniforms,nt,{uBump:{value:e.bump},uMottle:{value:e.mottle}}),t.vertexShader=t.vertexShader.replace("#include <common>",`#include <common>
varying float vWorldY;
varying vec3 vObjPos;`).replace("#include <project_vertex>",`#include <project_vertex>
vWorldY = (modelMatrix * vec4(transformed, 1.0)).y;
vObjPos = position;`),t.fragmentShader=t.fragmentShader.replace("#include <common>",`#include <common>
varying float vWorldY;
varying vec3 vObjPos;
uniform float uFocusY, uBand, uRim, uBump, uMottle;
uniform vec3 uRimColor;
${kt}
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
totalEmissiveRadiance += uRimColor * uRim * hhBand * hhRim;`)},h}async function si(h){let e=h.querySelector("[data-spine-anchor]"),t=h.querySelector("[data-hero-3d]");if(!e||!t)return;let s=document.createElement("div");s.className="absolute left-1/2 -translate-x-1/2 top-0 pointer-events-none opacity-0 transition-opacity duration-700",t.append(s);let i=new Bt({antialias:!0,alpha:!0});i.toneMapping=Te,i.shadowMap.enabled=!0,i.shadowMap.type=ct,s.append(i.domElement);let a=new Rt,o=new Ft(45,1,.1,100);o.position.set(0,0,6),a.add(new Ut("#FFFFFF","#1B3B2B",.5));let l=new It("#FFF6E8",1.4,0,.32,1,0);a.add(l,l.target);let _=new st("#FFF8EE",1.7);_.position.set(-4,3,5),_.castShadow=!0,_.shadow.mapSize.set(2048,2048),_.shadow.bias=-4e-4,_.shadow.normalBias=.02,Object.assign(_.shadow.camera,{left:-3,right:3,top:3,bottom:-3});let v=new st("#E8EFEA",.4);v.position.set(5,1,-3),a.add(_,v);let U=qt(new at({color:"#E3D6BC",roughness:.42,metalness:0,clearcoat:.55,clearcoatRoughness:.22,sheen:.5,sheenColor:new j("#FFF1DC"),sheenRoughness:.45,transmission:.06,thickness:.6,attenuationColor:new j("#C9A27A"),attenuationDistance:.8,envMapIntensity:.75,vertexColors:!0}),{bump:.7,mottle:.09}),I=qt(new at({color:"#CFDCE3",roughness:.3,metalness:0,clearcoat:.8,clearcoatRoughness:.15,transmission:.22,thickness:.4,attenuationColor:new j("#9FB9CC"),attenuationDistance:.6,envMapIntensity:.8,vertexColors:!0}),{bump:.25,mottle:.04}),[z,w]=await Promise.all([new Vt().setMeshoptDecoder(Ht).loadAsync(jt("spine-hd.glb")),new Re().loadAsync(jt("brown_photostudio_02_512.hdr"))]);w.mapping=gt;let A=new Lt(i);a.environment=A.fromEquirectangular(w).texture,a.environmentIntensity=.9,w.dispose(),A.dispose(),z.scene.traverse(u=>{u.isMesh&&(u.material=/disc/i.test(u.name)?I:U,u.castShadow=u.receiveShadow=!0)}),z.scene.position.y=-Wt/2;let C=new wt;C.add(z.scene),a.add(C);let R=new De(i,new J(1,1,{type:G,samples:4}));R.addPass(new be(a,o));let b=new _e(a,o,1,1);b.updateGtaoMaterial({radius:.12,distanceExponent:1.5,thickness:1,scale:1.2}),b.blendIntensity=.85,R.addPass(b),R.addPass(new Ue);let S=1,x=1,M=0,E=1,y=()=>{M=e.getBoundingClientRect().bottom-h.getBoundingClientRect().top+ai,E=Math.min(innerHeight*.68,620),h.style.minHeight=`${Math.ceil(M+E+40)}px`,S=Math.round(Math.min(E*.62,innerWidth)),x=Math.round(M+E+24),s.style.width=`${S}px`,s.style.height=`${x}px`;let u=Math.min(3,Math.max(1,Math.round((devicePixelRatio||1)*4)/4));i.setPixelRatio(u),i.setSize(S,x),R.setPixelRatio(u),R.setSize(S,x),o.aspect=S/x,o.updateProjectionMatrix();let m=2*Math.tan(tt.degToRad(22.5))*6/x;C.scale.setScalar(E*m/Wt),C.position.y=(x/2-(M+E/2))*m,f()},T=matchMedia("(prefers-reduced-motion: reduce)").matches,r=0,n=null,c=0,d=0,p=!0,g=u=>{d=0;let m=Math.min((u-(c||u))/1e3,.1);c=u;let F=h.getBoundingClientRect(),B=2*Math.tan(tt.degToRad(22.5))*6/x,P=Math.min(1,Math.max(0,-F.top/F.height)),D=(x/2-(innerHeight/2-F.top))*B,V=T?1:1-Math.exp(-m*2.5);r+=(P-r)*V,n=n===null?D:n+(D-n)*(T?1:1-Math.exp(-m*6)),C.rotation.y=ii+r*Math.PI*2,nt.uFocusY.value=n,nt.uBand.value=innerHeight*.32*B,l.position.set(-1.6,n+.6,4.2),l.target.position.set(0,n,0),R.render(m),Math.abs(P-r)>1e-4||Math.abs(D-n)>1e-4?f():c=0};function f(){!d&&p&&(d=requestAnimationFrame(g))}new IntersectionObserver(([u])=>{p=u.isIntersecting,f()}).observe(h),new ResizeObserver(y).observe(h),addEventListener("resize",y),addEventListener("scroll",f,{passive:!0}),y(),requestAnimationFrame(()=>s.classList.remove("opacity-0"))}export{si as default};
