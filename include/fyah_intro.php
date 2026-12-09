<?php
if (!empty($GLOBALS['fyahIntroRendered'])) { return; }
$GLOBALS['fyahIntroRendered'] = true;
/* =========================================================
   FYAH MUSIC INTRO · LOGO + ONDAS + ECUALIZADOR
   Incluir justo después de <body>, una sola vez por vista.
   Sin audio automático. Respeta prefers-reduced-motion.
========================================================= */
?>
<style id="fyah-intro-style">
.fyah-intro,.fyah-intro *{box-sizing:border-box}
.fyah-intro{
  position:fixed;
  inset:0;
  z-index:200000;
  display:grid;
  place-items:center;
  overflow:hidden;
  background:
    radial-gradient(ellipse 450px 450px at 50% 47%,rgba(255,90,31,.11),transparent 65%),
    radial-gradient(ellipse 640px 640px at 50% 55%,rgba(216,255,62,.025),transparent 72%),
    #070b17;
  opacity:1;
  visibility:visible;
  isolation:isolate;
  transition:opacity .44s ease,visibility .44s ease,transform .44s ease;
  /* CSS por sí solo retira la pantalla tras 1,5 s + salida de 0,45 s. */
  animation:fyahIntroAutoClose .45s ease 1.5s forwards;
}
.fyah-intro.is-leaving{
  opacity:0;
  visibility:hidden;
  pointer-events:none;
  transform:translateY(-15px);
}
@keyframes fyahIntroAutoClose{
  0%{opacity:1;visibility:visible;pointer-events:auto;transform:translateY(0)}
  99%{opacity:0;visibility:visible;pointer-events:none;transform:translateY(-12px)}
  100%{opacity:0;visibility:hidden;pointer-events:none;transform:translateY(-12px)}
}
/* No permitir que el loader anterior de la plantilla tape el sitio. */
#unslate_co--overlayer,.site-loader-wrap{display:none!important;visibility:hidden!important;pointer-events:none!important}
.fyah-intro::before{
  content:"";
  position:absolute;
  inset:-100%;
  opacity:.18;
  pointer-events:none;
  background:repeating-radial-gradient(circle at center,transparent 0 42px,rgba(255,255,255,.05) 43px,transparent 44px 86px);
  animation:fyahIntroAmbient 12s linear infinite;
}
@keyframes fyahIntroAmbient{to{transform:rotate(30deg)}}
.fyah-intro-center{
  position:relative;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  width:min(94vw,530px);
  padding:30px 15px;
  text-align:center;
}
.fyah-intro-logo-wrap{
  position:relative;
  display:grid;
  place-items:center;
  width:clamp(220px,34vw,310px);
  height:clamp(220px,34vw,310px);
}
.fyah-intro-logo{
  position:relative;
  z-index:4;
  display:block;
  width:clamp(154px,27vw,218px);
  max-height:225px;
  object-fit:contain;
  filter:drop-shadow(0 0 20px rgba(255,205,116,.12));
  opacity:0;
  transform:translateY(-110px) rotate(-14deg) scale(.65);
  animation:fyahIntroLogoDrop .90s cubic-bezier(.16,.92,.23,1.13) .08s both,fyahIntroLogoGlow 1.8s ease-in-out 1.05s infinite;
}
@keyframes fyahIntroLogoDrop{
  0%{opacity:0;transform:translateY(-110px) rotate(-14deg) scale(.65);filter:blur(12px)}
  63%{opacity:1;transform:translateY(14px) rotate(2deg) scale(1.05);filter:blur(0)}
  85%{transform:translateY(-5px) rotate(-1deg) scale(.99)}
  100%{opacity:1;transform:translateY(0) rotate(0) scale(1);filter:blur(0)}
}
@keyframes fyahIntroLogoGlow{
  50%{filter:drop-shadow(0 0 24px rgba(255,90,31,.45)) drop-shadow(0 0 35px rgba(216,255,62,.12))}
}
.fyah-intro-ring{
  position:absolute;
  z-index:1;
  display:block;
  width:72%;
  aspect-ratio:1;
  border-radius:50%;
  border:1.5px solid rgba(216,255,62,.25);
  box-shadow:0 0 21px rgba(216,255,62,.065),inset 0 0 21px rgba(216,255,62,.03);
  opacity:0;
  animation:fyahIntroRing 1.6s cubic-bezier(.18,.65,.25,1) infinite;
}
.fyah-intro-ring:nth-child(2){animation-delay:.45s;border-color:rgba(255,90,31,.35)}
.fyah-intro-ring:nth-child(3){animation-delay:.9s;border-color:rgba(216,255,62,.20)}
@keyframes fyahIntroRing{
  0%{transform:scale(.55);opacity:0}
  17%{opacity:.66}
  100%{transform:scale(1.7);opacity:0}
}
.fyah-intro-freq{
  position:relative;
  z-index:5;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:5px;
  height:40px;
  margin-top:5px;
  opacity:0;
  transform:translateY(12px);
  animation:fyahIntroDetails .55s ease .7s forwards;
}
.fyah-intro-freq i{
  display:block;
  width:4px;
  height:8px;
  border-radius:4px;
  background:linear-gradient(180deg,#d8ff3e,#ff5a1f);
  transform:scaleY(.6);
  transform-origin:center;
  animation:fyahIntroEq .36s ease-in-out infinite alternate;
  animation-delay:calc(var(--b) * -73ms);
}
@keyframes fyahIntroEq{
  0%{height:7px;opacity:.6}
  100%{height:clamp(18px,calc(var(--h) * 1px),34px);opacity:1}
}
.fyah-intro-label{
  z-index:5;
  margin:10px 0 0;
  color:#fff3d1;
  font-family:'Bebas Neue',Impact,sans-serif;
  font-size:clamp(26px,6vw,36px);
  font-weight:400;
  line-height:1;
  letter-spacing:3px;
  opacity:0;
  animation:fyahIntroDetails .6s ease .86s forwards;
}
.fyah-intro-subtitle{
  margin-top:9px;
  color:rgba(255,255,255,.56);
  font-family:'Manrope',Arial,sans-serif;
  font-size:9px;
  font-weight:800;
  letter-spacing:2px;
  text-transform:uppercase;
  opacity:0;
  animation:fyahIntroDetails .6s ease .98s forwards;
}
@keyframes fyahIntroDetails{to{opacity:1;transform:translateY(0)}}
@media(max-width:600px){
  .fyah-intro-logo-wrap{width:230px;height:230px}
  .fyah-intro-logo{width:175px;max-height:180px}
  .fyah-intro-freq{margin-top:0}
}
@media(prefers-reduced-motion:reduce){
  .fyah-intro{display:none!important;pointer-events:none!important}
  .fyah-intro,.fyah-intro *{animation:none!important;transition:none!important}
}
</style>

<div class="fyah-intro" id="fyahMusicalIntro" role="status" aria-label="Cargando el universo musical de Angel El Fyah" aria-live="off">
  <div class="fyah-intro-center">
    <div class="fyah-intro-logo-wrap">
      <span class="fyah-intro-ring" aria-hidden="true"></span>
      <span class="fyah-intro-ring" aria-hidden="true"></span>
      <span class="fyah-intro-ring" aria-hidden="true"></span>
      <img class="fyah-intro-logo" src="images/fyah-logo-intro.png" alt="Angel El Fyah" width="218" height="215" onerror="this.onerror=null;this.src='images/8(1).png'">
    </div>
    <div class="fyah-intro-freq" aria-hidden="true">
      <?php for ($bar=0; $bar<19; $bar++): ?>
      <i style="--b:<?= $bar ?>;--h:<?= 12 + (int)(21 * abs(sin($bar * .48))) ?>"></i>
      <?php endfor; ?>
    </div>
    <p class="fyah-intro-label">ANGEL EL FYAH</p>
    <span class="fyah-intro-subtitle">REGGAE · DANCEHALL · AFROBEAT</span>
  </div>
</div>

<script>
/* FYAH SAFE INTRO v2: nunca bloquea el contenido */
(function(){
  'use strict';
  var overlay = document.getElementById('fyahMusicalIntro');
  if (!overlay) return;
  var done = false;
  function closeIntro(){
    if (done) return;
    done = true;
    overlay.classList.add('is-leaving');
    // Compatibilidad con CSS anterior que pausaba el hero.
    if (document.body) document.body.classList.remove('fyah-booting');
    document.documentElement.classList.remove('fyah-booting');
    window.setTimeout(function(){
      if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
    }, 470);
  }
  // El contenido de fondo nunca se oculta ni se pausa por esta intro.
  window.setTimeout(closeIntro,1500);
  window.addEventListener('pageshow',function(event){
    if (event.persisted) closeIntro();
  });
  // Al volver a la pestaña, no debe quedarse un overlay viejo.
  document.addEventListener('visibilitychange',function(){
    if (!document.hidden && performance.now() > 2000) closeIntro();
  });
}());
</script>
