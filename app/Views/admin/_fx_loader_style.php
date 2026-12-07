<style id="usn-blue-loader-style">
/* Satu desain untuk semua keadaan, termasuk logout. */
#fxWipe,#fxWipe.go,#fxWipe.cover,#fxWipe.cover.reveal,#fxWipe.fx-entry,#fxWipe.fx-arrival {
 position:fixed;inset:0;z-index:2000000;isolation:isolate;box-sizing:border-box;
 display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;padding:24px;
 background:radial-gradient(circle at 50% 35%,#2a0000 0%,#0f172a 62%,#050810 100%);
 color:#fff;font-family:'Plus Jakarta Sans',Arial,sans-serif;text-align:center;
 clip-path:none;opacity:0;visibility:hidden;pointer-events:none;transition:opacity .32s ease,visibility 0s .32s;
}
#fxWipe::before{content:'';position:absolute;inset:0;z-index:-1;pointer-events:none;opacity:.5;background-image:linear-gradient(rgba(255,215,0,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,215,0,.06) 1px,transparent 1px);background-size:46px 46px;mask-image:radial-gradient(circle,#000,transparent 70%)}
#fxWipe.cover,#fxWipe.go{opacity:1;visibility:visible;pointer-events:auto;transition:none}
#fxWipe.cover.reveal,#fxWipe.go.reveal{opacity:0;visibility:hidden;pointer-events:none;transition:opacity .32s ease,visibility 0s .32s}
#fxWipe .usn-ring{position:relative;display:grid;place-items:center;width:150px;height:150px;margin:0 0 16px;flex:none}
#fxWipe .usn-ring svg{position:absolute;inset:0;display:block;width:100%;height:100%;transform:rotate(-90deg);overflow:visible;fill:none!important;stroke-width:4}
#fxWipe .usn-ring circle{fill:none!important;stroke-width:4}
#fxWipe .usn-ring .usn-track{stroke:rgba(255,255,255,.12)}
#fxWipe .usn-ring .usn-progress{stroke:#FFD700;stroke-linecap:round;filter:drop-shadow(0 0 7px rgba(255,215,0,.8));transition:stroke-dashoffset .16s linear}
#fxWipe .usn-ring img{display:block;width:104px;height:104px;object-fit:cover;border-radius:50%;border:3px solid #FFD700;background:#fff;box-shadow:0 0 40px rgba(255,215,0,.35);box-sizing:border-box}
#fxWipe .usn-ring img[hidden]{display:none}
#fxWipe .usn-brand{font:700 clamp(1.8rem,4vw,2.2rem)/1.25 'Playfair Display',Georgia,serif;letter-spacing:.04em;color:#fff;text-shadow:0 0 24px rgba(255,215,0,.35);margin:0 0 2px}
#fxWipe .usn-percent{font-size:1.05rem;font-weight:800;color:#FFD700;letter-spacing:.12em;font-variant-numeric:tabular-nums}
#fxWipe .fx-w-txt{font-size:.85rem;font-weight:600;color:rgba(255,255,255,.7);letter-spacing:normal;min-height:1.3em;max-width:90vw}
/* Hanya satu indikator utama. Progress bar halaman dan Pace tidak menimpa loader. */
html.usn-loader-active{overflow:hidden}
html.usn-loader-active #fxLoad,.pace{display:none!important}
html.usn-blue-loader #custom-preloader,html.usn-blue-loader #usn-page-loader{display:none!important}
@media(prefers-reduced-motion:reduce){#fxWipe,#fxWipe *{transition:none!important;animation:none!important}}
@media print{#fxWipe,#fxLoad,#fxScroll,#fxGlow,#fxTop{display:none!important}html.usn-loader-active{overflow:visible}}
</style>
