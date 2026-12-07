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
    const io=new IntersectionObserver(entries=>entries.forEach(({target,isIntersecting})=>{if(!isIntersecting)return;io.unobserve(target);if(target.matches(':focus-within')||target.closest('[data-aos]'))return;target.classList.add('usn-fx-reveal');target.addEventListener('animationend',()=>target.classList.remove('usn-fx-reveal'),{once:true});}),{threshold:0,rootMargin:'0px 0px -12px 0px'});
    [...root.querySelectorAll('.usn-module-hero,.usn-stat,.card')].filter(e=>!e.closest('.modal')&&!e.parentElement.closest('.card,.usn-stat')).forEach((e,i)=>{e.style.setProperty('--usn-fx-delay',`${Math.min(i%3*65,130)}ms`);io.observe(e);});
  }
  function background(root){
    // Jangan membuat canvas kedua jika layout sudah memiliki partikel.
    if(D.querySelector('#particles-js canvas, #tsparticles canvas, .particles-js-canvas-el'))return;
    const bg=D.createElement('div');bg.className='usn-fx-bg';bg.setAttribute('aria-hidden','true');root.prepend(bg);
    if(reduced())return;
    const canvas=D.createElement('canvas');bg.append(canvas);const ctx=canvas.getContext('2d');if(!ctx)return;
    let width=0,height=0,points=[],raf=0,last=0;const cursor={x:-9999,y:-9999};
    function resize(){width=W.innerWidth;height=W.innerHeight;const dpr=Math.min(W.devicePixelRatio||1,1.5);canvas.width=Math.round(width*dpr);canvas.height=Math.round(height*dpr);ctx.setTransform(dpr,0,0,dpr,0,0);points=Array.from({length:width<768?22:42},(_,i)=>({x:Math.random()*width,y:Math.random()*height,vx:(Math.random()-.5)*.35,vy:(Math.random()-.5)*.35,r:1.4+Math.random()*1.5,gold:i%3===0}));}
    function frame(t){raf=0;if(D.hidden||reduced())return;const dt=Math.min((t-last)/16.7||1,2);last=t;ctx.clearRect(0,0,width,height);
      points.forEach(p=>{p.x=(p.x+p.vx*dt+width)%width;p.y=(p.y+p.vy*dt+height)%height;const dx=p.x-cursor.x,dy=p.y-cursor.y,dist=Math.hypot(dx,dy);if(dist<125&&dist>1){p.x+=dx/dist*.55*dt;p.y+=dy/dist*.55*dt;ctx.beginPath();ctx.moveTo(p.x,p.y);ctx.lineTo(cursor.x,cursor.y);ctx.strokeStyle=`rgba(170,125,15,${.16*(1-dist/125)})`;ctx.stroke();}ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);ctx.fillStyle=p.gold?'#b78b2650':'#8b000035';ctx.fill();});
      for(let i=0;i<points.length;i++)for(let j=i+1;j<points.length;j++){const a=points[i],b=points[j],d=Math.hypot(a.x-b.x,a.y-b.y);if(d<115){ctx.beginPath();ctx.moveTo(a.x,a.y);ctx.lineTo(b.x,b.y);ctx.strokeStyle=`rgba(139,0,0,${.11*(1-d/115)})`;ctx.stroke();}}
      raf=W.requestAnimationFrame(frame);
    }
    const start=()=>{if(!raf&&!D.hidden&&!reduced()){last=performance.now();raf=W.requestAnimationFrame(frame);}};
    const stop=()=>{if(raf)W.cancelAnimationFrame(raf);raf=0;};
    resize();start();W.addEventListener('resize',resize,{passive:true});W.addEventListener('pointermove',e=>{if(e.pointerType!=='touch'){cursor.x=e.clientX;cursor.y=e.clientY;}},{passive:true});D.addEventListener('pointerleave',()=>{cursor.x=cursor.y=-9999;});D.addEventListener('visibilitychange',()=>D.hidden?stop():start());W.addEventListener('pagehide',stop);W.addEventListener('pageshow',start);
    const mq=W.matchMedia('(prefers-reduced-motion: reduce)');mq.addEventListener?.('change',()=>{if(mq.matches){stop();ctx.clearRect(0,0,width,height);}else start();});
  }
  function afterLoader(){return new Promise(resolve=>{const start=Date.now();function check(){const active=D.documentElement.classList.contains('usn-loader-active')||!!D.querySelector('#fxWipe.cover,#fxWipe.go');if(!active||Date.now()-start>6000)resolve();else setTimeout(check,100);}check();});}
  ready(()=>{
    const root=D.querySelector('.usn-module');if(!root)return;D.body.classList.add('usn-module-fx');
    css('https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css',/sweetalert2/i);
    css('https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css',/alertify/i);
    const libs=Promise.all([library('Swal','https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js'),library('alertify','https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js')]);
    // Tunggu loader masuk sebelum animasi awal, bukan menambah loader.
    afterLoader().then(()=>{animate(root);background(root);});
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
      if(errors.length&&W.Swal)await W.Swal.fire({icon:'error',title:'Tindakan belum berhasil',text:[...new Set(errors)].join('\n'),confirmButtonText:'Periksa kembali',confirmButtonColor:'#8b0000'});
      else if(errors.length&&W.alertify)[...new Set(errors)].forEach(m=>W.alertify.error(escapeText(m),7));
      // Jika CDN gagal, pesan inline tetap terlihat.
    });
  });
})();
