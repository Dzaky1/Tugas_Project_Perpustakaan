<!-- USN: global print rules V2. Screen UI unchanged. -->
<style id="usn-global-print-v2" media="print">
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
