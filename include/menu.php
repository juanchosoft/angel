<?php
/* La intro se comparte automáticamente con todas las páginas que incluyan este menú. */
if (empty($GLOBALS['fyahIntroRendered']) && is_file(__DIR__ . '/fyah_intro.php')) {
    include __DIR__ . '/fyah_intro.php';
}
/* =========================================================
   ANGEL EL FYAH · MENÚ COMPARTIDO (SIN SHOWS / GIRA)
   Usar en todas las páginas: include __DIR__ . '/include/menu.php';
   No requiere librerías externas.
========================================================= */
$fyahActivePage = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
$fyahNavigation = [
    ['index.php', 'INICIO'],
    ['lanzamiento.php', 'LANZAMIENTOS'],
    ['bio.php', 'BIOGRAFÍA'],
    ['fotos.php', 'GALERÍA'],
    ['produccion.php', 'PRODUCCIONES'],
    ['contacto.php', 'CONTACTO'],
];
?>
<style id="fyah-nav-styles">
.fyah-shared-nav,
.fyah-shared-nav *{box-sizing:border-box}
.fyah-shared-nav{
  --fn-acid:#d8ff3e;
  position:fixed;
  top:0;left:0;right:0;
  width:100%;
  z-index:8000;
  background:rgba(5,5,8,.68);
  border-bottom:1px solid rgba(255,255,255,.09);
  -webkit-backdrop-filter:blur(20px);
  backdrop-filter:blur(20px);
  transition:background .28s ease,border-color .28s ease;
}
.fyah-shared-nav.is-scrolled{
  background:rgba(5,5,8,.95);
  border-color:rgba(255,255,255,.13);
}
.fyah-shared-nav .fyah-nav-inner{
  position:relative;
  z-index:2;
  width:min(100%,1180px);
  margin:0 auto;
  padding:0 22px;
  min-height:86px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:24px;
  transition:min-height .28s ease;
}
.fyah-shared-nav.is-scrolled .fyah-nav-inner{min-height:76px}
.fyah-nav-brand{
  display:inline-flex;
  flex:0 0 auto;
  align-items:center;
  justify-content:flex-start;
  gap:12px;
  min-height:70px;
  color:#fff !important;
  text-decoration:none!important;
}
.fyah-nav-brand img{
  display:block;
  width:70px;
  height:68px;
  object-fit:contain;
  filter:drop-shadow(0 2px 10px rgba(255,210,131,.12));
  transition:transform .35s ease,filter .35s ease;
}
.fyah-nav-brand:hover img{
  transform:rotate(-4deg) scale(1.06);
  filter:drop-shadow(0 0 16px rgba(255,90,31,.30));
}
.fyah-nav-brand-name{
  display:none;
  font-family:'Bebas Neue',Impact,sans-serif;
  font-size:24px;
  letter-spacing:1px;
}
.fyah-nav-panel{
  display:flex;
  align-items:center;
  justify-content:flex-end;
  gap:clamp(13px,1.7vw,26px);
}
.fyah-nav-link{
  position:relative;
  display:inline-flex;
  align-items:center;
  min-height:45px;
  color:rgba(255,255,255,.82) !important;
  font-family:'Manrope',Arial,sans-serif;
  font-size:10px;
  font-weight:800;
  letter-spacing:1.15px;
  line-height:1.3;
  text-transform:uppercase;
  text-decoration:none !important;
  white-space:nowrap;
  transition:color .25s ease;
}
.fyah-nav-link::after{
  content:"";
  position:absolute;
  left:0;right:0;bottom:5px;
  height:2px;
  transform:scaleX(0);
  transform-origin:left center;
  background:linear-gradient(90deg,#d8ff3e,#ff5a1f);
  transition:transform .3s ease;
}
.fyah-nav-link:hover,.fyah-nav-link[aria-current="page"]{color:#fff!important}
.fyah-nav-link:hover::after,.fyah-nav-link[aria-current="page"]::after{transform:scaleX(1)}
.fyah-nav-toggle{
  display:none;
  flex:0 0 auto;
  width:48px;height:48px;
  padding:0;
  border-radius:14px;
  border:1px solid rgba(255,255,255,.19);
  background:rgba(255,255,255,.045);
  align-items:center;
  justify-content:center;
  flex-direction:column;
  gap:5px;
  cursor:pointer;
}
.fyah-nav-toggle span{
  display:block;
  width:22px;height:2px;
  border-radius:4px;
  background:#fff;
  transform-origin:center center;
  transition:transform .28s ease,opacity .28s ease;
}
.fyah-shared-nav.is-open .fyah-nav-toggle span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.fyah-shared-nav.is-open .fyah-nav-toggle span:nth-child(2){opacity:0}
.fyah-shared-nav.is-open .fyah-nav-toggle span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
.fyah-nav-backdrop{display:none}
@media(max-width:991.98px){
  .fyah-shared-nav .fyah-nav-inner{min-height:78px;padding:0 18px}
  .fyah-shared-nav.is-scrolled .fyah-nav-inner{min-height:70px}
  .fyah-nav-brand img{width:62px;height:62px}
  .fyah-nav-toggle{display:flex}
  .fyah-nav-panel{
    position:absolute;
    z-index:4;
    top:calc(100% + 8px);
    left:14px;right:14px;
    max-height:calc(100dvh - 112px);
    overflow-y:auto;
    overscroll-behavior:contain;
    display:flex;
    flex-direction:column;
    align-items:stretch;
    gap:3px;
    padding:12px;
    border:1px solid rgba(255,255,255,.12);
    border-radius:23px;
    background:#08090e;
    box-shadow:0 28px 70px rgba(0,0,0,.60);
    opacity:0;
    visibility:hidden;
    pointer-events:none;
    transform:translateY(-14px) scale(.98);
    transition:opacity .3s ease,transform .3s cubic-bezier(.2,.8,.2,1),visibility .3s;
  }
  .fyah-shared-nav.is-open .fyah-nav-panel{
    opacity:1;
    visibility:visible;
    pointer-events:auto;
    transform:translateY(0) scale(1);
  }
  .fyah-nav-link{
    font-size:13px;
    min-height:51px;
    padding:0 16px;
    border-radius:12px;
    letter-spacing:1.5px;
    white-space:normal;
    border-bottom:1px solid rgba(255,255,255,.05);
  }
  .fyah-nav-link[aria-current="page"]{
    background:rgba(216,255,62,.075);
    color:var(--fn-acid)!important;
  }
  .fyah-nav-link::after{left:14px;right:auto;width:35px;bottom:7px}
  .fyah-nav-backdrop{
    display:block;
    position:fixed;
    z-index:1;
    inset:0;
    background:rgba(0,0,0,.48);
    -webkit-backdrop-filter:blur(5px);
    backdrop-filter:blur(5px);
    opacity:0;
    visibility:hidden;
    pointer-events:none;
    transition:opacity .3s ease,visibility .3s;
  }
  .fyah-shared-nav.is-open .fyah-nav-backdrop{
    opacity:1;
    visibility:visible;
    pointer-events:auto;
  }
}
@media(max-width:480px){
  .fyah-shared-nav .fyah-nav-inner{padding:0 16px}
  .fyah-nav-brand img{width:58px;height:58px}
  .fyah-nav-toggle{width:46px;height:46px}
}
@media(prefers-reduced-motion:reduce){
  .fyah-shared-nav,.fyah-shared-nav *{transition:none!important}
}
</style>

<nav class="fyah-shared-nav" id="fyahSharedNav" aria-label="Menú principal de Angel El Fyah">
  <div class="fyah-nav-backdrop" id="fyahNavBackdrop" aria-hidden="true"></div>
  <div class="fyah-nav-inner">
    <a class="fyah-nav-brand" href="index.php" aria-label="Ir al inicio de Angel El Fyah">
      <img src="images/fyah-logo-intro.png" alt="Angel El Fyah" width="70" height="68" onerror="this.onerror=null;this.src='images/8(1).png'">
      <span class="fyah-nav-brand-name">ANGEL EL FYAH</span>
    </a>
    <button id="fyahNavToggle" class="fyah-nav-toggle" type="button" aria-label="Abrir menú" aria-controls="fyahNavPanel" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
    <div class="fyah-nav-panel" id="fyahNavPanel">
      <?php foreach ($fyahNavigation as [$navHref,$navLabel]): ?>
        <a class="fyah-nav-link" href="<?= htmlspecialchars($navHref,ENT_QUOTES,'UTF-8') ?>" <?= ($fyahActivePage === $navHref) ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($navLabel,ENT_QUOTES,'UTF-8') ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</nav>

<script>
(function(){
  'use strict';
  var nav=document.getElementById('fyahSharedNav');
  var toggle=document.getElementById('fyahNavToggle');
  var panel=document.getElementById('fyahNavPanel');
  var backdrop=document.getElementById('fyahNavBackdrop');
  if(!nav||!toggle||!panel){return;}
  function closeMenu(){
    nav.classList.remove('is-open');
    toggle.setAttribute('aria-expanded','false');
    toggle.setAttribute('aria-label','Abrir menú');
    document.body.classList.remove('fyah-menu-open');
  }
  function onScroll(){nav.classList.toggle('is-scrolled',window.scrollY>18);}
  toggle.addEventListener('click',function(){
    var opened=nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded',opened?'true':'false');
    toggle.setAttribute('aria-label',opened?'Cerrar menú':'Abrir menú');
    document.body.classList.toggle('fyah-menu-open',opened);
  });
  if(backdrop){backdrop.addEventListener('click',closeMenu);}
  panel.querySelectorAll('a').forEach(function(a){a.addEventListener('click',closeMenu);});
  document.addEventListener('keydown',function(e){
    if(e.key==='Escape'&&nav.classList.contains('is-open')){closeMenu();toggle.focus();}
  });
  window.addEventListener('resize',function(){if(window.innerWidth>991){closeMenu();}},{passive:true});
  window.addEventListener('scroll',onScroll,{passive:true});
  onScroll();
}());
</script>
