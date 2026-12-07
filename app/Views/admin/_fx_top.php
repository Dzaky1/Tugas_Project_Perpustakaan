<?php /** Loader navy mandiri, tepat setelah body. Menggantikan _fx_top.php. */ ?>
<style id="usn-loader-direct-css">
/* Loader mandiri. Prioritas lebih tinggi daripada aturan #fxWipe lama. */
#fxWipe[data-usn-navy] {
 position:fixed!important; inset:0!important; z-index:2000000!important;
 width:100%!important; height:100%!important; margin:0!important;
 box-sizing:border-box!important; isolation:isolate!important; overflow:hidden!important;
 display:flex!important; flex-direction:column!important; align-items:center!important;
 justify-content:center!important; gap:8px!important; padding:20px!important;
 background:radial-gradient(circle at 50% 35%,#2a0000 0%,#0f172a 62%,#050810 100%)!important;
 color:#fff!important; text-align:center!important;
 font-family:'Plus Jakarta Sans',Arial,sans-serif!important;
 clip-path:none!important; opacity:0!important; visibility:hidden!important; pointer-events:none!important;
 transition:opacity .32s ease,visibility 0s .32s!important;
}
#fxWipe[data-usn-navy]::before {content:'';position:absolute;inset:0;z-index:-1;pointer-events:none;opacity:.5;background-image:linear-gradient(rgba(255,215,0,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,215,0,.06) 1px,transparent 1px);background-size:46px 46px;mask-image:radial-gradient(circle,#000,transparent 70%)}
#fxWipe[data-usn-navy].cover,#fxWipe[data-usn-navy].go {opacity:1!important;visibility:visible!important;pointer-events:auto!important;transition:none!important}
#fxWipe[data-usn-navy].reveal {opacity:0!important;visibility:hidden!important;pointer-events:none!important;transition:opacity .32s ease,visibility 0s .32s!important}
#fxWipe[data-usn-navy] .usn-ring {position:relative!important;display:grid!important;place-items:center!important;width:150px!important;height:150px!important;max-width:150px!important;max-height:150px!important;min-width:150px!important;min-height:150px!important;margin:0 0 18px!important;flex:0 0 150px!important;box-sizing:border-box!important}
#fxWipe[data-usn-navy] .usn-ring svg {position:absolute!important;inset:0!important;display:block!important;width:150px!important;height:150px!important;max-width:150px!important;max-height:150px!important;transform:rotate(-90deg)!important;overflow:visible!important;fill:none!important}
#fxWipe[data-usn-navy] .usn-ring circle {fill:none!important;stroke-width:4!important}
#fxWipe[data-usn-navy] .usn-track {stroke:rgba(255,255,255,.12)!important}
#fxWipe[data-usn-navy] .usn-progress {stroke:#FFD700!important;stroke-linecap:round!important;filter:drop-shadow(0 0 7px rgba(255,215,0,.8));transition:stroke-dashoffset .16s linear}
#fxWipe[data-usn-navy] .usn-ring img {position:relative!important;display:block!important;width:104px!important;height:104px!important;min-width:104px!important;min-height:104px!important;max-width:104px!important;max-height:104px!important;object-fit:cover!important;border-radius:50%!important;border:3px solid #FFD700!important;background:#fff!important;box-shadow:0 0 40px rgba(255,215,0,.35)!important;box-sizing:border-box!important;margin:0!important}
#fxWipe[data-usn-navy] .usn-ring img[hidden] {display:none!important}
#fxWipe[data-usn-navy] .usn-brand {display:block!important;font:700 clamp(1.8rem,4vw,2.2rem)/1.25 'Playfair Display',Georgia,serif!important;letter-spacing:.04em!important;color:#fff!important;text-shadow:0 0 24px rgba(255,215,0,.35)!important;margin:0 0 2px!important}
#fxWipe[data-usn-navy] .usn-percent {font-size:1.05rem!important;font-weight:800!important;color:#FFD700!important;letter-spacing:.12em!important;font-variant-numeric:tabular-nums!important}
#fxWipe[data-usn-navy] .fx-w-txt {font-size:.85rem!important;font-weight:600!important;color:rgba(255,255,255,.7)!important;letter-spacing:normal!important;min-height:1.3em!important;max-width:90vw!important;opacity:1!important;transform:none!important}
html.usn-loader-active,html.usn-loader-active body {overflow:hidden!important}
html.usn-loader-active #fxLoad,html.usn-blue-loader .pace {display:none!important}
html.usn-blue-loader #custom-preloader,html.usn-blue-loader #usn-page-loader {display:none!important}
@media(prefers-reduced-motion:reduce){#fxWipe[data-usn-navy],#fxWipe[data-usn-navy] *{transition:none!important;animation:none!important}}
@media print{#fxWipe[data-usn-navy],#fxLoad,#fxScroll,#fxGlow,#fxTop{display:none!important}html.usn-loader-active,html.usn-loader-active body{overflow:visible!important}}
</style>

<div id="fxLoad" aria-hidden="true"><i></i></div>
<div id="fxScroll" aria-hidden="true"></div>
<div id="fxWipe" data-usn-navy aria-hidden="true">
    <div class="usn-ring">
        <svg width="150" height="150" viewBox="0 0 120 120" aria-hidden="true" fill="none">
            <circle class="usn-track" cx="60" cy="60" r="56" fill="none" stroke="rgba(255,255,255,.12)" stroke-width="4"/>
            <circle class="usn-progress" cx="60" cy="60" r="56" fill="none" stroke="#FFD700" stroke-width="4" stroke-dasharray="351.858" stroke-dashoffset="351.858"/>
        </svg>
        <img src="<?= esc(base_url('assets/img/logo-usp.jpg'), 'attr'); ?>" width="104" height="104" alt="Logo USN Papua" onerror="this.hidden=true">
    </div>
    <strong class="usn-brand">USN PAPUA</strong>
    <span class="usn-percent" aria-hidden="true">0%</span>
    <span class="fx-w-txt" role="status" aria-live="polite">Menghubungkan ke server…</span>
</div>
<script>
(function () {
    'use strict';
    const D=document, W=window, H=D.documentElement, w=D.getElementById('fxWipe');
    if (!w || W.usnBlueLoader) return;
    H.classList.add('usn-blue-loader');
    const ring=w.querySelector('.usn-progress'), pct=w.querySelector('.usn-percent'), text=w.querySelector('.fx-w-txt');
    const C=2*Math.PI*56, RM=!!(W.matchMedia && W.matchMedia('(prefers-reduced-motion: reduce)').matches);
    let timer, watchdog, closeTimer, loadTimer, value=0, mode='', start=0;
    W.usnEntryReady=false;
    function set(n){value=n;pct.textContent=Math.round(n)+'%';ring.style.strokeDasharray=C;ring.style.strokeDashoffset=C*(1-n/100);}
    function clear(){clearInterval(timer);clearTimeout(watchdog);clearTimeout(closeTimer);clearTimeout(loadTimer);}
    function ready(){if(W.usnEntryReady)return;W.usnEntryReady=true;D.dispatchEvent(new Event('usn:entry-ready'));}
    function reset(){clear();mode='';w.className='';w.setAttribute('aria-hidden','true');H.classList.remove('usn-loader-active');ready();}
    function finish(ok){if(mode!=='entry')return;clear();if(ok){set(100);text.textContent='Selamat datang!';}else{text.textContent='Membuka halaman…';}mode='finishing';closeTimer=setTimeout(function(){w.classList.add('reveal');closeTimer=setTimeout(reset,RM?0:340);},RM?0:180);}
    function show(kind,label){clear();mode=kind;start=performance.now();w.className=kind==='entry'?'cover':'go';w.setAttribute('aria-hidden','false');H.classList.add('usn-loader-active');set(8);text.textContent=label;timer=setInterval(function(){set(Math.min(90,value+(92-value)*.085));if(mode==='entry'){text.textContent=value<35?'Menghubungkan ke server…':value<65?'Memuat data perpustakaan…':'Menyiapkan antarmuka…';}},150);watchdog=setTimeout(function(){if(mode==='entry')finish(false);else reset();},kind==='entry'?6500:30000);}
    W.usnBlueLoader={show:function(label){show('exit',label||'Memuat halaman…');},reset:reset};
    if ('MutationObserver' in W) new MutationObserver(function(){
        if(w.classList.contains('go') && mode!=='exit') show('exit',text.textContent||'Memuat halaman…');
        else if(!w.classList.contains('go') && !w.classList.contains('cover') && mode) reset();
    }).observe(w,{attributes:true,attributeFilter:['class']});
    try{sessionStorage.removeItem('fxLeave');}catch(e){}
    show('entry','Menghubungkan ke server…');
    function loaded(){if(mode!=='entry')return;loadTimer=setTimeout(function(){finish(true);},RM?0:Math.max(0,400-(performance.now()-start)));}
    if(D.readyState==='complete')loaded();else W.addEventListener('load',loaded,{once:true});
    W.addEventListener('pageshow',function(e){if(e.persisted)reset();});
})();
</script>
