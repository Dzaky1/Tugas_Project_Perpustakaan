<?php
/**
 * Efek bersama panel admin (CSS). Dipakai oleh admin/dashboard dan admin/layout.
 * Taruh di <head>, SETELAH <style> halaman agar bisa menimpa. Tidak ada query / perubahan data.
 */
?>
<style id="fx-style">
/* =========================================================
   3. PEMUATAN: progress bar atas, progress scroll, tirai transisi
   ========================================================= */
#fxLoad{position:fixed;top:0;left:0;right:0;height:3px;z-index:2000001;pointer-events:none;opacity:0;transition:opacity .3s}
#fxLoad.on{opacity:1}
#fxLoad i{display:block;position:relative;height:100%;width:100%;transform:scaleX(0);transform-origin:0 50%;background:linear-gradient(90deg,#8B0000,#FFD700 65%,#fff);box-shadow:0 0 12px rgba(255,215,0,.85);transition:transform .35s ease-out}
#fxLoad i::after{content:'';position:absolute;right:0;top:-4px;width:90px;height:11px;background:radial-gradient(closest-side,rgba(255,215,0,.95),transparent)}
.pace{pointer-events:none}
.pace .pace-progress{position:fixed;top:0;right:100%;width:100%;background:linear-gradient(90deg,#8B0000,#FFD700);height:3px;box-shadow:0 0 10px #FFD700;z-index:2000001}
.pace .pace-activity{display:none}

#fxScroll{position:fixed;left:0;bottom:0;width:100%;height:4px;transform:scaleX(0);transform-origin:0 50%;background:linear-gradient(90deg,#FFD700,#8B0000);z-index:1029;pointer-events:none;opacity:.9}

#fxWipe{position:fixed;inset:0;z-index:2000000;pointer-events:none;visibility:hidden;color:#fff;
  background:radial-gradient(circle at 50% 38%,#8B0000 0%,#4A0000 55%,#1a0000 100%);
  clip-path:circle(0 at var(--cx,50%) var(--cy,50%));
  display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px}
#fxWipe .fx-in{opacity:0;transform:translateY(12px)}
#fxWipe .fx-w-logo{width:84px;height:84px;border-radius:50%;border:3px solid #FFD700;box-shadow:0 0 0 8px rgba(255,215,0,.12),0 0 40px rgba(255,215,0,.45);overflow:hidden;background:#fff;display:grid;place-items:center}
#fxWipe .fx-w-logo img{width:100%;height:100%;object-fit:cover}
#fxWipe .fx-w-txt{font-size:.8rem;letter-spacing:.34em;font-weight:800;color:#FFD700}
#fxWipe .fx-w-line{width:160px;height:3px;border-radius:3px;background:rgba(255,255,255,.14);position:relative;overflow:hidden}
#fxWipe .fx-w-line::after{content:'';position:absolute;inset:0 auto 0 -45%;width:45%;background:#FFD700;box-shadow:0 0 10px #FFD700;animation:fxSlide 1.1s infinite cubic-bezier(.4,0,.2,1)}
@keyframes fxSlide{to{left:100%}}
#fxWipe.go{visibility:visible;pointer-events:all;clip-path:circle(150% at var(--cx,50%) var(--cy,50%));transition:clip-path .7s cubic-bezier(.7,0,.2,1)}
#fxWipe.go .fx-in{opacity:1;transform:none;transition:opacity .4s .3s,transform .5s .3s}
#fxWipe.cover{visibility:visible;pointer-events:all;clip-path:circle(150% at 50% 50%);transition:none}
#fxWipe.cover .fx-in{opacity:1;transform:none;transition:none}
#fxWipe.cover.reveal{clip-path:circle(0 at 50% 50%);transition:clip-path .85s cubic-bezier(.7,0,.2,1),visibility 0s .85s}
#fxWipe.cover.reveal .fx-in{opacity:0;transition:opacity .3s}
html.fx-skip-pre #custom-preloader{display:none!important}

/* =========================================================
   1. ANIMASI MUNCUL SAAT SCROLL (halaman layout) + hitung angka
   ========================================================= */
.fx-rv{opacity:0;transform:translate3d(0,var(--dy,34px),0) scale(.985);transition:opacity .7s ease,transform .85s cubic-bezier(.2,.8,.2,1);transition-delay:var(--d,0ms);will-change:opacity,transform}
.fx-rv.in{opacity:1;transform:none}
.fx-count{font-variant-numeric:tabular-nums}

/* =========================================================
   4. LATAR INTERAKTIF: cahaya kursor + orb paralaks
   ========================================================= */
#fxGlow{position:fixed;left:0;top:0;width:440px;height:440px;margin:-220px 0 0 -220px;border-radius:50%;pointer-events:none;z-index:-1;opacity:0;transition:opacity .45s;will-change:transform;
  background:radial-gradient(circle,rgba(255,215,0,.2),rgba(139,0,0,.07) 46%,transparent 70%)}
.bg-abstract-orbs::before{translate:calc(var(--px,0)*-44px) calc(var(--py,0)*-44px);transition:translate .7s ease-out}
.bg-abstract-orbs::after{translate:calc(var(--px,0)*54px) calc(var(--py,0)*54px);transition:translate .7s ease-out}

/* Navbar: menempel, menyusut, dan bersembunyi saat scroll ke bawah */
.navbar-floating{position:sticky;top:10px;transition:margin .4s,max-width .4s,padding .4s,box-shadow .4s,background .4s,transform .5s cubic-bezier(.2,.8,.2,1)}
.navbar-floating.fx-hide{transform:translateY(-160%)}

/* Tombol lonceng notifikasi + petunjuk pintasan */
.nav-bell{position:relative;width:42px;height:42px;flex:0 0 42px;border-radius:50%;border:1px solid rgba(255,215,0,.35);background:rgba(255,255,255,.08);color:#FFD700;display:grid;place-items:center;cursor:pointer;transition:background .3s,transform .3s,box-shadow .3s}
.nav-bell:hover{background:rgba(255,215,0,.18);box-shadow:0 0 18px rgba(255,215,0,.35)}
.nav-bell.ring svg{animation:fxRing .9s ease}
@keyframes fxRing{0%,100%{transform:rotate(0)}15%{transform:rotate(16deg)}30%{transform:rotate(-14deg)}45%{transform:rotate(10deg)}60%{transform:rotate(-8deg)}75%{transform:rotate(4deg)}}
.bell-cnt{position:absolute;top:-4px;right:-4px;min-width:19px;height:19px;padding:0 5px;border-radius:19px;background:#FFD700;color:#4A0000;font:800 .66rem/19px 'Plus Jakarta Sans',sans-serif;text-align:center;transform:scale(0);transition:transform .35s cubic-bezier(.2,1.6,.4,1);box-shadow:0 0 0 2px #4A0000}
.bell-cnt.on{transform:scale(1)}
.nav-kbd{margin-left:6px;padding:3px 7px;border-radius:6px;background:rgba(139,0,0,.1);color:#8B0000;font:800 .68rem/1 'Plus Jakarta Sans',sans-serif}
.nav-search-box:focus-within .nav-kbd{display:none}

/* Tombol kembali ke atas dengan cincin progres scroll */
#fxTop{position:fixed;left:22px;bottom:26px;width:48px;height:48px;border-radius:50%;border:2px solid #FFD700;background:linear-gradient(135deg,#8B0000,#4A0000);color:#FFD700;display:grid;place-items:center;cursor:pointer;z-index:1040;opacity:0;transform:scale(.6) translateY(20px);pointer-events:none;transition:opacity .35s,transform .45s cubic-bezier(.2,.9,.3,1.3);box-shadow:0 12px 26px rgba(74,0,0,.35)}
#fxTop.show{opacity:1;transform:none;pointer-events:auto}
#fxTop::before{content:'';position:absolute;inset:-7px;border-radius:50%;background:conic-gradient(#FFD700 calc(var(--p,0)*1%),rgba(139,0,0,.15) 0);-webkit-mask:radial-gradient(farthest-side,transparent calc(100% - 3px),#000 calc(100% - 2px));mask:radial-gradient(farthest-side,transparent calc(100% - 3px),#000 calc(100% - 2px))}
#fxTop:hover svg{transform:translateY(-3px)}
#fxTop svg{transition:transform .3s}

/* Riak pada tombol */
.fx-ripple-host{position:relative;overflow:hidden}
.fx-rip{position:absolute;border-radius:50%;pointer-events:none;background:rgba(255,255,255,.55);transform:scale(0);animation:fxRip .7s ease-out forwards}
@keyframes fxRip{to{transform:scale(1);opacity:0}}

/* =========================================================
   6. ALERTIFYJS: notifikasi bergaya USN dengan timer berjalan
   ========================================================= */
.alertify-notifier .ajs-message{border-radius:14px;font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;font-size:.88rem;text-align:left;color:#fff;background:linear-gradient(135deg,rgba(15,23,42,.97),rgba(30,41,59,.97));border:1px solid rgba(255,215,0,.2);border-left:4px solid var(--fxc,#FFD700);box-shadow:0 16px 36px rgba(0,0,0,.35);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);overflow:hidden;position:relative}
.alertify-notifier .ajs-message.ajs-success{--fxc:#FFD700;color:#fff;background:linear-gradient(135deg,rgba(15,23,42,.97),rgba(30,41,59,.97))}
.alertify-notifier .ajs-message.ajs-error{--fxc:#ff6b6b;color:#fff;background:linear-gradient(135deg,rgba(45,10,14,.97),rgba(30,41,59,.97))}
.alertify-notifier .ajs-message.ajs-warning{--fxc:#ffb020;color:#fff;background:linear-gradient(135deg,rgba(45,30,8,.97),rgba(30,41,59,.97))}
.alertify-notifier .ajs-message::after{content:'';position:absolute;left:0;bottom:0;width:100%;height:3px;background:var(--fxc,#FFD700);transform-origin:0 50%;transform:scaleX(0)}
.alertify-notifier .ajs-message.ajs-visible::after{animation:fxTimer 5s linear forwards}
@keyframes fxTimer{from{transform:scaleX(1)}to{transform:scaleX(0)}}
.fx-nm{display:flex;align-items:flex-start;gap:11px}
.fx-ni{flex:0 0 30px;width:30px;height:30px;border-radius:50%;display:grid;place-items:center;background:rgba(255,255,255,.08);color:var(--fxc,#FFD700)}
.fx-nt{line-height:1.45;padding-top:4px}

/* =========================================================
   5. SWEETALERT2: gaya & animasi buka-tutup khas
   ========================================================= */
.fx-swal{border-radius:22px!important;font-family:'Plus Jakarta Sans',sans-serif!important;border:1px solid rgba(139,0,0,.12);box-shadow:0 30px 70px rgba(74,0,0,.38)!important;overflow:hidden}
.fx-swal .swal2-title{font-family:'Playfair Display',serif;font-weight:800;color:#0f172a}
.fx-swal .swal2-html-container{color:#475569}
.fx-swal .swal2-actions .swal2-styled{border-radius:50px!important;font-weight:700!important;padding:.65em 1.6em!important}
.fx-swal .swal2-timer-progress-bar{background:#FFD700}
.fx-swal-in{animation:fxSwalIn .55s cubic-bezier(.2,.9,.3,1.15) both}
.fx-swal-out{animation:fxSwalOut .28s ease-in both}
@keyframes fxSwalIn{0%{opacity:0;transform:perspective(900px) rotateX(-26deg) translateY(34px) scale(.9)}100%{opacity:1;transform:none}}
@keyframes fxSwalOut{to{opacity:0;transform:perspective(900px) rotateX(18deg) translateY(-20px) scale(.94)}}
.fx-blist{list-style:none;margin:0;padding:0;max-height:320px;overflow:auto;text-align:left}
.fx-bi{display:flex;gap:12px;padding:11px 8px;border-bottom:1px solid rgba(15,23,42,.07)}
.fx-bi:last-child{border-bottom:0}
.fx-bi.success{--fxc:#c99a00}.fx-bi.error{--fxc:#d83c3c}.fx-bi.warning{--fxc:#d98a00}.fx-bi.message{--fxc:#8B0000}
.fx-bi .fx-ni{background:rgba(139,0,0,.07)}
.fx-bi b{display:block;font-weight:650;color:#0f172a;font-size:.92rem}
.fx-bi small{color:#94a3b8;font-weight:600}
.fx-keys{display:grid;gap:10px;text-align:left}
.fx-keys div{display:flex;align-items:center;gap:14px}
.fx-keys kbd{min-width:38px;text-align:center;padding:6px 10px;border-radius:9px;background:#0f172a;color:#FFD700;font-weight:800;box-shadow:0 3px 0 #000}

/* =========================================================
   7. 3D: kilau (glare) bawaan VanillaTilt & pembelah judul
   ========================================================= */
.tilt-card{will-change:transform}
.sw{display:inline-block;overflow:hidden;vertical-align:bottom;padding-bottom:.14em}
.sw>span{display:inline-block;transform:translateY(112%);transition:transform .9s cubic-bezier(.2,.8,.2,1) calc(var(--i,0)*90ms)}
.split-on .sw>span{transform:none}

@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;transition-delay:0ms!important}
  #fxGlow{display:none}
}
@media (hover:none){#fxGlow{display:none}}
@media print{#fxLoad,#fxScroll,#fxWipe,#fxGlow,#fxTop{display:none!important}}
</style>x