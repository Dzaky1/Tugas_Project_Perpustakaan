<style id="usn-module-theme">
/* Tema visual modul; sengaja tidak menyentuh #fxWipe, #fxLoad, .pace, atau #leaveWipe. */
body:has(.usn-module){background-color:#f8fafc;}
.usn-module{--usn-maroon:#8b0000;--usn-maroon-dark:#4a0000;--usn-gold:#ffd700;--usn-dark:#0f172a;--usn-muted:#64748b;--usn-line:#e5e7eb;color:var(--usn-dark);font-family:'Plus Jakarta Sans',Arial,sans-serif;min-width:0;padding-bottom:1.5rem;}
.usn-module .container-xl,.usn-module .container{min-width:0;}
.usn-module .usn-module-hero{position:relative;isolation:isolate;overflow:hidden;display:flex;align-items:center;justify-content:space-between;gap:1rem;min-height:160px;padding:clamp(1.25rem,3vw,2.5rem);border:1px solid rgba(255,215,0,.32);border-radius:24px;background:linear-gradient(115deg,#4a0000 0%,#800000 58%,#a01c10 100%);color:#fff;box-shadow:0 16px 35px rgba(74,0,0,.17);}
.usn-module .usn-module-hero::before,.usn-module .usn-module-hero::after{content:'';position:absolute;z-index:-1;pointer-events:none;border-radius:50%;}
.usn-module .usn-module-hero::before{width:300px;height:300px;right:-80px;top:-145px;border:1px solid rgba(255,215,0,.3);box-shadow:0 0 0 34px rgba(255,215,0,.055),0 0 0 68px rgba(255,215,0,.035);}
.usn-module .usn-module-hero::after{width:220px;height:220px;bottom:-175px;left:30%;background:rgba(255,215,0,.13);filter:blur(35px);}
.usn-module .usn-hero-copy{min-width:0;}
.usn-module .usn-hero-kicker{display:block;color:#ffe46a;font-size:.72rem;font-weight:800;letter-spacing:.15em;margin-bottom:.6rem;}
.usn-module .usn-module-hero h1{font:700 clamp(1.7rem,3.6vw,2.65rem)/1.2 'Playfair Display',Georgia,serif;color:#fff;letter-spacing:-.025em;margin:0 0 .5rem;overflow-wrap:anywhere;}
.usn-module .usn-module-hero p{margin:0;color:#fff0e6;font-size:clamp(.85rem,1.3vw,1rem);line-height:1.6;}
.usn-module .usn-hero-mark{display:grid;place-items:center;flex:0 0 92px;height:92px;border-radius:26px;border:1px solid rgba(255,215,0,.45);background:rgba(255,215,0,.12);color:#ffe46a;}
.usn-module .usn-hero-mark svg{width:48px;height:48px;}
.usn-module .card,.usn-module .glass-card,.usn-module .usn-stat{background:rgba(255,255,255,.95);border:1px solid rgba(148,163,184,.22);border-radius:20px;box-shadow:0 10px 32px rgba(15,23,42,.055);}
.usn-module .card{min-width:0;overflow:visible;}
.usn-module .card-header{background:transparent;border-bottom:1px solid #edf0f4;padding:1.1rem 1.35rem;min-height:0;gap:.6rem;flex-wrap:wrap;border-radius:20px 20px 0 0;}
.usn-module .card-header h2,.usn-module .card-header h3,.usn-module .card-title{font-family:'Playfair Display',Georgia,serif;font-weight:700;color:var(--usn-dark);margin:0;line-height:1.35;}
.usn-module .card-header h3{font-size:1.2rem;}
.usn-module .card-body{padding:1.35rem;}
.usn-module .card-footer{border-color:#edf0f4;border-radius:0 0 20px 20px;}
.usn-module details>summary{cursor:pointer;display:list-item;list-style-position:inside;}
.usn-module .usn-stat{height:100%;display:flex;align-items:center;gap:1rem;padding:1.15rem;min-width:0;transition:transform .2s,box-shadow .2s;}
.usn-module .usn-stat:hover,.usn-module .stat-card:hover{transform:translateY(-3px);box-shadow:0 16px 35px rgba(74,0,0,.10);}
.usn-module .usn-stat-icon,.usn-module .stat-icon-box{width:50px;height:50px;flex:0 0 50px;display:grid;place-items:center;border-radius:15px;background:#f9e8e8;color:#8b0000;}
.usn-module .usn-stat-2 .usn-stat-icon,.usn-module .stat-icon-gold{background:#fff3cc;color:#916400;}
.usn-module .usn-stat-3 .usn-stat-icon,.usn-module .stat-icon-green{background:#e0f5e9;color:#08794d;}
.usn-module .usn-stat-label{font-size:.78rem;font-weight:700;color:#64748b;margin-bottom:.28rem;line-height:1.4;}
.usn-module .usn-stat strong{font-size:1.75rem;line-height:1.15;font-weight:800;font-variant-numeric:tabular-nums;overflow-wrap:anywhere;}
.usn-module .btn{border-radius:11px;font-weight:650;white-space:normal;max-width:100%;transition:background-color .18s,box-shadow .18s,transform .18s;}
.usn-module .btn-maroon{background:linear-gradient(135deg,#8b0000,#650000);color:#fff;border:1px solid #750000;box-shadow:0 5px 12px rgba(139,0,0,.12);}
.usn-module .btn-maroon:not(:disabled):hover{background:#4a0000;color:#fff;}
.usn-module .btn-gold{background:linear-gradient(135deg,#ffe15b,#e5b72e);color:#382600;border:1px solid #d9aa26;box-shadow:0 5px 12px rgba(197,149,22,.15);font-weight:800;}
.usn-module .btn-gold:hover{background:#ffdf64;color:#4a0000;}
.usn-module .btn-outline-secondary,.usn-module .btn-outline-maroon,.usn-module .btn-outline-primary{color:#800000;background:#fff;border-color:#d8b6b6;}
.usn-module .btn-outline-secondary:hover,.usn-module .btn-outline-maroon:hover,.usn-module .btn-outline-primary:hover{background:#f9ebeb;color:#650000;border-color:#8b0000;}
.usn-module .btn:focus-visible,.usn-module summary:focus-visible,.usn-module a:focus-visible{outline:3px solid #be9200;outline-offset:3px;}
.usn-module .form-label{font-weight:700;color:#334155;}
.usn-module .form-control,.usn-module .form-select{border-color:#dce2eb;border-radius:11px;color:#0f172a;background-color:#fff;min-width:0;}
.usn-module .form-control:not(.form-control-sm),.usn-module .form-select:not(.form-select-sm){min-height:42px;}
.usn-module .form-control:focus,.usn-module .form-select:focus{border-color:#c49a23;box-shadow:0 0 0 3px rgba(255,215,0,.19);}
.usn-module .form-control.is-invalid,.usn-module .form-select.is-invalid{border-color:#d63939;}
.usn-module .alert{border-radius:14px;line-height:1.65;}
.usn-module .alert-info{background:#eef5ff;border-color:#d2e2f7;color:#234a77;}
.usn-module .table-responsive{max-width:100%;overflow-x:auto;border-radius:0 0 18px 18px;}
.usn-module .table{margin-bottom:0;vertical-align:middle;}
.usn-module .table thead th{background:#f7f5f5!important;color:#5c4545;font-weight:800;font-size:.72rem;letter-spacing:.035em;text-transform:uppercase;border-bottom:1px solid #eadcdc;padding:.9rem 1rem;white-space:normal;}
.usn-module .table tbody td{padding:.85rem 1rem;border-bottom:1px solid #edf0f4;vertical-align:middle;}
.usn-module .table tbody tr:last-child td{border-bottom:0;}
.usn-module .table tbody tr:hover td{background-color:#fdf8f8;}
.usn-module .table td .btn{white-space:normal;}
.usn-module .table td form{margin:0;}
.usn-module .badge{border-radius:7px;font-weight:700;white-space:normal;line-height:1.3;}
.usn-module .nav-tabs{flex-wrap:wrap;gap:.25rem;}
.usn-module .nav-tabs .nav-link{color:#64748b!important;background:transparent!important;border:0;border-bottom:3px solid transparent;font-weight:700;padding:.85rem 1rem!important;margin:0;}
.usn-module .nav-tabs .nav-link.active{border-bottom-color:#8b0000;color:#8b0000!important;}
.usn-module .nav-tabs .nav-link::after{display:none;}
.usn-module .modal-content{border-radius:20px;box-shadow:0 20px 60px rgba(15,23,42,.18);}
.usn-module .font-serif{font-family:'Playfair Display',Georgia,serif;}
.usn-module .text-maroon{color:#8b0000!important;}.usn-module .text-gold{color:#997100!important;}
.usn-module .search-container{position:relative;width:min(100%,320px);}
.usn-module .search-container input{padding-left:2.7rem;border-radius:50px;}
.usn-module .search-container>svg{position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:#64748b;pointer-events:none;}
.usn-module .premium-table{border-collapse:separate;border-spacing:0 8px;}
.usn-module .premium-table tbody td{background:#fff;border-top:1px solid #edf0f4;border-bottom:1px solid #edf0f4;}
.usn-module .premium-table tbody td:first-child{border-left:1px solid #edf0f4;border-radius:12px 0 0 12px;}
.usn-module .premium-table tbody td:last-child{border-right:1px solid #edf0f4;border-radius:0 12px 12px 0;}
.usn-module .book-cover{width:65px;height:90px;object-fit:cover;border-radius:9px;border:2px solid #fff;box-shadow:0 4px 10px #0f172a20;}
.usn-module .badge-tersedia,.usn-module .badge-habis{padding:.35rem .55rem;border-radius:7px;font-weight:800;font-size:.7rem;}
.usn-module .badge-tersedia{color:#08794d;background:#def6e9;}.usn-module .badge-habis{color:#b42338;background:#fce6eb;}
.usn-module .action-btn{width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:10px;}
.usn-module .action-btn.edit{color:#0369a1;background:#e7f4fb;}.usn-module .action-btn.delete{color:#b42338;background:#fce6eb;}
.usn-module .action-btn.edit:hover{background:#0369a1;color:white;}.usn-module .action-btn.delete:hover{background:#b42338;color:white;}
.usn-module .micro-icon{width:16px;height:16px;flex:0 0 16px;margin-right:4px;}
.usn-module .cover-preview{max-width:150px;max-height:220px;object-fit:contain;border-radius:12px;}
.usn-module .col-auto.ms-auto>.d-flex{flex-wrap:wrap;}
.usn-module [hidden]{display:none!important;}
@media(max-width:767px){.usn-module .usn-module-hero{min-height:130px;border-radius:18px;padding:1.25rem;}.usn-module .usn-hero-mark{display:none;}.usn-module .card-header,.usn-module .card-body{padding:1rem;}.usn-module .table td,.usn-module .table thead th{padding:.7rem;}.usn-module .premium-table{min-width:720px;}.usn-module .nav-tabs .nav-link{font-size:.85rem;}.usn-module .card{border-radius:16px;}}
@media(prefers-reduced-motion:reduce){.usn-module .btn,.usn-module .usn-stat,.usn-module .stat-card{transition:none;}.usn-module .usn-stat:hover,.usn-module .stat-card:hover{transform:none;}}
@media print{.usn-module{padding:0;color:#000;}.usn-module .usn-module-hero{background:#fff!important;color:#000;border:0;box-shadow:none;min-height:0;padding:0;}.usn-module .usn-module-hero h1,.usn-module .usn-module-hero p,.usn-module .usn-hero-kicker{color:#000;}.usn-module .usn-hero-mark,.usn-module .usn-module-hero::before,.usn-module .usn-module-hero::after{display:none;}.usn-module .card,.usn-module .usn-stat{box-shadow:none;}.usn-module .table-responsive{overflow:visible;}.usn-module .table thead th{background:#eee!important;color:#000;}.usn-module .table tbody tr{break-inside:avoid;}.usn-module .btn{display:none!important;}}
</style>
<style id="usn-module-effects-v3-css">
/* USN V3: satu wallpaper viewport, tidak di dalam stacking context kartu. */
body.usn-module-fx,body:has(.usn-module) {
  isolation:isolate; min-height:100vh;
  background:radial-gradient(ellipse at 93% 4%,rgba(255,215,0,.32),transparent 53%),radial-gradient(ellipse at 3% 95%,rgba(139,0,0,.20),transparent 55%),#f1f5f9 !important;
  background-attachment:fixed!important;
}
body.usn-module-fx .page,body.usn-module-fx .page-wrapper,body.usn-module-fx .page-body,body.usn-module-fx .usn-main-content,body.usn-module-fx .usn-module,
body:has(.usn-module) .page,body:has(.usn-module) .page-wrapper,body:has(.usn-module) .page-body,body:has(.usn-module) .usn-main-content {background:transparent!important;}
/* Canvas lama diganti, bukan ditumpuk. Hanya di halaman modul, bukan dashboard. */
body.usn-module-fx > #particles-js,body.usn-module-fx > .bg-abstract-orbs,body.usn-module-fx > #fxGlow{display:none!important;}
body.usn-module-fx > #usn-module-wallpaper{position:fixed;inset:0;z-index:-1;pointer-events:none;overflow:hidden; background:radial-gradient(circle at var(--ux,50%) var(--uy,50%),rgba(255,215,0,.15),transparent 30%),radial-gradient(circle,rgba(139,0,0,.13) 1px,transparent 1.5px);background-size:auto,32px 32px;}
#usn-module-wallpaper::before,#usn-module-wallpaper::after{content:'';position:absolute;width:min(64vw,760px);height:min(64vw,760px);border-radius:50%;filter:blur(85px);pointer-events:none;animation:usnV3Drift 15s ease-in-out infinite alternate;}
#usn-module-wallpaper::before{background:rgba(255,204,45,.36);right:-24%;top:-35%;}
#usn-module-wallpaper::after{background:rgba(139,0,0,.23);left:-25%;bottom:-37%;animation-delay:-7s;}
#usn-module-wallpaper canvas{position:absolute;inset:0;width:100%;height:100%;display:block;}
@keyframes usnV3Drift{to{transform:translate(8vw,7vh) scale(1.12)}}
/* Observer modul menjadi satu-satunya reveal di modul. Tidak menyembunyikan isi bila JS gagal. */
.usn-module .fx-rv{opacity:1;transform:none;transition:none;will-change:auto;}
.usn-module .card:hover{box-shadow:0 18px 42px rgba(139,0,0,.14);border-color:rgba(139,0,0,.20);}
.usn-module .usn-stat,.usn-module .stat-card{position:relative;overflow:hidden;}
.usn-module .usn-stat::before,.usn-module .stat-card::before{content:'';position:absolute;left:0;top:0;bottom:0;width:4px;background:linear-gradient(#8b0000,#ffd700);pointer-events:none;}
.usn-module .usn-stat:hover,.usn-module .stat-card:hover{transform:translateY(-5px);box-shadow:0 20px 38px rgba(139,0,0,.15);}
.usn-module .btn-maroon:not(:disabled):hover,.usn-module .btn-gold:not(:disabled):hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(139,0,0,.24);}
@media(prefers-reduced-motion:reduce){#usn-module-wallpaper::before,#usn-module-wallpaper::after{animation:none!important;}}
@media print{body.usn-module-fx,body:has(.usn-module){background:white!important;}#usn-module-wallpaper{display:none!important;}}
@keyframes usnFxReveal {from{opacity:0;transform:translateY(20px) scale(.99)}to{opacity:1;transform:none}}
.usn-module .usn-fx-reveal {animation:usnFxReveal .68s cubic-bezier(.2,.7,.2,1) both;animation-delay:var(--usn-fx-delay,0ms);}
.usn-module .usn-fx-reveal:focus-within {animation:none;opacity:1;transform:none;}
.usn-module .usn-module-hero::before {animation:usnFxOrbit 9s ease-in-out infinite alternate;}
@keyframes usnFxOrbit {to{transform:translate(-14px,14px) scale(1.12)}}
.usn-module .usn-hero-mark {transition:transform .4s,box-shadow .4s;}
.usn-module .usn-module-hero:hover .usn-hero-mark {transform:rotate(-5deg) scale(1.06);box-shadow:0 0 35px #ffd70044;}
.usn-module .card {transition:box-shadow .3s,border-color .3s;}
.usn-module .card:hover {box-shadow:0 14px 34px #4a000012;border-color:#d8c5c5;}
.usn-module .btn:not(:disabled):active {transform:scale(.97);}
.usn-module .btn:not(:disabled):hover {box-shadow:0 6px 16px #4a000019;}
.usn-module .btn-gold {position:relative;overflow:hidden;isolation:isolate;}
.usn-module .btn-gold::after {content:'';position:absolute;z-index:-1;inset:0;background:linear-gradient(115deg,transparent 30%,#ffffffa0 49%,transparent 65%);transform:translateX(-110%);transition:transform .65s;pointer-events:none;}
.usn-module .btn-gold:hover::after {transform:translateX(110%);}
.usn-module .book-cover {transition:transform .35s,box-shadow .35s;}
.usn-module .book-cover:hover {transform:scale(1.1) rotate(3deg);box-shadow:0 9px 20px #4a000025;}
body.usn-module-fx .swal2-popup {font-family:'Plus Jakarta Sans',Arial,sans-serif;border-radius:24px;border-top:4px solid #ffd700;box-shadow:0 25px 90px #0f172a55;}
body.usn-module-fx .swal2-title {font-family:'Playfair Display',Georgia,serif;color:#0f172a;}
body.usn-module-fx .swal2-confirm,body.usn-module-fx .swal2-cancel {border-radius:12px;font-weight:700;}
body.usn-module-fx .swal2-popup.swal2-show {animation:usnFxPop .35s cubic-bezier(.2,.8,.2,1) both;}
@keyframes usnFxPop {from{opacity:0;transform:translateY(16px) scale(.94)}to{opacity:1;transform:none}}
body.usn-module-fx .alertify-notifier .ajs-message {font-family:'Plus Jakarta Sans',Arial,sans-serif;background:#0f172a;color:#fff;border:1px solid #ffffff20;border-left:4px solid #ffd700;border-radius:14px;padding:14px 18px;box-shadow:0 12px 32px #0f172a40;text-align:left;overflow-wrap:anywhere;}
body.usn-module-fx .alertify-notifier .ajs-message.ajs-error {border-left-color:#fb7185;}
body.usn-module-fx .alertify-notifier .ajs-message.ajs-success {border-left-color:#ffd700;}
@media(prefers-reduced-motion:reduce){.usn-module .usn-module-hero::before,.usn-module .usn-fx-reveal,body.usn-module-fx .swal2-popup.swal2-show{animation:none!important;}.usn-module .usn-hero-mark,.usn-module .btn,.usn-module .btn-gold::after,.usn-module .book-cover{transition:none!important;transform:none!important;}}
@media print{.usn-module .usn-fx-reveal{animation:none!important;opacity:1!important;transform:none!important;}body.usn-module-fx .alertify-notifier,body.usn-module-fx .swal2-container{display:none!important;}}

</style>
<script id="usn-module-effects-v3-js">
(() => {
  'use strict';
  const W=window,D=document;
  if(W.usnModuleEffects) return;
  W.usnModuleEffects=true;
  const reduced=()=>W.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const escapeText=s=>{const e=D.createElement('span');e.textContent=s;return e.innerHTML;};
  const ready=fn=>D.readyState==='loading'?D.addEventListener('DOMContentLoaded',fn,{once:true}):fn();
  function css(url,match){if([...D.querySelectorAll('link[rel="stylesheet"]')].some(e=>match.test(e.href)))return;const l=D.createElement('link');l.rel='stylesheet';l.href=url;D.head.append(l);}
  function library(name,url){if(W[name])return Promise.resolve(W[name]);return new Promise(resolve=>{
    const existing=[...D.scripts].find(s=>s.src.includes(name==='Swal'?'sweetalert2':'alertify'));
    const s=existing||D.createElement('script');let done=false;
    const finish=()=>{if(done)return;done=true;clearTimeout(timer);resolve(W[name]||null);};
    const timer=setTimeout(finish,5000);s.addEventListener('load',finish,{once:true});s.addEventListener('error',finish,{once:true});
    if(!existing){s.src=url;s.async=true;D.head.append(s);}else if(W[name])finish();
  });}
  function animate(root){if(reduced()||!('IntersectionObserver' in W))return;
    const io=new IntersectionObserver(entries=>entries.forEach(({target,isIntersecting})=>{if(!isIntersecting){target.classList.remove('usn-fx-reveal');return;}if(target.matches(':focus-within'))return;target.classList.remove('usn-fx-reveal');void target.offsetWidth;target.classList.add('usn-fx-reveal');target.addEventListener('animationend',()=>target.classList.remove('usn-fx-reveal'),{once:true});}),{threshold:0,rootMargin:'0px 0px -12px 0px'});
    [...root.querySelectorAll('.usn-module-hero,.usn-stat,.card')].filter(e=>!e.closest('.modal')&&!e.parentElement.closest('.card,.usn-stat')).forEach((e,i)=>{e.style.setProperty('--usn-fx-delay',`${Math.min(i%3*65,130)}ms`);io.observe(e);});
  }
  function background(root){
    // Jangan menganggap canvas lama yang tidak terlihat sebagai wallpaper aktif.
    if(D.getElementById('usn-module-wallpaper'))return;
    if(Array.isArray(W.pJSDom)) W.pJSDom.slice().forEach(p=>{try{const c=p.pJS?.canvas?.el;if(c?.closest('#particles-js')) p.pJS.fn.vendors.destroypJS();}catch(e){}});
    const bg=D.createElement('div');bg.id='usn-module-wallpaper';bg.setAttribute('aria-hidden','true');D.body.prepend(bg);
    if(reduced())return;
    const canvas=D.createElement('canvas');bg.append(canvas);const ctx=canvas.getContext('2d');if(!ctx)return;
    let width=0,height=0,points=[],raf=0,last=0;const cursor={x:-9999,y:-9999};
    function resize(){width=W.innerWidth;height=W.innerHeight;const dpr=Math.min(W.devicePixelRatio||1,1.5);canvas.width=Math.round(width*dpr);canvas.height=Math.round(height*dpr);ctx.setTransform(dpr,0,0,dpr,0,0);points=Array.from({length:width<768?28:52},(_,i)=>({x:Math.random()*width,y:Math.random()*height,vx:(Math.random()-.5)*.75,vy:(Math.random()-.5)*.75,r:1.7+Math.random()*1.6,gold:i%3===0}));}
    function frame(t){raf=0;if(D.hidden||reduced())return;const dt=Math.min((t-last)/16.7||1,2);last=t;ctx.clearRect(0,0,width,height);
      points.forEach(p=>{p.x=(p.x+p.vx*dt+width)%width;p.y=(p.y+p.vy*dt+height)%height;const dx=p.x-cursor.x,dy=p.y-cursor.y,dist=Math.hypot(dx,dy);if(dist<125&&dist>1){p.x+=dx/dist*.55*dt;p.y+=dy/dist*.55*dt;ctx.beginPath();ctx.moveTo(p.x,p.y);ctx.lineTo(cursor.x,cursor.y);ctx.strokeStyle=`rgba(170,125,15,${.48*(1-dist/125)})`;ctx.stroke();}ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);ctx.fillStyle=p.gold?'#b78b26a0':'#8b000080';ctx.fill();});
      for(let i=0;i<points.length;i++)for(let j=i+1;j<points.length;j++){const a=points[i],b=points[j],d=Math.hypot(a.x-b.x,a.y-b.y);if(d<115){ctx.beginPath();ctx.moveTo(a.x,a.y);ctx.lineTo(b.x,b.y);ctx.strokeStyle=`rgba(139,0,0,${.24*(1-d/115)})`;ctx.stroke();}}
      raf=W.requestAnimationFrame(frame);
    }
    const start=()=>{if(!raf&&!D.hidden&&!reduced()){last=performance.now();raf=W.requestAnimationFrame(frame);}};
    const stop=()=>{if(raf)W.cancelAnimationFrame(raf);raf=0;};
    resize();start();W.addEventListener('resize',resize,{passive:true});W.addEventListener('pointermove',e=>{if(e.pointerType!=='touch'){cursor.x=e.clientX;cursor.y=e.clientY;bg.style.setProperty('--ux',`${e.clientX}px`);bg.style.setProperty('--uy',`${e.clientY}px`);}},{passive:true});D.addEventListener('pointerleave',()=>{cursor.x=cursor.y=-9999;});D.addEventListener('visibilitychange',()=>D.hidden?stop():start());W.addEventListener('pagehide',stop);W.addEventListener('pageshow',start);
    const mq=W.matchMedia('(prefers-reduced-motion: reduce)');mq.addEventListener?.('change',()=>{if(mq.matches){stop();ctx.clearRect(0,0,width,height);}else start();});
  }
  function afterLoader(){return new Promise(resolve=>{const start=Date.now();function check(){const active=D.documentElement.classList.contains('usn-loader-active')||!!D.querySelector('#fxWipe.cover,#fxWipe.go');if(!active||Date.now()-start>6000)resolve();else setTimeout(check,100);}check();});}
  ready(()=>{
    const root=D.querySelector('.usn-module');if(!root)return;D.body.classList.add('usn-module-fx');
    css('https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css',/sweetalert2/i);
    css('https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css',/alertify/i);
    const libs=Promise.all([library('Swal','https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js'),library('alertify','https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js')]);
    // Tunggu loader masuk sebelum animasi awal, bukan menambah loader.
    background(root);
    afterLoader().then(()=>animate(root));
    const allow=new WeakSet();let confirming=false;
    async function confirmAction(text){if(confirming)return false;confirming=true;try{await libs;if(!W.Swal||!W.Swal.fire)return W.confirm(text);const result=await W.Swal.fire({title:'Konfirmasi tindakan',text,icon:'warning',showCancelButton:true,confirmButtonText:'Ya, lanjutkan',cancelButtonText:'Batal',confirmButtonColor:'#8b0000',cancelButtonColor:'#64748b',reverseButtons:true,focusCancel:true});return result.isConfirmed;}finally{confirming=false;}}
    function go(link,e){if(typeof W.fxLeave==='function')W.fxLeave(link.href,e.clientX||W.innerWidth/2,e.clientY||W.innerHeight/2,'Memproses permintaan…');else W.location.assign(link.href);}
    W.addEventListener('click',e=>{const el=e.target.closest?.('[data-usn-confirm]');if(!el||!root.contains(el)||el.tagName==='FORM'||e.button!==0||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;if(el.disabled)return;e.preventDefault();e.stopImmediatePropagation();confirmAction(el.dataset.usnConfirm).then(ok=>{if(!ok)return;if(el.tagName==='A')go(el,e);else if(el.form)el.form.requestSubmit(el);});},true);
    W.addEventListener('submit',e=>{const form=e.target;if(!root.contains(form)||!form.matches('form[data-usn-confirm]')||allow.has(form))return;e.preventDefault();e.stopImmediatePropagation();const submitter=e.submitter;confirmAction(form.dataset.usnConfirm).then(ok=>{if(!ok)return;setTimeout(()=>{allow.add(form);const original=form.onsubmit;form.onsubmit=null;try{if(submitter)form.requestSubmit(submitter);else form.requestSubmit();}finally{form.onsubmit=original;allow.delete(form);}},0);});},true);
    const messages=Array.from(root.querySelectorAll('.alert-success,.alert-danger')).filter(e=>!e.closest('.modal')&&e.textContent.trim());
    const errors=messages.filter(e=>e.classList.contains('alert-danger')).map(e=>e.textContent.trim());
    const successes=messages.filter(e=>e.classList.contains('alert-success')).map(e=>e.textContent.trim());
    if(errors.length||successes.length)Promise.all([libs,afterLoader()]).then(async()=>{
      if(W.alertify){W.alertify.set('notifier','position','bottom-right');[...new Set(successes)].forEach(m=>W.alertify.success(escapeText(m),5));}
      else if(successes.length&&W.Swal&&!errors.length)await W.Swal.fire({icon:'success',title:'Berhasil',text:[...new Set(successes)].join('\n'),confirmButtonColor:'#8b0000'});
      if(errors.length&&W.Swal&&!W.Swal.isVisible?.())await W.Swal.fire({icon:'error',title:'Tindakan belum berhasil',text:[...new Set(errors)].join('\n'),confirmButtonText:'Periksa kembali',confirmButtonColor:'#8b0000'});
      else if(errors.length&&W.alertify)[...new Set(errors)].forEach(m=>W.alertify.error(escapeText(m),7));
      // Jika CDN gagal, pesan inline tetap terlihat.
    });
  });
})();

</script>

<style id="usn-premium-buttons-v6" media="screen">
/* V6: navigasi atas seragam; tombol transaksi dalam form/tabel tetap sesuai fungsinya. */
.usn-module .btn:not(.btn-link):not(.btn-close){
  display:inline-flex;align-items:center;justify-content:center;gap:.55rem;
  min-height:42px;min-width:0;max-width:100%;padding:.58rem .95rem;
  border-radius:11px;font-weight:700;line-height:1.35;text-decoration:none;
  letter-spacing:.005em;white-space:normal;overflow-wrap:anywhere;
  transition:transform .22s cubic-bezier(.2,.8,.2,1),box-shadow .22s,border-color .22s,background-color .22s,color .22s;
}
.usn-module .btn.btn-sm:not(.btn-link):not(.btn-close){min-height:35px;padding:.42rem .72rem;font-size:.78rem;gap:.4rem;border-radius:10px;}
.usn-module .btn.btn-lg{min-height:49px;padding:.8rem 1.25rem;}
.usn-module .btn:not(.btn-link):not(.btn-close):not(.disabled):not(:disabled):not([aria-disabled="true"]):hover{transform:translateY(-2px);}
.usn-module .btn:not(.btn-link):not(.btn-close):not(.disabled):not(:disabled):not([aria-disabled="true"]):active{transform:translateY(0) scale(.975);}
.usn-module .btn:is(:disabled,.disabled,[aria-disabled="true"]){opacity:.56;transform:none!important;box-shadow:none!important;}
.usn-module .btn:focus-visible,.usn-module .action-btn:focus-visible{outline:3px solid #bc8c13!important;outline-offset:3px;}
.usn-module .btn-maroon{color:#fff;background:linear-gradient(115deg,#800000,#a01c10);border:1px solid #750000;box-shadow:0 5px 12px #68000026,inset 0 1px 0 #ffffff26;}
.usn-module .btn-maroon:not(:disabled):not(.disabled):hover{background:linear-gradient(115deg,#650000,#8b0000);color:#fff;border-color:#b9953e;box-shadow:0 7px 16px #68000026;}
.usn-module .btn-gold{background:linear-gradient(135deg,#ffe46a,#e5b72e);border:1px solid #c9a23b;color:#392600;box-shadow:0 5px 14px #aa7b1b30,inset 0 1px 0 #ffffff9c;}
.usn-module .btn-gold:not(:disabled):not(.disabled):hover{background:linear-gradient(135deg,#ffed91,#e5b72e);color:#3d2700;box-shadow:0 9px 21px #c99b3348;}
.usn-module .btn:is(.btn-outline-secondary,.btn-outline-maroon,.btn-outline-primary,.btn-light){color:#800000;background:linear-gradient(145deg,#fff,#fff9f6);border:1px solid #e1c9b2;box-shadow:0 3px 9px #4a00000d;}
.usn-module .btn:is(.btn-outline-secondary,.btn-outline-maroon,.btn-outline-primary,.btn-light):not(:disabled):not(.disabled):hover{color:#650000;border-color:#ba9342;background:#fff4db;box-shadow:0 6px 15px #7955001c;}
.usn-module .btn.btn-outline-danger{color:#a41932;background:#fff7f8;border:1px solid #efbcc5;box-shadow:0 3px 9px #9c19300c;}
.usn-module .btn.btn-outline-danger:not(:disabled):not(.disabled):hover{color:#97162d;background:#ffe7ec;border-color:#cb5064;box-shadow:0 6px 14px #9c193022;}
.usn-module .usn-btn-icon{display:inline-grid;place-items:center;flex:0 0 auto;width:1.15em;height:1.15em;pointer-events:none;}
.usn-module .btn:is(.btn-outline-secondary,.btn-outline-maroon,.btn-outline-primary,.btn-light):not(.usn-button-back) > .usn-btn-icon{color:#8b0000;}
.usn-module .usn-btn-icon svg{display:block;width:100%;height:100%;fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;}
.usn-module .btn > svg:not(.usn-btn-svg){flex-shrink:0;max-width:22px;max-height:22px;}
/* Kembali: permukaan kaca terang dan ikon krem, senada dengan kartu statistik. */
.usn-module .btn.usn-button-back:not(.btn-link){
  justify-content:flex-start;gap:.6rem;min-height:44px;padding:.38rem .9rem .38rem .42rem!important;
  color:var(--usn-maroon)!important;background:linear-gradient(135deg,rgba(255,255,255,.98),rgba(255,249,239,.93))!important;
  border:1px solid #e1c9b2!important;border-radius:12px!important;
  box-shadow:0 4px 12px rgba(74,0,0,.075),inset 0 1px 0 #fff!important;
  font-size:.85rem;font-weight:750;letter-spacing:.005em;
}
.usn-module .btn.usn-button-back > .usn-btn-icon,.usn-module .btn.usn-button-back > svg{
  width:30px;height:30px;max-width:30px;max-height:30px;flex:0 0 30px;
  padding:6px;margin:0!important;box-sizing:border-box;border-radius:9px;
  background:linear-gradient(135deg,#fff3cc,#f9e9df);color:var(--usn-maroon);
  border:1px solid #eed9af;box-shadow:none;transition:transform .22s,background-color .22s;
}
.usn-module .btn.usn-button-back > .usn-btn-icon svg{width:16px;height:16px;}
.usn-module .btn.usn-button-back:not(:disabled):not(.disabled):not([aria-disabled="true"]):hover{background:linear-gradient(135deg,#fff,#fff2d0)!important;border-color:#c5a14a!important;color:#650000!important;box-shadow:0 7px 16px rgba(74,0,0,.12)!important;}
.usn-module .btn.usn-button-back:not(:disabled):not(.disabled):not([aria-disabled="true"]):hover > .usn-btn-icon,.usn-module .btn.usn-button-back:not(:disabled):not(.disabled):not([aria-disabled="true"]):hover > svg{transform:translateX(-2px);background:#ffe9a5;}
.usn-module .btn.usn-button-back:is(:disabled,.disabled,[aria-disabled="true"]){box-shadow:none!important;}
.usn-module .action-btn{border-radius:11px;border:1px solid transparent;transition:transform .2s,box-shadow .2s,background-color .2s,color .2s;}
.usn-module .action-btn.edit{border-color:#c4e1ef;}.usn-module .action-btn.delete{border-color:#f4c3cf;}
.usn-module .action-btn:not(:disabled):hover{transform:translateY(-3px);box-shadow:0 6px 14px #0f172a22;}
.usn-module .action-btn:not(:disabled):active{transform:scale(.96);}
@media(max-width:575px){.usn-module .btn:not(.btn-link):not(.btn-close){padding:.58rem .82rem;}.usn-module .btn.btn-sm:not(.btn-link){min-height:36px;padding:.4rem .62rem;}.usn-module .btn.usn-button-back{min-height:44px;font-size:.82rem;}.usn-module .btn.usn-button-back > .usn-btn-icon,.usn-module .btn.usn-button-back > svg{width:30px;height:30px;flex-basis:30px;padding:6px;}}
@media(prefers-reduced-motion:reduce){.usn-module .btn,.usn-module .btn.usn-button-back > .usn-btn-icon,.usn-module .btn.usn-button-back > svg,.usn-module .action-btn{transition:none!important;transform:none!important;}}
@media print{.usn-module .btn,.usn-module .action-btn{display:none!important;}}

/* Semua navigasi atas: bentuk, ukuran, ikon, warna, dan hover identik. */
.usn-module .btn.usn-top-nav:not(.btn-link):not(.btn-close){
  display:inline-flex!important;align-items:center!important;justify-content:flex-start!important;
  gap:.6rem!important;min-height:44px!important;max-width:100%;min-width:0;
  padding:.38rem .9rem .38rem .42rem!important;
  border:1px solid #e1c9b2!important;border-radius:12px!important;
  background:linear-gradient(135deg,rgba(255,255,255,.98),rgba(255,249,239,.93))!important;
  color:#800000!important;box-shadow:0 4px 12px rgba(74,0,0,.075),inset 0 1px 0 #fff!important;
  font-size:.85rem!important;font-weight:750!important;line-height:1.35!important;
  text-transform:none!important;letter-spacing:.005em!important;text-align:left;
  white-space:normal;overflow-wrap:anywhere;vertical-align:middle;
}
.usn-module .btn.usn-top-nav > .usn-btn-icon{
  display:inline-grid!important;place-items:center!important;flex:0 0 30px!important;
  width:30px!important;height:30px!important;max-width:30px!important;max-height:30px!important;
  padding:6px!important;margin:0!important;box-sizing:border-box!important;border-radius:9px!important;
  background:linear-gradient(135deg,#fff3cc,#f9e9df)!important;color:#800000!important;
  border:1px solid #eed9af!important;box-shadow:none!important;pointer-events:none;
  transition:transform .22s,background .22s;
}
.usn-module .btn.usn-top-nav > .usn-btn-icon > :is(svg,i,img,.icon){width:16px!important;height:16px!important;max-width:16px!important;max-height:16px!important;margin:0!important;padding:0!important;display:block;flex:none!important;}
.usn-module .btn.usn-top-nav:not(:disabled):not(.disabled):not([aria-disabled="true"]):hover{
  background:linear-gradient(135deg,#fff,#fff2d0)!important;border-color:#c5a14a!important;
  color:#650000!important;box-shadow:0 7px 16px rgba(74,0,0,.12)!important;
  transform:translateY(-2px);
}
.usn-module .btn.usn-top-nav:not(:disabled):not(.disabled):not([aria-disabled="true"]):hover > .usn-btn-icon{background:#ffe9a5!important;transform:translateY(-1px);}
.usn-module .btn.usn-top-nav.usn-button-back:not(:disabled):not(.disabled):not([aria-disabled="true"]):hover > .usn-btn-icon{transform:translateX(-2px);}
.usn-module .btn.usn-top-nav:not(:disabled):not(.disabled):not([aria-disabled="true"]):active{transform:scale(.975);}
.usn-module .btn.usn-top-nav:is(:disabled,.disabled,[aria-disabled="true"]){opacity:.56;transform:none!important;box-shadow:none!important;}
.usn-module .usn-top-nav-group{display:flex!important;flex-wrap:wrap!important;align-items:center!important;gap:.65rem!important;min-width:0;}
.usn-module .usn-top-nav-group > .usn-top-nav{margin:0!important;}
@media(max-width:575px){.usn-module .btn.usn-top-nav:not(.btn-link):not(.btn-close){font-size:.82rem!important;max-width:100%;}.usn-module .usn-top-nav-group{gap:.5rem!important;}.usn-module .usn-top-nav-group > .usn-top-nav{flex:0 1 auto;}}
@media(prefers-reduced-motion:reduce){.usn-module .btn.usn-top-nav,.usn-module .btn.usn-top-nav > .usn-btn-icon{transition:none!important;transform:none!important;}}
@media print{.usn-module .btn.usn-top-nav{display:none!important;}}
</style>
<script id="usn-premium-buttons-v6-js">
(() => {
  'use strict';
  const D=document, W=window;
  if(W.usnPremiumButtonsV6)return;
  W.usnPremiumButtonsV6=true;
  const ns='http://www.w3.org/2000/svg';
  const paths={back:'M19 12H5m7 7-7-7 7-7',search:'M10.5 10.5m-6 0a6 6 0 1 0 12 0a6 6 0 1 0-12 0M15 15l5 5',plus:'M12 5v14M5 12h14',save:'M5 4h12l3 3v13H4V4h1zm3 0v6h8V4M8 20v-6h8v6',view:'M3 12s3-6 9-6 9 6 9 6-3 6-9 6-9-6-9-6zm9-2a2 2 0 1 0 0 4 2 2 0 1 0 0-4',arrow:'M5 12h14m-7-7 7 7-7 7',print:'M6 8V3h12v5M6 17H4a1 1 0 0 1-1-1v-6h18v6a1 1 0 0 1-1 1h-2M6 14h12v7H6zM17 12h1',check:'m5 12 4 4L19 6',reset:'M4 11a8 8 0 1 1 2 7M4 5v6h6',close:'m6 6 12 12M18 6 6 18',trash:'M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5m4-5v5',edit:'m4 20 4-1 12-12-3-3L5 16l-1 4zm10-13 3 3',upload:'M12 16V4m-5 5 5-5 5 5M4 16v4h16v-4'};
  function icon(kind){const span=D.createElement('span');span.className='usn-btn-icon';span.setAttribute('aria-hidden','true');const svg=D.createElementNS(ns,'svg');svg.setAttribute('viewBox','0 0 24 24');svg.setAttribute('focusable','false');const p=D.createElementNS(ns,'path');p.setAttribute('d',paths[kind]);svg.append(p);span.append(svg);return span;}
  function classify(label){
    if(/^(?:kembali\b|back\b)/i.test(label))return 'back';
    if(/^(?:batal(?:kan)?\b|tutup\b)/i.test(label))return 'close';
    if(/^(?:hapus|nonaktifkan)\b/i.test(label))return 'trash';
    if(/^cetak\b/i.test(label))return 'print';
    if(/^cari\b/i.test(label))return 'search';
    if(/^(?:tambah|daftarkan)\b/i.test(label))return 'plus';
    if(/^simpan\b/i.test(label))return 'save';
    if(/^(?:reset|lepas filter)\b/i.test(label))return 'reset';
    if(/^(?:edit|perbarui)\b/i.test(label))return 'edit';
    if(/^(?:ganti foto|unggah|upload)\b/i.test(label))return 'upload';
    if(/^(?:lihat|riwayat)\b/i.test(label))return 'view';
    if(/^(?:ya,?|catat|serahkan|siapkan|perpanjang)\b/i.test(label))return 'check';
    if(/^(?:layani|pinjam|pesankan|periksa|buka|manajemen|kelola)\b/i.test(label))return 'arrow';
    return null;
  }
  function isTopNav(el){
    // Tautan/tombol navigasi di area luar kartu atau di header kartu.
    // Jangan samakan tombol transaksi, pagination, tab, atau modal.
    if(el.closest('form,table,.table-responsive,.modal,.pagination,.nav-tabs,.dropdown-menu,.card-body,.card-footer,.usn-stat,.stat-card'))return false;
    return !el.closest('.card') || !!el.closest('.card-header');
  }
  function boxExistingIcon(el){
    if(el.querySelector(':scope > .usn-btn-icon'))return true;
    const existing=el.querySelector(':scope > svg,:scope > i.icon,:scope > i[class*="ti-"],:scope > .icon,:scope > img');
    if(!existing)return false;
    const wrap=D.createElement('span');wrap.className='usn-btn-icon';wrap.setAttribute('aria-hidden','true');
    existing.before(wrap);wrap.append(existing);return true;
  }
  function decorate(){
    const groups=new Set();
    D.querySelectorAll('.usn-module :is(a,button).btn:not(.btn-link):not(.btn-close)').forEach(el=>{
      if(el.dataset.usnPremiumButton==='1')return;
      const label=el.textContent.trim().replace(/^[\s←‹«↩➜→+−\-]+/u,'').replace(/^\d+\.\s*/,'');
      const top=isTopNav(el);
      const kind=classify(label)||(top&&label?'arrow':null);if(!kind)return;
      el.dataset.usnPremiumButton='1';
      if(kind==='back')el.classList.add('usn-button-back');
      if(top){el.classList.add('usn-top-nav');groups.add(el.parentElement);}
      // Hilangkan panah tekstual lama hanya pada tombol kembali.
      if(kind==='back')for(const n of el.childNodes){if(n.nodeType===3&&/^\s*[←‹«↩]+\s*/u.test(n.textContent)){n.textContent=n.textContent.replace(/^\s*[←‹«↩]+\s*/u,'');break;}}
      if(top&&boxExistingIcon(el))return;
      if(el.querySelector('svg,i.icon,i[class*="ti-"],.usn-btn-icon,img,.icon'))return;
      el.prepend(icon(kind));
    });
    // Rapikan baris yang isinya hanya tombol, tanpa memindahkan elemen atau form.
    groups.forEach(parent=>{
      if(!parent||parent.matches('.usn-module,.container,.container-xl,.card-header'))return;
      const children=[...parent.children];
      if(children.length>1&&children.every(el=>el.classList.contains('usn-top-nav'))&&![...parent.childNodes].some(n=>n.nodeType===3&&n.textContent.trim()))parent.classList.add('usn-top-nav-group');
    });
  }
  if(D.readyState==='loading')D.addEventListener('DOMContentLoaded',decorate,{once:true});else decorate();
})();
</script>

<!-- USN: global print rules V2. Screen UI unchanged. -->
<style id="usn-module-print-v2" media="print">
/* Reserve high specificity for the print-only rules. These IDs do not need to exist. */
html:not(#usn-print-override-a):not(#usn-print-override-b):not(#usn-print-override-c) body :is(
  .no-print,.d-print-none,.print-hide,[data-no-print],.btn,.btn-print,.action-btn,
  .usn-top-nav,.usn-top-nav-group,.usn-button-back,button,[role="button"],
  input[type="button"],input[type="submit"],input[type="reset"],input[type="image"],
  a[onclick*="print"],.navbar,.navbar-floating,.usn-breadcrumb,.usn-footer,
  .pagination,.dropdown-menu,.modal,.modal-backdrop,.swal2-container,.alertify,.alertify-notifier,
  #fxTop,#fxLoad,#fxScroll,#fxWipe,#fxGlow,#custom-preloader,#particles-js,#usn-module-wallpaper,
  #leaveWipe,#usnPublicLoginWipe,.pace,.bg-abstract-orbs,.js-tilt-glare,
  #debug-icon,#debug-bar,#debug-toolbar,#ci-debug-toolbar,#toolbarContainer,
  #debugbar,#debugbar_dynamic,#debugbar_loader,.debug-bar,.debugbar,.ci-debug-toolbar,
  #fxBackTop,#backToTop,.back-to-top,.scroll-to-top
) {display:none!important;visibility:hidden!important;}
html,body,html body.usn-admin,html body.usn-module-fx,html body:has(.usn-module){background:#fff!important;color:#000!important;overflow:visible!important;height:auto!important;min-height:0!important;}
html body *,html body *::before,html body *::after{animation:none!important;transition:none!important;}
html body :is([data-aos],.usn-fx-reveal,.fx-reveal,.fx-rv,.tilt-card,.sw>span){opacity:1!important;transform:none!important;}
html body :is(.page,.page-wrapper,.page-body,.usn-main-content,.usn-module,.usn-module>.container-xl){background:transparent!important;height:auto!important;min-height:0!important;overflow:visible!important;max-width:none!important;}
html body :is(.usn-main-content,.usn-module){padding:0!important;margin:0!important;}
html body .usn-module :is(.card,.usn-stat,.usn-module-hero){background:#fff!important;color:#000!important;box-shadow:none!important;backdrop-filter:none!important;overflow:visible!important;transform:none!important;}
html body .usn-module .usn-module-hero{border:0!important;min-height:0!important;padding:0!important;}
html body .usn-module .usn-module-hero :is(h1,p,.usn-hero-kicker){color:#000!important;text-shadow:none!important;}
html body .usn-module .usn-module-hero::before,html body .usn-module .usn-module-hero::after,html body .usn-module .usn-hero-mark{display:none!important;}
html body .table-responsive{overflow:visible!important;max-height:none!important;}
html body thead{display:table-header-group;}
html body tbody tr{break-inside:avoid;page-break-inside:avoid;}
/* Do not hide .header/.footer or ordinary links: these may be report data or signatures. */
</style>
