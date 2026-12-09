<?php
declare(strict_types=1);

/* =========================================================
   ANGEL EL FYAH
   HOME 2026 · FYAH AFTER DARK
========================================================= */

function homeAsset(string $path, string $fallback = 'images/ANGEL EL FYAH-BANNER.jpg'): string
{
    $absolute = __DIR__ . '/' . $path;
    return is_file($absolute) ? $path : $fallback;
}

$spotifyArtist = 'https://open.spotify.com/artist/1Ns1QJYhsTi3kKHr2v6Apy';
$instagramUrl  = 'https://www.instagram.com/angelelfyah/';
$youtubeUrl    = 'https://www.youtube.com/@AngelElFyah';
$wainaUrl      = 'https://www.youtube.com/watch?v=StzVPKPmcY0';
$tuYyoUrl      = 'https://open.spotify.com/track/6Y4m2IUFoez8rROvaMlBt6?si=0DcmrG_XQr-xss1ecm_s7w';

/* Cuando tengas la portada oficial, solo súbela como images/toda_una_vida.jpg */
$todaUnaVidaCover = homeAsset('images/toda_una_vida.jpg');

$menuPath = __DIR__ . '/include/menu.php';
$introPath = __DIR__ . '/include/fyah_intro.php';
$footerPath = __DIR__ . '/include/footer.php';
$whatsappPath = __DIR__ . '/include/whatsapp.php';

function fyahRenderFallbackMenu(): void
{
    ?>
    <nav class="fyah-fallback-nav" id="fyahFallbackNav">
      <div class="container">
        <div class="fyah-fallback-nav-inner">
          <a href="index.php" class="fyah-fallback-brand" aria-label="Angel El Fyah">
            <img src="images/fyah-logo-intro.png" alt="Angel El Fyah" onerror="this.onerror=null;this.src='images/8(1).png';">
            <span>ANGEL EL FYAH</span>
          </a>
          <button class="fyah-fallback-toggle" type="button" id="fyahMenuToggle" aria-label="Abrir menú" aria-expanded="false">
            <span></span><span></span><span></span>
          </button>
          <div class="fyah-fallback-links" id="fyahMenuPanel">
            <a href="index.php">HOME</a>
            <a href="lanzamiento.php">LANZAMIENTOS</a>
            <a href="bio.php">BIOGRAFÍA</a>
            <a href="fotos.php">GALERÍA</a>
            <a href="produccion.php">PRODUCCIONES</a>

            <a href="contacto.php">CONTACTO</a>
          </div>
        </div>
      </div>
    </nav>
    <?php
}

function fyahRenderFallbackWhatsapp(): void
{
    ?>
    <a class="fyah-fallback-wa" href="https://wa.me/34624422813?text=Hola%20Angel,%20vi%20tu%20web%20y%20quiero%20m%C3%A1s%20informaci%C3%B3n" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.77 11.77 0 0 0 12.08 0C5.53 0 .2 5.33.2 11.88c0 2.1.55 4.15 1.6 5.95L.1 24l6.33-1.66a11.88 11.88 0 0 0 5.65 1.44h.01c6.54 0 11.87-5.33 11.87-11.88 0-3.17-1.22-6.15-3.44-8.42ZM12.09 21.77h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.22-3.76.99 1-3.66-.24-.38a9.87 9.87 0 0 1-1.52-5.24c0-5.46 4.45-9.9 9.92-9.9a9.84 9.84 0 0 1 7.02 2.91 9.86 9.86 0 0 1 2.9 7.01c0 5.47-4.45 9.87-9.92 9.87Zm5.44-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35Z"/></svg>
    </a>
    <?php
}

function fyahRenderFallbackFooter(): void
{
    ?>
    <footer class="fyah-fallback-footer">
      <div class="container">
        <div class="fyah-fallback-footer-top">
          <div>
            <p class="fyah-fallback-footer-kicker">Booking · Music · Collaboration</p>
            <h3>ANGEL EL FYAH</h3>
            <p>Reggae, Dancehall y Afrobeat desde Barcelona para el mundo.</p>
          </div>
          <div class="fyah-fallback-footer-links">
            <a href="https://www.instagram.com/angelelfyah/" target="_blank" rel="noopener noreferrer">Instagram</a>
            <a href="https://open.spotify.com/artist/1Ns1QJYhsTi3kKHr2v6Apy" target="_blank" rel="noopener noreferrer">Spotify</a>
            <a href="https://www.youtube.com/@AngelElFyah" target="_blank" rel="noopener noreferrer">YouTube</a>
            <a href="mailto:angelelfyah@gmail.com">angelelfyah@gmail.com</a>
          </div>
        </div>
        <div class="fyah-fallback-footer-bottom">
          <span>Angel El Fyah © <script>document.write(new Date().getFullYear())</script></span>
          <span>Creado con amor ♥ por <a href="https://spidersoftware.co/" target="_blank" rel="noopener noreferrer">SpiderSoftware S.A.S. · Medellín, Colombia</a></span>
        </div>
      </div>
    </footer>
    <?php
}

include './include/head.php';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Manrope:wght@400;500;700;800&family=Oswald:wght@400;500;600;700&display=swap');/* =========================================================
   ANGEL EL FYAH · INDEX
   Cinematic / Interactive / Mobile First
========================================================= */

:root{
  --fyah-bg:#060606;
  --fyah-bg-2:#0b0b0b;
  --fyah-card:#101010;
  --fyah-white:#fff;
  --fyah-text:#f5f1ea;
  --fyah-muted:#8d8982;
  --fyah-line:rgba(255,255,255,.10);
  --fyah-acid:#d8ff3e;
  --fyah-fire:#ff5a1f;
  --fyah-ease:cubic-bezier(.2,.7,.2,1);
}

html{
  background:var(--fyah-bg);
  scroll-behavior:smooth;
}

body{
  margin:0;
  overflow-x:hidden;
  background:var(--fyah-bg) !important;
  color:var(--fyah-text);
  font-family:'Manrope',Arial,sans-serif;
  -webkit-font-smoothing:antialiased;
}

body::before{
  content:"";
  position:fixed;
  inset:0;
  z-index:999999;
  pointer-events:none;
  opacity:.018;
  background-image:radial-gradient(circle,#fff 0 1px,transparent 1px);
  background-size:22px 22px;
}

::selection{
  color:#050505;
  background:var(--fyah-acid);
}

a{ color:inherit; }
a:hover{ text-decoration:none; }
img{ max-width:100%; }

.lines-wrap,
.unslate_co--site-mobile-menu{
  display:none !important;
}

.unslate_co--site-wrap,
.unslate_co--site-inner{
  background:var(--fyah-bg) !important;
}

/* =========================================================
   FALLBACK NAV / FOOTER / WA
========================================================= */

.fyah-fallback-nav{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  z-index:1200;
  background:rgba(6,6,6,.68);
  border-bottom:1px solid rgba(255,255,255,.08);
  backdrop-filter:blur(16px);
}

.fyah-fallback-nav-inner{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:18px;
  min-height:84px;
}

.fyah-fallback-brand{
  display:inline-flex;
  align-items:center;
  gap:12px;
  font-family:'Oswald',sans-serif;
  font-size:24px;
  letter-spacing:1px;
  text-transform:uppercase;
  color:#fff !important;
}

.fyah-fallback-brand img{
  height:58px;
  width:auto;
  object-fit:contain;
}

.fyah-fallback-brand span{
  display:none;
}

.fyah-fallback-links{
  display:flex;
  align-items:center;
  gap:22px;
}

.fyah-fallback-links a{
  color:rgba(255,255,255,.88);
  font-size:12px;
  font-weight:800;
  letter-spacing:1.6px;
  text-transform:uppercase;
  position:relative;
}

.fyah-fallback-links a::after{
  content:"";
  position:absolute;
  left:0;
  bottom:-7px;
  width:0;
  height:2px;
  background:linear-gradient(90deg,var(--fyah-acid),var(--fyah-fire));
  transition:width .35s ease;
}

.fyah-fallback-links a:hover{ color:#fff; }
.fyah-fallback-links a:hover::after{ width:100%; }

.fyah-fallback-toggle{
  display:none;
  width:48px;
  height:48px;
  padding:0;
  border:1px solid rgba(255,255,255,.14);
  border-radius:14px;
  background:rgba(255,255,255,.04);
  align-items:center;
  justify-content:center;
  flex-direction:column;
  gap:5px;
}

.fyah-fallback-toggle span{
  display:block;
  width:20px;
  height:2px;
  border-radius:2px;
  background:#fff;
}

.fyah-fallback-footer{
  position:relative;
  overflow:hidden;
  padding:75px 0 28px;
  background:linear-gradient(180deg,#0b0b0b 0%,#050505 100%);
  border-top:1px solid rgba(255,255,255,.08);
}

.fyah-fallback-footer::before{
  content:"";
  position:absolute;
  inset:auto auto -180px 50%;
  width:420px;
  height:420px;
  border-radius:50%;
  transform:translateX(-50%);
  background:rgba(255,90,31,.12);
  filter:blur(90px);
}

.fyah-fallback-footer-top{
  position:relative;
  z-index:1;
  display:grid;
  grid-template-columns:1fr auto;
  gap:30px;
  align-items:end;
}

.fyah-fallback-footer-kicker{
  margin:0 0 10px;
  color:var(--fyah-acid);
  font-size:11px;
  font-weight:800;
  letter-spacing:2.5px;
  text-transform:uppercase;
}

.fyah-fallback-footer h3{
  margin:0 0 8px;
  color:#fff;
  font-family:'Bebas Neue',sans-serif;
  font-size:70px;
  line-height:.85;
}

.fyah-fallback-footer p{
  margin:0;
  color:rgba(255,255,255,.62);
  max-width:520px;
}

.fyah-fallback-footer-links{
  display:flex;
  align-items:center;
  flex-wrap:wrap;
  gap:12px;
  justify-content:flex-end;
}

.fyah-fallback-footer-links a,
.fyah-fallback-footer-bottom a{
  color:#fff;
}

.fyah-fallback-footer-links a{
  min-height:46px;
  padding:0 18px;
  border-radius:999px;
  display:inline-flex;
  align-items:center;
  border:1px solid rgba(255,255,255,.12);
  background:rgba(255,255,255,.03);
  font-size:11px;
  font-weight:800;
  letter-spacing:1px;
  text-transform:uppercase;
}

.fyah-fallback-footer-links a:hover{
  background:var(--fyah-acid);
  color:#050505;
}

.fyah-fallback-footer-bottom{
  position:relative;
  z-index:1;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:18px;
  margin-top:30px;
  padding-top:20px;
  border-top:1px solid rgba(255,255,255,.08);
  color:rgba(255,255,255,.58);
  font-size:13px;
}

.fyah-fallback-wa{
  position:fixed;
  right:18px;
  bottom:18px;
  z-index:1200;
  width:62px;
  height:62px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  background:#25d366;
  box-shadow:0 0 0 8px rgba(37,211,102,.08),0 14px 40px rgba(37,211,102,.35);
}

.fyah-fallback-wa svg{
  width:30px;
  height:30px;
  fill:#fff;
}
/* =========================================================
   CUSTOM POINTER GLOW
========================================================= */

.fyah-pointer-glow{
  position:fixed;
  z-index:2;
  width:360px;
  height:360px;
  left:0;
  top:0;
  pointer-events:none;
  border-radius:50%;
  background:rgba(216,255,62,.035);
  filter:blur(70px);
  transform:translate(-50%,-50%);
  opacity:0;
  transition:opacity .25s ease;
}

body:hover .fyah-pointer-glow{ opacity:1; }

/* =========================================================
   COMMON
========================================================= */

.fyah-home-section{
  position:relative;
  overflow:hidden;
  padding:110px 0;
}

.fyah-home-kicker{
  display:flex;
  align-items:center;
  gap:12px;
  margin-bottom:18px;
  color:var(--fyah-acid);
  font-size:9px;
  font-weight:900;
  letter-spacing:3px;
  text-transform:uppercase;
}

.fyah-home-kicker::before{
  content:"";
  width:38px;
  height:1px;
  background:var(--fyah-acid);
}

.fyah-home-title{
  margin:0;
  color:#fff;
  font-family:'Bebas Neue',Arial,sans-serif;
  font-size:clamp(70px,9vw,138px);
  font-weight:400;
  line-height:.78;
  letter-spacing:-1px;
  text-transform:uppercase;
}

.fyah-home-title .outline{
  color:transparent;
  -webkit-text-stroke:1px rgba(255,255,255,.46);
}

.fyah-home-copy{
  color:var(--fyah-muted);
  font-size:14px;
  line-height:1.9;
}

.fyah-home-btn{
  min-height:56px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:13px;
  padding:0 25px;
  border-radius:100px;
  border:1px solid transparent;
  font-size:9px;
  font-weight:900;
  letter-spacing:1.4px;
  text-transform:uppercase;
  text-decoration:none !important;
  transition:transform .3s var(--fyah-ease),background .3s ease,color .3s ease,border-color .3s ease,box-shadow .3s ease;
}

.fyah-home-btn-primary{
  color:#050505 !important;
  background:var(--fyah-acid);
}

.fyah-home-btn-primary:hover{
  color:#050505 !important;
  transform:translateY(-3px);
  box-shadow:0 18px 45px rgba(216,255,62,.16);
}

.fyah-home-btn-outline{
  color:#fff !important;
  border-color:rgba(255,255,255,.22);
  background:rgba(255,255,255,.035);
}

.fyah-home-btn-outline:hover{
  color:#050505 !important;
  background:#fff;
  transform:translateY(-3px);
}

/* =========================================================
   HERO
========================================================= */

.fyah-home-hero{
  position:relative;
  min-height:100vh;
  min-height:100svh;
  display:flex;
  align-items:flex-end;
  overflow:hidden;
  background:#050505;
}

.fyah-home-hero-media{
  position:absolute;
  inset:0;
  z-index:0;
  overflow:hidden;
}

.fyah-home-hero-media img{
  width:100%;
  height:100%;
  object-fit:cover;
  object-position:center 28%;
  transform:scale(1.045);
  animation:fyahHeroZoom 14s ease-out forwards;
}

@keyframes fyahHeroZoom{
  to{ transform:scale(1.005); }
}

.fyah-home-hero::before{
  content:"";
  position:absolute;
  inset:0;
  z-index:1;
  background:
    linear-gradient(90deg,rgba(0,0,0,.88) 0%,rgba(0,0,0,.45) 48%,rgba(0,0,0,.12) 78%),
    linear-gradient(0deg,#060606 0%,rgba(6,6,6,.78) 20%,transparent 62%);
}

.fyah-home-hero::after{
  content:"";
  position:absolute;
  z-index:1;
  right:-160px;
  bottom:-190px;
  width:650px;
  height:650px;
  border-radius:50%;
  background:rgba(255,90,31,.17);
  filter:blur(120px);
}

.fyah-home-hero-inner{
  position:relative;
  z-index:3;
  width:100%;
  padding:170px 0 62px;
}

.fyah-home-hero-topline{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:30px;
  margin-bottom:24px;
}

.fyah-home-location{
  color:rgba(255,255,255,.60);
  font-size:8px;
  font-weight:900;
  letter-spacing:2px;
  text-transform:uppercase;
}

.fyah-home-status{
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:9px 13px;
  border:1px solid rgba(216,255,62,.20);
  border-radius:100px;
  color:var(--fyah-acid);
  background:rgba(0,0,0,.42);
  backdrop-filter:blur(12px);
  font-size:8px;
  font-weight:900;
  letter-spacing:1.3px;
  text-transform:uppercase;
}

.fyah-home-status::before{
  content:"";
  width:7px;
  height:7px;
  border-radius:50%;
  background:var(--fyah-acid);
  box-shadow:0 0 15px rgba(216,255,62,.6);
  animation:fyahPulse 1.8s ease-in-out infinite;
}

@keyframes fyahPulse{ 50%{ opacity:.45; transform:scale(1.5); } }

.fyah-home-logo-fall{
  position:absolute;
  z-index:2;
  top:108px;
  right:8%;
  width:min(35vw,360px);
  opacity:.10;
  pointer-events:none;
  filter:drop-shadow(0 0 40px rgba(255,90,31,.35));
  animation:fyahLogoDrop 1.25s cubic-bezier(.18,.95,.24,1) both, fyahLogoFloat 5s ease-in-out 1.4s infinite;
}

@keyframes fyahLogoDrop{
  0%{ transform:translateY(-200px) scale(.65) rotate(-10deg); opacity:0; }
  65%{ transform:translateY(18px) scale(1.03) rotate(0deg); opacity:.12; }
  100%{ transform:translateY(0) scale(1) rotate(0deg); opacity:.10; }
}

@keyframes fyahLogoFloat{
  50%{ transform:translateY(-10px); }
}

.fyah-home-artist{
  position:relative;
  margin:0;
  max-width:1050px;
  color:#fff;
  font-family:'Bebas Neue',Arial,sans-serif;
  font-size:clamp(105px,16.2vw,240px);
  font-weight:400;
  line-height:.70;
  letter-spacing:-4px;
  text-transform:uppercase;
}

/* =========================================================
   HERO TITLE — FALLING LETTERS / FIRE TRAIL
========================================================= */

.fyah-home-artist{
  overflow:visible;
  perspective:900px;
}

.fyah-home-artist-line{
  position:relative;
  display:block;
  width:max-content;
  overflow:visible;
}

.fyah-home-artist-line.line-1{
  display:flex;
  align-items:flex-end;
  gap:.01em;
  min-height:.78em;
}

.fyah-home-letter{
  position:relative;
  display:inline-block;
  opacity:0;
  transform-origin:50% 100%;
  transform:translate3d(0,-72vh,0) rotate(var(--rot,0deg)) scale(.72);
  filter:blur(12px);
  will-change:transform,opacity,filter;
  animation:
    fyahLetterDrop 1.28s cubic-bezier(.16,.94,.27,1.16) forwards,
    fyahLetterGlow 2.6s ease-in-out 1.55s infinite;
  animation-delay:calc(var(--i) * 85ms + 80ms), calc(var(--i) * 85ms + 1450ms);
}

.fyah-home-letter::before{
  content:"";
  position:absolute;
  left:22%;
  right:22%;
  top:-110%;
  height:125%;
  pointer-events:none;
  background:linear-gradient(
    180deg,
    rgba(255,224,169,0),
    rgba(255,157,75,.26) 45%,
    rgba(255,77,15,.52) 78%,
    rgba(255,77,15,0)
  );
  filter:blur(10px);
  opacity:0;
  transform:scaleY(.4);
  transform-origin:bottom;
  animation:fyahTrail .82s ease-out calc(var(--i) * 85ms + 180ms) forwards;
}

.fyah-home-letter:nth-child(1){ --rot:-8deg; }
.fyah-home-letter:nth-child(2){ --rot:5deg; }
.fyah-home-letter:nth-child(3){ --rot:-4deg; }
.fyah-home-letter:nth-child(4){ --rot:6deg; }
.fyah-home-letter:nth-child(5){ --rot:-3deg; }

@keyframes fyahLetterDrop{
  0%{
    opacity:0;
    transform:translate3d(0,-72vh,0) rotate(var(--rot)) scale(.72);
    filter:blur(13px);
  }
  54%{
    opacity:1;
    transform:translate3d(0,24px,0) rotate(calc(var(--rot) * -.18)) scale(1.035);
    filter:blur(0);
  }
  72%{
    transform:translate3d(0,-11px,0) rotate(1deg) scale(.995);
  }
  86%{
    transform:translate3d(0,5px,0) rotate(-.4deg) scale(1.005);
  }
  100%{
    opacity:1;
    transform:translate3d(0,0,0) rotate(0deg) scale(1);
    filter:blur(0);
  }
}

@keyframes fyahTrail{
  0%{ opacity:0; transform:translateY(-10px) scaleY(.25); }
  28%{ opacity:.95; }
  100%{ opacity:0; transform:translateY(48px) scaleY(1.15); }
}

@keyframes fyahLetterGlow{
  0%,100%{
    text-shadow:
      0 0 8px rgba(255,178,97,.32),
      0 0 20px rgba(255,90,31,.28),
      0 0 42px rgba(255,90,31,.14);
  }
  50%{
    text-shadow:
      0 0 11px rgba(255,207,142,.58),
      0 0 31px rgba(255,90,31,.50),
      0 0 64px rgba(255,72,16,.22);
  }
}

.fyah-home-artist-line.line-2,
.fyah-home-artist-line.line-3{
  opacity:0;
  transform:translate3d(0,-46vh,0) rotateX(18deg) scale(.82);
  filter:blur(12px);
  will-change:transform,opacity,filter;
  animation:fyahWordDrop 1.18s cubic-bezier(.17,.94,.25,1.14) forwards;
}

.fyah-home-artist-line.line-2{ animation-delay:.64s; }
.fyah-home-artist-line.line-3{ animation-delay:.86s; }

@keyframes fyahWordDrop{
  0%{
    opacity:0;
    transform:translate3d(0,-46vh,0) rotateX(18deg) scale(.82);
    filter:blur(12px);
  }
  58%{
    opacity:1;
    transform:translate3d(0,20px,0) rotateX(0) scale(1.025);
    filter:blur(0);
  }
  78%{
    transform:translate3d(0,-8px,0) scale(.995);
  }
  100%{
    opacity:1;
    transform:translate3d(0,0,0) scale(1);
    filter:blur(0);
  }
}

.fyah-home-artist .outline{
  color:transparent;
  -webkit-text-stroke:1.5px rgba(255,255,255,.80);
  text-shadow:0 0 30px rgba(255,90,31,.18);
}

.fyah-home-artist .fire{
  position:relative;
  display:inline-block;
  color:#fff6e9;
  text-shadow:0 0 10px rgba(255,133,51,.55),0 0 22px rgba(255,90,31,.45),0 0 48px rgba(255,90,31,.20);
  animation:fyahFireFlicker 2.4s ease-in-out infinite;
}

.fyah-home-artist .fire::after{
  content:"";
  position:absolute;
  left:-1%;
  right:-1%;
  bottom:8%;
  height:28%;
  background:linear-gradient(180deg,rgba(255,190,115,0) 0%,rgba(255,109,31,.18) 45%,rgba(255,109,31,.34) 100%);
  filter:blur(9px);
  opacity:.85;
  pointer-events:none;
}

@keyframes fyahFireFlicker{
  0%,100%{ text-shadow:0 0 9px rgba(255,133,51,.45),0 0 18px rgba(255,90,31,.35),0 0 42px rgba(255,90,31,.18); }
  50%{ text-shadow:0 0 13px rgba(255,171,94,.75),0 0 30px rgba(255,90,31,.55),0 0 56px rgba(255,90,31,.24); }
}

.fyah-home-hero-bottom{
  display:grid;
  grid-template-columns:minmax(0,620px) auto;
  justify-content:space-between;
  align-items:end;
  gap:55px;
  margin-top:37px;
}

/* =========================================================
   HERO COPY — PAPER / SHEET REVEAL
========================================================= */

.fyah-copy-sheet{
  position:relative;
  width:min(100%,640px);
  overflow:hidden;
  padding:18px 20px 18px 22px;
  border-left:2px solid rgba(216,255,62,.72);
  border-radius:0 14px 14px 0;
  background:
    linear-gradient(90deg,rgba(216,255,62,.055),rgba(255,255,255,.018) 58%,transparent);
  clip-path:inset(0 100% 0 0);
  transform-origin:left center;
  animation:fyahSheetOpen 1.15s cubic-bezier(.19,.84,.24,1) 1.02s forwards;
}

.fyah-copy-sheet::before{
  content:"";
  position:absolute;
  z-index:3;
  top:0;
  bottom:0;
  left:-20%;
  width:18%;
  background:linear-gradient(90deg,transparent,rgba(216,255,62,.80),rgba(255,255,255,.92),transparent);
  filter:blur(4px);
  opacity:0;
  animation:fyahSheetSweep 1.12s ease 1.05s forwards;
}

.fyah-copy-sheet::after{
  content:"";
  position:absolute;
  inset:0;
  pointer-events:none;
  background:
    repeating-linear-gradient(
      0deg,
      rgba(255,255,255,.018) 0,
      rgba(255,255,255,.018) 1px,
      transparent 1px,
      transparent 6px
    );
  opacity:.55;
}

@keyframes fyahSheetOpen{
  0%{
    clip-path:inset(0 100% 0 0);
    transform:perspective(600px) rotateY(-18deg) scaleX(.92);
    opacity:.15;
  }
  72%{ opacity:1; }
  100%{
    clip-path:inset(0 0 0 0);
    transform:perspective(600px) rotateY(0) scaleX(1);
    opacity:1;
  }
}

@keyframes fyahSheetSweep{
  0%{ left:-20%; opacity:0; }
  18%{ opacity:1; }
  75%{ opacity:.8; }
  100%{ left:108%; opacity:0; }
}

.fyah-home-hero-copy{
  position:relative;
  z-index:2;
  margin:0;
  color:rgba(255,255,255,.78);
  font-size:15px;
  line-height:1.8;
  letter-spacing:.01em;
  opacity:0;
  transform:translateY(20px);
  filter:blur(6px);
  animation:fyahCopyRise .75s ease 1.50s forwards;
}

.fyah-home-hero-copy strong{
  color:#fff;
  font-weight:800;
  text-shadow:0 0 18px rgba(216,255,62,.08);
}

@keyframes fyahCopyRise{
  to{
    opacity:1;
    transform:translateY(0);
    filter:blur(0);
  }
}

.fyah-home-genre-line{
  opacity:0;
  transform:translateY(18px);
  animation:fyahGenresIn .7s ease 1.86s forwards;
}

@keyframes fyahGenresIn{
  to{ opacity:1; transform:translateY(0); }
}

.fyah-home-hero-actions{
  display:flex;
  flex-wrap:wrap;
  justify-content:flex-end;
  gap:10px;
}

.fyah-home-genre-line{
  display:flex;
  align-items:center;
  flex-wrap:wrap;
  gap:8px 20px;
  margin-top:25px;
  color:rgba(255,255,255,.52);
  font-size:8px;
  font-weight:900;
  letter-spacing:1.8px;
  text-transform:uppercase;
}

.fyah-home-genre-line span{
  display:flex;
  align-items:center;
  gap:8px;
}

.fyah-home-genre-line span::before{
  content:"";
  width:5px;
  height:5px;
  border-radius:50%;
  background:var(--fyah-fire);
}

/* =========================================================
   MOVING TICKER
========================================================= */

.fyah-home-marquee{
  position:relative;
  z-index:8;
  overflow:hidden;
  padding:16px 0;
  background:var(--fyah-acid);
  color:#050505;
  transform:rotate(-.7deg) scale(1.02);
}

.fyah-home-marquee-track{
  width:max-content;
  display:flex;
  animation:fyahMarquee 28s linear infinite;
}

.fyah-home-marquee-content{
  display:flex;
  align-items:center;
  gap:22px;
  padding-right:22px;
  font-family:'Bebas Neue',Arial,sans-serif;
  font-size:24px;
  line-height:1;
  white-space:nowrap;
}

.fyah-home-marquee-dot{
  width:7px;
  height:7px;
  border-radius:50%;
  background:#050505;
}

@keyframes fyahMarquee{ to{ transform:translateX(-50%); } }

/* =========================================================
   ABOUT
========================================================= */

.fyah-about{
  background:
    radial-gradient(circle at 12% 80%,rgba(255,90,31,.06),transparent 25%),
    #080808;
}

.fyah-about-grid{
  display:grid;
  grid-template-columns:.95fr 1.05fr;
  gap:78px;
  align-items:center;
}

.fyah-about-visual{
  position:relative;
  min-height:650px;
}

.fyah-about-photo-main{
  position:absolute;
  inset:0 70px 70px 0;
  overflow:hidden;
  border-radius:28px;
  border:1px solid rgba(255,255,255,.10);
  background:#111;
}

.fyah-about-photo-main img{
  width:100%;
  height:100%;
  object-fit:cover;
  object-position:center 32%;
  transition:transform .8s var(--fyah-ease);
}

.fyah-about-photo-main:hover img{ transform:scale(1.035); }

.fyah-about-photo-float{
  position:absolute;
  right:0;
  bottom:0;
  width:47%;
  height:280px;
  overflow:hidden;
  border-radius:22px;
  border:8px solid #080808;
  background:#111;
  box-shadow:0 20px 70px rgba(0,0,0,.35);
}

.fyah-about-photo-float img{
  width:100%;
  height:100%;
  object-fit:cover;
}

.fyah-about-stamp{
  position:absolute;
  left:24px;
  bottom:22px;
  z-index:3;
  display:inline-flex;
  flex-direction:column;
  padding:14px 17px;
  border-radius:16px;
  color:#050505;
  background:var(--fyah-acid);
}

.fyah-about-stamp strong{
  font-family:'Bebas Neue',Arial,sans-serif;
  font-size:33px;
  line-height:.9;
  font-weight:400;
}

.fyah-about-stamp span{
  margin-top:4px;
  font-size:7px;
  font-weight:900;
  letter-spacing:1.4px;
  text-transform:uppercase;
}

.fyah-about-text p{
  margin:0 0 20px;
  color:#99948e;
  font-size:15px;
  line-height:1.9;
}

.fyah-about-text p strong{
  color:#fff;
  font-weight:700;
}

.fyah-about-quote{
  margin:30px 0;
  padding:21px 0 21px 22px;
  border-left:2px solid var(--fyah-fire);
  color:#fff;
  font-family:'Bebas Neue',Arial,sans-serif;
  font-size:34px;
  line-height:.95;
  text-transform:uppercase;
}

/* =========================================================
   MUSIC
========================================================= */

.fyah-music{
  background:#0a0a0a;
}

.fyah-section-head{
  display:flex;
  justify-content:space-between;
  align-items:flex-end;
  gap:55px;
  margin-bottom:52px;
}

.fyah-section-copy{
  max-width:420px;
  margin:0;
  color:#7f7a74;
  font-size:13px;
  line-height:1.8;
}

.fyah-release-grid{
  display:grid;
  grid-template-columns:repeat(12,1fr);
  gap:18px;
}

.fyah-release-card{
  position:relative;
  grid-column:span 3;
  min-height:500px;
  overflow:hidden;
  border-radius:26px;
  border:1px solid rgba(255,255,255,.08);
  background:#111;
  transition:transform .45s var(--fyah-ease),box-shadow .45s ease;
}

.fyah-release-card:first-child{ grid-column:span 6; }

.fyah-release-card:hover{
  transform:translateY(-7px);
  box-shadow:0 30px 70px rgba(0,0,0,.35);
}

.fyah-release-card img{
  position:absolute;
  inset:0;
  width:100%;
  height:100%;
  object-fit:cover;
  transition:transform .8s var(--fyah-ease);
}

.fyah-release-card:hover img{ transform:scale(1.055); }

.fyah-release-card::before{
  content:"";
  position:absolute;
  inset:0;
  z-index:2;
  background:linear-gradient(0deg,rgba(0,0,0,.96) 0%,rgba(0,0,0,.60) 30%,rgba(0,0,0,.05) 68%);
}

.fyah-release-badge{
  position:absolute;
  z-index:4;
  left:20px;
  top:20px;
  min-height:35px;
  display:inline-flex;
  align-items:center;
  padding:0 14px;
  border-radius:100px;
  color:#fff;
  background:rgba(0,0,0,.70);
  border:1px solid rgba(255,255,255,.14);
  backdrop-filter:blur(10px);
  font-size:8px;
  font-weight:900;
  letter-spacing:1.2px;
  text-transform:uppercase;
}

.fyah-release-badge.hot{
  background:var(--fyah-fire);
  border-color:var(--fyah-fire);
}

.fyah-release-badge.new{
  color:#050505;
  background:var(--fyah-acid);
  border-color:var(--fyah-acid);
}

.fyah-release-info{
  position:absolute;
  z-index:4;
  left:24px;
  right:24px;
  bottom:24px;
  display:flex;
  align-items:flex-end;
  justify-content:space-between;
  gap:20px;
}

.fyah-release-num{
  margin-bottom:7px;
  color:var(--fyah-acid);
  font-size:7px;
  font-weight:900;
  letter-spacing:1.7px;
  text-transform:uppercase;
}

.fyah-release-title{
  margin:0;
  color:#fff;
  font-family:'Bebas Neue',Arial,sans-serif;
  font-size:clamp(46px,4.5vw,72px);
  font-weight:400;
  line-height:.82;
  text-transform:uppercase;
}

.fyah-release-meta{
  margin-top:8px;
  color:rgba(255,255,255,.54);
  font-size:8px;
  font-weight:800;
  letter-spacing:1.2px;
  text-transform:uppercase;
}

.fyah-release-play{
  width:54px;
  height:54px;
  flex:0 0 54px;
  display:flex;
  align-items:center;
  justify-content:center;
  border-radius:50%;
  color:#050505 !important;
  background:#fff;
  text-decoration:none !important;
  transition:transform .3s ease,background .3s ease;
}

.fyah-release-card:hover .fyah-release-play{
  background:var(--fyah-acid);
  transform:scale(1.08);
}

.fyah-music-actions{
  display:flex;
  justify-content:center;
  margin-top:38px;
}

/* =========================================================
   LIVE
========================================================= */

.fyah-live{
  background:
    radial-gradient(circle at 90% 40%,rgba(70,50,255,.08),transparent 30%),
    #070707;
}

.fyah-live-grid{
  display:grid;
  grid-template-columns:1.08fr .92fr;
  gap:20px;
  align-items:start;
}

.fyah-live-photo{
  position:relative;
  min-height:620px;
  overflow:hidden;
  border-radius:28px;
  border:1px solid rgba(255,255,255,.09);
  background:#111;
}

.fyah-live-photo.secondary{
  min-height:520px;
  margin-top:90px;
}

.fyah-live-photo img{
  position:absolute;
  inset:0;
  width:100%;
  height:100%;
  object-fit:cover;
  transition:transform .9s var(--fyah-ease);
}

.fyah-live-photo:hover img{ transform:scale(1.04); }

.fyah-live-photo::before{
  content:"";
  position:absolute;
  inset:0;
  z-index:2;
  background:linear-gradient(0deg,rgba(0,0,0,.94),transparent 58%);
}

.fyah-live-caption{
  position:absolute;
  z-index:3;
  left:26px;
  right:26px;
  bottom:25px;
}

.fyah-live-caption small{
  display:block;
  margin-bottom:7px;
  color:var(--fyah-acid);
  font-size:8px;
  font-weight:900;
  letter-spacing:1.9px;
  text-transform:uppercase;
}

.fyah-live-caption h3{
  margin:0;
  color:#fff;
  font-family:'Bebas Neue',Arial,sans-serif;
  font-size:48px;
  font-weight:400;
  line-height:.9;
  text-transform:uppercase;
}

.fyah-live-caption p{
  max-width:460px;
  margin:9px 0 0;
  color:rgba(255,255,255,.58);
  font-size:10px;
  line-height:1.65;
}

.fyah-live-actions{
  display:flex;
  flex-wrap:wrap;
  gap:10px;
  margin-top:38px;
}

/* =========================================================
   BOOKING BAND
========================================================= */

.fyah-booking-band{
  position:relative;
  overflow:hidden;
  background:var(--fyah-acid);
  color:#050505;
  padding:78px 0;
}

.fyah-booking-band::after{
  content:"BCN";
  position:absolute;
  right:-25px;
  bottom:-85px;
  color:rgba(0,0,0,.065);
  font-family:'Bebas Neue',Arial,sans-serif;
  font-size:300px;
  line-height:1;
  pointer-events:none;
}

.fyah-booking-grid{
  position:relative;
  z-index:2;
  display:grid;
  grid-template-columns:1fr auto;
  align-items:end;
  gap:60px;
}

.fyah-booking-label{
  margin-bottom:12px;
  font-size:8px;
  font-weight:900;
  letter-spacing:2.3px;
  text-transform:uppercase;
}

.fyah-booking-title{
  margin:0;
  color:#050505;
  font-family:'Bebas Neue',Arial,sans-serif;
  font-size:clamp(65px,8vw,120px);
  font-weight:400;
  line-height:.78;
  text-transform:uppercase;
}

.fyah-booking-copy{
  max-width:430px;
  margin:18px 0 0;
  color:rgba(0,0,0,.64);
  font-size:13px;
  line-height:1.8;
}

.fyah-booking-cta{
  min-height:58px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:12px;
  padding:0 24px;
  border-radius:100px;
  color:#fff !important;
  background:#050505;
  font-size:9px;
  font-weight:900;
  letter-spacing:1.3px;
  text-transform:uppercase;
  text-decoration:none !important;
  transition:transform .3s ease;
}

.fyah-booking-cta:hover{
  color:#fff !important;
  transform:translateY(-4px);
}

/* =========================================================
   SPOTIFY
========================================================= */

.fyah-spotify{
  background:#080808;
  padding:85px 0;
}

.fyah-spotify-grid{
  display:grid;
  grid-template-columns:.8fr 1.2fr;
  align-items:center;
  gap:55px;
}

.fyah-spotify-card{
  padding:10px;
  border-radius:24px;
  border:1px solid rgba(255,255,255,.10);
  background:rgba(255,255,255,.035);
}

.fyah-spotify-card iframe{
  display:block;
  width:100%;
  border:0;
  border-radius:17px;
}

/* =========================================================
   SCROLL CINEMATIC SYSTEM
========================================================= */

/* Grandes títulos: se construyen letra por letra */
.fyah-scroll-title{
  perspective:900px;
  overflow:visible;
}

.fyah-scroll-title .fyah-char{
  display:inline-block;
  opacity:0;
  transform:translate3d(0,72px,0) rotateX(-72deg) rotateZ(3deg);
  transform-origin:50% 100%;
  filter:blur(8px);
  transition:
    opacity .62s var(--fyah-ease),
    transform .82s cubic-bezier(.16,.85,.24,1),
    filter .7s ease;
  transition-delay:calc(var(--char-index,0) * 24ms);
  will-change:transform,opacity,filter;
}

.fyah-scroll-title.is-inview .fyah-char{
  opacity:1;
  transform:translate3d(0,0,0) rotateX(0) rotateZ(0);
  filter:blur(0);
}

.fyah-scroll-title .outline .fyah-char{
  text-shadow:0 0 25px rgba(255,90,31,.12);
}

/* Línea de energía que cruza títulos al revelarse */
.fyah-scroll-title-wrap{
  position:relative;
  display:inline-block;
}

.fyah-scroll-title-wrap::after{
  content:"";
  position:absolute;
  left:-2%;
  right:-2%;
  bottom:-9px;
  height:2px;
  transform:scaleX(0);
  transform-origin:left;
  background:linear-gradient(90deg,var(--fyah-fire),var(--fyah-acid),transparent 92%);
  box-shadow:0 0 18px rgba(216,255,62,.25);
  transition:transform 1s cubic-bezier(.16,.85,.24,1) .18s;
}

.fyah-scroll-title.is-inview .fyah-scroll-title-wrap::after{
  transform:scaleX(1);
}

/* Media: apertura tipo shutter / película */
.fyah-scroll-media{
  position:relative;
  overflow:hidden;
  clip-path:inset(18% 10% 18% 10% round 30px);
  opacity:.32;
  transform:translate3d(0,65px,0) scale(.94);
  filter:saturate(.72) brightness(.74);
  transition:
    clip-path 1.15s cubic-bezier(.16,.85,.24,1),
    opacity .8s ease,
    transform 1.15s cubic-bezier(.16,.85,.24,1),
    filter 1s ease;
  will-change:clip-path,transform,opacity;
}

.fyah-scroll-media.is-inview{
  clip-path:inset(0 0 0 0 round 0px);
  opacity:1;
  transform:translate3d(0,0,0) scale(1);
  filter:saturate(1) brightness(1);
}

.fyah-scroll-media::after{
  content:"";
  position:absolute;
  inset:0;
  z-index:8;
  pointer-events:none;
  background:linear-gradient(115deg,transparent 25%,rgba(216,255,62,.22) 45%,rgba(255,90,31,.18) 55%,transparent 72%);
  transform:translateX(-130%);
  transition:transform 1.15s cubic-bezier(.16,.85,.24,1) .08s;
  mix-blend-mode:screen;
}

.fyah-scroll-media.is-inview::after{
  transform:translateX(130%);
}

/* Las imágenes tienen movimiento propio mientras se hace scroll */
.fyah-scroll-media img,
.fyah-scroll-card img,
.fyah-scroll-live img{
  transform:translate3d(0,var(--fyah-img-y,0px),0) scale(var(--fyah-img-scale,1.08));
  will-change:transform;
}

/* Tarjetas de música: entrada escalonada desde abajo */
.fyah-scroll-card{
  opacity:0;
  transform:translate3d(0,95px,0) rotateX(9deg) scale(.96);
  transform-origin:center bottom;
  filter:blur(8px);
  transition:
    opacity .72s ease,
    transform .95s cubic-bezier(.16,.85,.24,1),
    filter .8s ease,
    box-shadow .45s ease;
  transition-delay:var(--scroll-delay,0ms);
  will-change:transform,opacity;
}

.fyah-scroll-card.is-inview{
  opacity:1;
  transform:translate3d(0,0,0) rotateX(0) scale(1);
  filter:blur(0);
}

.fyah-scroll-card.is-inview:hover{
  transform:translate3d(0,-9px,0) scale(1.012);
}

/* Live: entrada cruzada */
.fyah-scroll-live{
  opacity:0;
  filter:blur(9px) saturate(.75);
  transition:
    opacity .85s ease,
    transform 1.05s cubic-bezier(.16,.85,.24,1),
    filter 1s ease;
  will-change:transform,opacity;
}

.fyah-scroll-live.from-left{
  transform:translate3d(-95px,55px,0) rotate(-2.5deg) scale(.96);
}

.fyah-scroll-live.from-right{
  transform:translate3d(95px,55px,0) rotate(2.5deg) scale(.96);
}

.fyah-scroll-live.is-inview{
  opacity:1;
  transform:translate3d(0,0,0) rotate(0) scale(1);
  filter:blur(0) saturate(1);
}

/* Texto como hoja / máscara horizontal */
.fyah-scroll-sheet{
  position:relative;
  overflow:hidden;
  opacity:0;
  clip-path:inset(0 100% 0 0);
  transform:translateX(-28px);
  transition:
    clip-path .95s cubic-bezier(.16,.85,.24,1),
    opacity .45s ease,
    transform .95s cubic-bezier(.16,.85,.24,1);
}

.fyah-scroll-sheet::after{
  content:"";
  position:absolute;
  top:0;
  bottom:0;
  right:0;
  width:2px;
  background:linear-gradient(180deg,transparent,var(--fyah-acid),var(--fyah-fire),transparent);
  box-shadow:0 0 18px rgba(216,255,62,.48);
  opacity:0;
}

.fyah-scroll-sheet.is-inview{
  opacity:1;
  clip-path:inset(0 0 0 0);
  transform:translateX(0);
}

.fyah-scroll-sheet.is-inview::after{
  animation:fyahSheetScan .85s ease .08s both;
}

@keyframes fyahSheetScan{
  0%{ opacity:0; transform:translateX(-520px); }
  18%{ opacity:1; }
  100%{ opacity:0; transform:translateX(0); }
}

/* Kicker y micro textos flotan de costado */
.fyah-scroll-kicker{
  opacity:0;
  transform:translateX(-38px);
  letter-spacing:7px !important;
  transition:opacity .7s ease,transform .8s var(--fyah-ease),letter-spacing .9s ease;
}

.fyah-scroll-kicker.is-inview{
  opacity:1;
  transform:translateX(0);
  letter-spacing:3px !important;
}

/* Booking: palabra enorme con expansión */
.fyah-booking-title.fyah-scroll-title .fyah-char{
  color:#050505;
  text-shadow:none;
}

/* Profundidad suave en secciones */
.fyah-parallax-section{
  --fyah-section-shift:0px;
}

.fyah-parallax-section > .container{
  transform:translate3d(0,var(--fyah-section-shift),0);
  will-change:transform;
}

@media(max-width:767.98px){
  .fyah-scroll-title .fyah-char{
    transform:translate3d(0,48px,0) rotateX(-48deg);
    transition-delay:calc(var(--char-index,0) * 15ms);
  }

  .fyah-scroll-media{
    clip-path:inset(12% 5% 12% 5% round 22px);
    transform:translate3d(0,40px,0) scale(.97);
  }

  .fyah-scroll-live.from-left,
  .fyah-scroll-live.from-right{
    transform:translate3d(0,55px,0) scale(.97);
  }
}

@media(prefers-reduced-motion:reduce){
  .fyah-scroll-title .fyah-char,
  .fyah-scroll-media,
  .fyah-scroll-card,
  .fyah-scroll-live,
  .fyah-scroll-sheet,
  .fyah-scroll-kicker{
    opacity:1 !important;
    transform:none !important;
    filter:none !important;
    clip-path:none !important;
    transition:none !important;
  }

  .fyah-scroll-media img,
  .fyah-scroll-card img,
  .fyah-scroll-live img,
  .fyah-parallax-section > .container{
    transform:none !important;
  }
}

/* =========================================================
   REVEAL
========================================================= */

.fyah-reveal{
  opacity:0;
  transform:translateY(30px);
  transition:opacity .8s var(--fyah-ease),transform .8s var(--fyah-ease);
}

.fyah-reveal.visible{
  opacity:1;
  transform:translateY(0);
}

.fyah-delay-1{ transition-delay:.12s; }
.fyah-delay-2{ transition-delay:.22s; }

/* =========================================================
   LOADER
========================================================= */

#unslate_co--overlayer{ background:#050505 !important; }
.site-loader{
  border-color:rgba(255,255,255,.12) !important;
  border-top-color:var(--fyah-acid) !important;
}

/* =========================================================
   TABLET
========================================================= */

@media(max-width:991.98px){
  .fyah-home-section{ padding:88px 0; }
  .fyah-home-hero-bottom{ grid-template-columns:1fr; gap:28px; }
  .fyah-home-hero-actions{ justify-content:flex-start; }
  .fyah-about-grid{ grid-template-columns:1fr; gap:55px; }
  .fyah-about-visual{ min-height:590px; }
  .fyah-section-head{ display:block; }
  .fyah-section-copy{ margin-top:22px; }
  .fyah-release-card,
  .fyah-release-card:first-child{ grid-column:span 6; }
  .fyah-release-card:last-child{ grid-column:span 12; min-height:430px; }
  .fyah-live-grid{ grid-template-columns:1fr 1fr; }
  .fyah-live-photo,
  .fyah-live-photo.secondary{ min-height:490px; margin-top:0; }
  .fyah-booking-grid{ grid-template-columns:1fr; gap:30px; }
  .fyah-spotify-grid{ grid-template-columns:1fr; }
}

/* =========================================================
   MOBILE
========================================================= */

@media(max-width:767.98px){
  .container{
    padding-left:20px !important;
    padding-right:20px !important;
  }

  .fyah-pointer-glow{ display:none; }
  .fyah-home-section{ padding:70px 0; }

  .fyah-home-hero{ min-height:94svh; }
  .fyah-home-hero-media img{ object-position:center top; }
  .fyah-home-hero::before{
    background:linear-gradient(0deg,#060606 0%,rgba(6,6,6,.92) 28%,rgba(0,0,0,.18) 70%);
  }
  .fyah-home-hero-inner{ padding:125px 0 45px; }
  .fyah-home-hero-topline{ align-items:flex-start; }
  .fyah-home-status{ display:none; }
  .fyah-home-artist{
    font-size:clamp(87px,27vw,128px);
    line-height:.72;
    letter-spacing:-1px;
  }
  .fyah-home-hero-copy{ font-size:13px; }
  .fyah-home-hero-actions{ display:grid; width:100%; }
  .fyah-home-btn{ width:100%; }
  .fyah-home-marquee-content{ font-size:20px; }

  .fyah-home-title{ font-size:clamp(58px,19vw,88px); }

  .fyah-about-visual{ min-height:460px; }
  .fyah-about-photo-main{ inset:0 35px 48px 0; border-radius:21px; }
  .fyah-about-photo-float{ width:49%; height:190px; border-width:6px; border-radius:18px; }
  .fyah-about-stamp{ left:16px; bottom:12px; }
  .fyah-about-text p{ font-size:14px; }
  .fyah-about-quote{ font-size:30px; }

  .fyah-release-grid{ grid-template-columns:1fr; }
  .fyah-release-card,
  .fyah-release-card:first-child,
  .fyah-release-card:last-child{
    grid-column:1 !important;
    min-height:430px;
  }
  .fyah-release-title{ font-size:52px; }

  .fyah-live-grid{ grid-template-columns:1fr; }
  .fyah-live-photo,
  .fyah-live-photo.secondary{ min-height:430px; }

  .fyah-booking-band{ padding:58px 0; }
  .fyah-booking-title{ font-size:clamp(62px,20vw,92px); }
  .fyah-booking-cta{ width:100%; }

  .fyah-spotify{ padding:65px 0; }
}

@media(prefers-reduced-motion:reduce){
  *,*::before,*::after{
    animation:none !important;
    transition:none !important;
    scroll-behavior:auto !important;
  }
  .fyah-reveal{ opacity:1; transform:none; }
}

/* =========================================================
   FYAH 2026 / HOME MOBILE + GLOBAL NAV PROTECTION
========================================================= */

/* Si el menu legacy ya existe, SHOWS / GIRA queda oculto SOLO dentro del menu. */
nav a[href="gira.php"],
nav a[href$="/gira.php"]{
  display:none !important;
}

/* Corregimos el espacio / ancho real de los contenedores y evitamos títulos cortados. */
html,body{overflow-x:clip;}
.fyah-home-marquee{transform:none !important;clip-path:polygon(0 10%,100% 0,100% 90%,0 100%);}
.fyah-home-artist,
.fyah-home-title,
.fyah-booking-title,
.fyah-release-title,
.fyah-live-caption h3{
  font-family:'Bebas Neue',Impact,'Arial Narrow',sans-serif;
  font-stretch:condensed;
}
.fyah-home-hero-inner > .container,
.fyah-home-section > .container,
.fyah-booking-band > .container,
.fyah-spotify > .container{
  position:relative;
  z-index:3;
}
.fyah-home-artist,
.fyah-home-title,
.fyah-booking-title{
  max-width:100%;
  overflow:visible;
}
.fyah-home-title,
.fyah-booking-title,
.fyah-scroll-title-wrap{
  overflow-wrap:normal;
  word-break:normal;
}
.fyah-home-artist-line{
  max-width:100%;
}
/* Corrige la regla antigua .fire que cambiaba flex a inline-block.
   Así ANGEL permanece en una sola línea en todos los tamaños. */
.fyah-home-artist .fyah-home-artist-line.line-1{
  display:flex !important;
  align-items:flex-end;
  flex-wrap:nowrap !important;
  white-space:nowrap;
  width:max-content;
  gap:.01em;
}

/* Las animaciones del hero nunca quedan pausadas por el loader.
   La superposición se retira automáticamente, incluso sin JavaScript. */

/* No obligar a los móviles a recalcular filtros de tarjetas durante scroll. */
@media(max-width:767.98px){
  .fyah-home-hero-inner{
    padding-top:max(104px,calc(env(safe-area-inset-top) + 96px));
    padding-bottom:44px;
  }
  .fyah-home-hero-topline{ margin-bottom:24px; }
  .fyah-home-artist{
    width:100%;
    font-size:clamp(74px,24vw,120px);
    letter-spacing:-1px;
    line-height:.73;
  }
  .fyah-home-artist-line{ width:max-content; }
  .fyah-home-hero-bottom{ gap:22px; margin-top:28px; }
  .fyah-home-hero-actions{gap:10px;}
  .fyah-copy-sheet{ padding:16px 16px 16px 18px; border-radius:0 12px 12px 0; }
  .fyah-home-hero-copy{font-size:13px;line-height:1.7;}
  .fyah-home-genre-line{margin-top:17px;gap:8px 12px;}
  .fyah-home-btn{min-height:52px;}
  .fyah-home-title{font-size:clamp(55px,17vw,88px);line-height:.89;}
  .fyah-booking-title{font-size:clamp(50px,15vw,82px);line-height:.91;}
  .fyah-scroll-title-wrap{display:inline;}
  .fyah-scroll-title .fyah-char{transition-delay:calc(var(--char-index,0) * 12ms);}
  .fyah-scroll-media,
  .fyah-scroll-card,
  .fyah-scroll-live{
    will-change:auto;
  }
  .fyah-parallax-section > .container{transform:none!important;}
  .fyah-home-section{overflow:clip;}
  .fyah-booking-band::after{font-size:210px;right:-35px;bottom:-50px;}
}
@media(max-width:360px){
  .fyah-home-artist{font-size:clamp(70px,22vw,85px);}
  .fyah-home-title{font-size:clamp(51px,16vw,73px);}
  .fyah-booking-title{font-size:clamp(47px,14vw,68px);}
  .fyah-home-hero-inner{padding-top:100px;}
  .fyah-about-photo-float{height:168px;}
}

/* Mantener el documento visible aunque la plantilla antigua active su loader. */
.unslate_co--site-wrap,.unslate_co--site-inner,main{
  visibility:visible !important;
  opacity:1 !important;
}
#unslate_co--overlayer,.site-loader-wrap{
  display:none !important;
  visibility:hidden !important;
  pointer-events:none !important;
}
/* REDUCED MOTION: evita texto invisible si el navegador pide menos animación. */
@media(prefers-reduced-motion:reduce){
  .fyah-home-letter,
  .fyah-home-artist-line.line-2,
  .fyah-home-artist-line.line-3,
  .fyah-home-hero-copy,
  .fyah-home-genre-line,
  .fyah-home-logo-fall,
  .fyah-copy-sheet{
    opacity:1 !important;
    transform:none !important;
    filter:none !important;
    clip-path:none !important;
  }
  .fyah-scroll-title .fyah-char,
  .fyah-scroll-media,
  .fyah-scroll-card,
  .fyah-scroll-live,
  .fyah-scroll-sheet,
  .fyah-scroll-kicker{
    opacity:1 !important;
    transform:none !important;
    filter:none !important;
    clip-path:none !important;
  }
  .fyah-scroll-title .fyah-char{transition:none !important;}
}
</style>

<body data-spy="scroll" data-target=".site-nav-target" data-offset="200">
<?php if (is_file($introPath)) { include $introPath; } ?>

<div class="fyah-pointer-glow" id="fyahPointerGlow" aria-hidden="true"></div>

<div class="unslate_co--site-wrap">
  <div class="unslate_co--site-inner">

    <?php if (is_file($menuPath)) { include $menuPath; } else { fyahRenderFallbackMenu(); } ?>

    <!-- ====================================================
         HERO
    ===================================================== -->
    <main>
      <section class="fyah-home-hero" id="home-section">

        <img class="fyah-home-logo-fall" src="images/8(1).png" alt="" aria-hidden="true">

        <div class="fyah-home-hero-media" aria-hidden="true">
          <img
            src="images/ANGEL EL FYAH-BANNER.jpg"
            alt=""
            fetchpriority="high"
            decoding="async"
          >
        </div>

        <div class="fyah-home-hero-inner">
          <div class="container">

            <div class="fyah-home-hero-topline fyah-reveal">
              <div class="fyah-home-location">Barcelona · Colombia · Worldwide</div>
              <div class="fyah-home-status">Booking abierto</div>
            </div>

            <h1 class="fyah-home-artist" aria-label="Angel El Fyah">
              <span class="fyah-home-artist-line line-1 fire" aria-hidden="true">
                <span class="fyah-home-letter" style="--i:0">A</span>
                <span class="fyah-home-letter" style="--i:1">N</span>
                <span class="fyah-home-letter" style="--i:2">G</span>
                <span class="fyah-home-letter" style="--i:3">E</span>
                <span class="fyah-home-letter" style="--i:4">L</span>
              </span>
              <span class="fyah-home-artist-line line-2">EL</span>
              <span class="fyah-home-artist-line line-3 outline">FYAH</span>
            </h1>

            <div class="fyah-home-hero-bottom">

              <div>
                <div class="fyah-copy-sheet">
                  <p class="fyah-home-hero-copy">
                    Artista colombiano de <strong>Reggae, Dancehall y Afrobeat</strong> basado en Barcelona.
                    Música con raíz caribeña, energía de escenario y un sonido que no solo se escucha:
                    <strong>enciende el FYAH interior.</strong>
                  </p>
                </div>

                <div class="fyah-home-genre-line">
                  <span>Reggae</span>
                  <span>Dancehall</span>
                  <span>Afrobeat</span>
                  <span>Live Energy</span>
                </div>
              </div>

              <div class="fyah-home-hero-actions fyah-reveal fyah-delay-2">
                <a href="lanzamiento.php" class="fyah-home-btn fyah-home-btn-primary">
                  ▶ Escuchar ahora
                </a>

                <a href="gira.php" class="fyah-home-btn fyah-home-btn-outline">
                  Shows / Booking →
                </a>
              </div>

            </div>

          </div>
        </div>

      </section>

      <!-- TICKER -->
      <div class="fyah-home-marquee" aria-label="Estilos musicales de Angel El Fyah">
        <div class="fyah-home-marquee-track">
          <?php for ($i = 0; $i < 2; $i++): ?>
            <div class="fyah-home-marquee-content">
              ANGEL EL FYAH <span class="fyah-home-marquee-dot"></span>
              REGGAE <span class="fyah-home-marquee-dot"></span>
              DANCEHALL <span class="fyah-home-marquee-dot"></span>
              AFROBEAT <span class="fyah-home-marquee-dot"></span>
              BARCELONA <span class="fyah-home-marquee-dot"></span>
              LIVE SHOW <span class="fyah-home-marquee-dot"></span>
              FYAH <span class="fyah-home-marquee-dot"></span>
            </div>
          <?php endfor; ?>
        </div>
      </div>

      <!-- ====================================================
           ABOUT
      ===================================================== -->
      <section class="fyah-home-section fyah-about fyah-parallax-section" id="about-section">
        <div class="container">

          <div class="fyah-about-grid">

            <div class="fyah-about-visual fyah-reveal">

              <div class="fyah-about-photo-main fyah-scroll-media fyah-scroll-observe">
                <img
                  src="images/live-fyah-01.jpg"
                  alt="Angel El Fyah cantando en vivo en Barcelona"
                  loading="lazy"
                  decoding="async"
                  onerror="this.onerror=null;this.src='images/1B2A7963.jpg';"
                >
              </div>

              <div class="fyah-about-photo-float fyah-scroll-media fyah-scroll-observe">
                <img
                  src="images/live-fyah-02.jpg"
                  alt="Angel El Fyah durante un show en vivo con banda"
                  loading="lazy"
                  decoding="async"
                  onerror="this.onerror=null;this.src='images/1B2A7481.jpg';"
                >
              </div>

              <div class="fyah-about-stamp">
                <strong>LIVE</strong>
                <span>Colombia · USA · España</span>
              </div>

            </div>

            <div class="fyah-about-text">

              <div class="fyah-home-kicker fyah-scroll-kicker fyah-scroll-observe">Sobre el artista</div>

              <h2 class="fyah-home-title fyah-scroll-title fyah-scroll-observe">
                <span class="fyah-scroll-title-wrap">THIS IS
                <br>
                <span class="outline">THE FYAH.</span></span>
              </h2>

              <div style="margin-top:30px;">
                <p class="fyah-scroll-sheet fyah-scroll-observe">
                  Soy <strong>Angel Casanova, Angel El Fyah.</strong> Artista colombiano de Reggae,
                  Dancehall y Afrobeat basado en Barcelona.
                </p>

                <p class="fyah-scroll-sheet fyah-scroll-observe">
                  Desde los 12 años escribo canciones influenciado por la cultura Rastafari,
                  la música latina y caribeña. Mi estilo original no solo suena,
                  <strong>enciende el FYAH interior.</strong>
                </p>

                <p class="fyah-scroll-sheet fyah-scroll-observe">
                  Voz principal de <strong>Los Viajeros</strong>, he compartido escenario con artistas
                  internacionales en Colombia, EEUU y España.
                </p>
              </div>

              <div class="fyah-about-quote fyah-scroll-sheet fyah-scroll-observe">
                “ENERGÍA POTENTE EN VIVO.<br>ESO ES LO QUE ME DIFERENCIA.”
              </div>

              <a href="bio.php" class="fyah-home-btn fyah-home-btn-outline fyah-reveal">
                Conocer mi historia →
              </a>

            </div>

          </div>

        </div>
      </section>

      <!-- ====================================================
           MUSIC
      ===================================================== -->
      <section class="fyah-home-section fyah-music fyah-parallax-section" id="music-section">
        <div class="container">

          <div class="fyah-section-head">
            <div>
              <div class="fyah-home-kicker fyah-scroll-kicker fyah-scroll-observe">Current sound</div>
              <h2 class="fyah-home-title fyah-scroll-title fyah-scroll-observe">
                <span class="fyah-scroll-title-wrap">MUSIC
                <span class="outline">NOW.</span></span>
              </h2>
            </div>

            <p class="fyah-section-copy fyah-scroll-sheet fyah-scroll-observe">
              Del tema más escuchado al nuevo lanzamiento. Tres puertas de entrada al sonido de Angel El Fyah.
            </p>
          </div>

          <div class="fyah-release-grid">

            <!-- WAINA -->
            <article class="fyah-release-card fyah-scroll-card fyah-scroll-observe" style="--scroll-delay:0ms">
              <img src="images/waina.jpg" alt="Waina - Angel El Fyah" loading="lazy" decoding="async">
              <div class="fyah-release-badge hot">MÁS ESCUCHADA 🔥</div>
              <div class="fyah-release-info">
                <div>
                  <div class="fyah-release-num">01 · Release</div>
                  <h3 class="fyah-release-title">WAINA</h3>
                  <div class="fyah-release-meta">Angel El Fyah · Video oficial</div>
                </div>
                <a href="<?= htmlspecialchars($wainaUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="fyah-release-play" aria-label="Escuchar Waina">▶</a>
              </div>
            </article>

            <!-- TODA UNA VIDA -->
            <article class="fyah-release-card fyah-scroll-card fyah-scroll-observe" style="--scroll-delay:120ms">
              <img src="<?= htmlspecialchars($todaUnaVidaCover, ENT_QUOTES, 'UTF-8'); ?>" alt="Toda una Vida - Angel El Fyah" loading="lazy" decoding="async">
              <div class="fyah-release-badge new">NUEVO ✨</div>
              <div class="fyah-release-info">
                <div>
                  <div class="fyah-release-num">02 · Release</div>
                  <h3 class="fyah-release-title">TODA UNA VIDA</h3>
                  <div class="fyah-release-meta">Nuevo single · 2026</div>
                </div>
                <a href="lanzamiento.php" class="fyah-release-play" aria-label="Ver Toda una Vida">→</a>
              </div>
            </article>

            <!-- TU Y YO -->
            <article class="fyah-release-card fyah-scroll-card fyah-scroll-observe" style="--scroll-delay:240ms">
              <img src="images/tu_y_yo.jpg" alt="Tú y Yo - Angel El Fyah" loading="lazy" decoding="async">
              <div class="fyah-release-badge">03 · SINGLE</div>
              <div class="fyah-release-info">
                <div>
                  <div class="fyah-release-num">03 · Release</div>
                  <h3 class="fyah-release-title">TÚ Y YO</h3>
                  <div class="fyah-release-meta">Angel El Fyah · Spotify</div>
                </div>
                <a href="<?= htmlspecialchars($tuYyoUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="fyah-release-play" aria-label="Escuchar Tú y Yo">▶</a>
              </div>
            </article>

          </div>

          <div class="fyah-music-actions fyah-reveal">
            <a href="lanzamiento.php" class="fyah-home-btn fyah-home-btn-primary">
              Ver todos los lanzamientos →
            </a>
          </div>

        </div>
      </section>

      <!-- ====================================================
           LIVE ENERGY
      ===================================================== -->
      <section class="fyah-home-section fyah-live fyah-parallax-section" id="live-section">
        <div class="container">

          <div class="fyah-section-head">
            <div>
              <div class="fyah-home-kicker fyah-scroll-kicker fyah-scroll-observe">Live energy</div>
              <h2 class="fyah-home-title fyah-scroll-title fyah-scroll-observe">
                <span class="fyah-scroll-title-wrap">THE STAGE
                <br>
                <span class="outline">IS HOME.</span></span>
              </h2>
            </div>

            <div>
              <p class="fyah-section-copy fyah-scroll-sheet fyah-scroll-observe">
                El show de Angel El Fyah mezcla presencia, conexión con el público y energía afro-caribeña en formatos adaptables a venues, rooftops y eventos privados.
              </p>

              <div class="fyah-live-actions fyah-reveal">
                <a href="fotos.php" class="fyah-home-btn fyah-home-btn-outline">Ver visuales live →</a>
                <a href="gira.php" class="fyah-home-btn fyah-home-btn-primary">Booking →</a>
              </div>
            </div>
          </div>

          <div class="fyah-live-grid">

            <article class="fyah-live-photo fyah-scroll-live from-left fyah-scroll-observe">
              <img
                src="images/live-fyah-01.jpg"
                alt="Angel El Fyah cantando en vivo"
                loading="lazy"
                decoding="async"
                onerror="this.onerror=null;this.src='images/1B2A7817.jpg';"
              >
              <div class="fyah-live-caption">
                <small>Live Show 🔥</small>
                <h3>FYAH ON STAGE</h3>
                <p>Una experiencia construida para sentirse de cerca: voz, ritmo y conexión real.</p>
              </div>
            </article>

            <article class="fyah-live-photo secondary fyah-scroll-live from-right fyah-scroll-observe">
              <img
                src="images/live-fyah-02.jpg"
                alt="Angel El Fyah con músicos durante un show"
                loading="lazy"
                decoding="async"
                onerror="this.onerror=null;this.src='images/1B2A7711(1).jpg';"
              >
              <div class="fyah-live-caption">
                <small>Barcelona · Europe</small>
                <h3>LIVE AFRO SET</h3>
                <p>Reggae, Dancehall y Afrobeat con formato flexible para experiencias privadas y escenarios urbanos.</p>
              </div>
            </article>

          </div>

        </div>
      </section>

      <!-- ====================================================
           BOOKING CTA
      ===================================================== -->
      <section class="fyah-booking-band">
        <div class="container">
          <div class="fyah-booking-grid">

            <div class="fyah-reveal">
              <div class="fyah-booking-label">Shows / Booking · Barcelona & Europe</div>
              <h2 class="fyah-booking-title fyah-scroll-title fyah-scroll-observe"><span class="fyah-scroll-title-wrap">
                WANT SOME
                <br>
                FYAH AT YOUR VENUE?</span>
              </h2>
              <p class="fyah-booking-copy">
                Sunsets, rooftops y eventos privados en Barcelona. Formato live adaptable y fechas abiertas.
              </p>
            </div>

            <div class="fyah-reveal fyah-delay-1">
              <a href="gira.php" class="fyah-booking-cta">Ver shows / reservar →</a>
            </div>

          </div>
        </div>
      </section>

      <!-- ====================================================
           SPOTIFY
      ===================================================== -->
      <section class="fyah-spotify">
        <div class="container">
          <div class="fyah-spotify-grid">

            <div>
              <div class="fyah-home-kicker fyah-scroll-kicker fyah-scroll-observe">Spotify</div>
              <h2 class="fyah-home-title fyah-scroll-title fyah-scroll-observe">
                <span class="fyah-scroll-title-wrap">KEEP
                <span class="outline">LISTENING.</span></span>
              </h2>
              <p class="fyah-home-copy fyah-reveal" style="max-width:400px;margin:24px 0 0;">
                Sigue a Angel El Fyah para escuchar nuevos lanzamientos y mantener el FYAH encendido.
              </p>
            </div>

            <div class="fyah-spotify-card fyah-scroll-media fyah-scroll-observe">
              <iframe
                src="https://open.spotify.com/embed/artist/1Ns1QJYhsTi3kKHr2v6Apy?utm_source=generator"
                width="100%"
                height="352"
                frameborder="0"
                allowfullscreen
                allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                loading="lazy"
                title="Angel El Fyah en Spotify"
              ></iframe>
            </div>

          </div>
        </div>
      </section>

    </main>

    <?php if (is_file($whatsappPath)) { include $whatsappPath; } else { fyahRenderFallbackWhatsapp(); } ?>
    <?php if (is_file($footerPath)) { include $footerPath; } else { fyahRenderFallbackFooter(); } ?>

  </div>
</div>

<!-- El loader musical FYAH reemplaza el loader antiguo de la plantilla. -->

<script src="js/scripts-dist.js"></script>
<script src="js/main.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function(){

  /* =====================================================
     REVEAL
  ===================================================== */
  const revealElements = document.querySelectorAll('.fyah-reveal');

  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(function(entries, observer){
      entries.forEach(function(entry){
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: .12,
      rootMargin: '0px 0px -25px 0px'
    });

    revealElements.forEach(function(element){
      revealObserver.observe(element);
    });
  } else {
    revealElements.forEach(function(element){
      element.classList.add('visible');
    });
  }

  /* Hero content: immediate entrance */
  setTimeout(function(){
    document.querySelectorAll('.fyah-home-hero .fyah-reveal').forEach(function(element){
      element.classList.add('visible');
    });
  }, 110);

  /* =====================================================
     FALLBACK MENU
  ===================================================== */
  const menuToggle = document.getElementById('fyahMenuToggle');
  const menuPanel = document.getElementById('fyahMenuPanel');

  if (menuToggle && menuPanel) {
    menuToggle.addEventListener('click', function(){
      const isOpen = menuPanel.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    menuPanel.querySelectorAll('a').forEach(function(link){
      link.addEventListener('click', function(){
        menuPanel.classList.remove('open');
        menuToggle.setAttribute('aria-expanded', 'false');
      });
    });

    document.addEventListener('click', function(event){
      if (!menuPanel.contains(event.target) && !menuToggle.contains(event.target)) {
        menuPanel.classList.remove('open');
        menuToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }
  /* =====================================================
     POINTER GLOW
  ===================================================== */
  const glow = document.getElementById('fyahPointerGlow');

  if (glow && window.matchMedia('(pointer:fine)').matches) {
    window.addEventListener('pointermove', function(event){
      glow.style.left = event.clientX + 'px';
      glow.style.top = event.clientY + 'px';
    }, { passive:true });
  }

  /* =====================================================
     HERO PARALLAX
  ===================================================== */
  const heroImage = document.querySelector('.fyah-home-hero-media img');

  function updateHeroParallax(){
    if (!heroImage || window.innerWidth < 992) return;

    const scroll = Math.min(window.scrollY, window.innerHeight);
    heroImage.style.transform = 'translate3d(0,' + (scroll * .055) + 'px,0) scale(1.025)';
  }

  window.addEventListener('scroll', updateHeroParallax, { passive:true });

  /* =====================================================
     CINEMATIC SCROLL OBSERVER
  ===================================================== */
  const scrollAnimated = document.querySelectorAll('.fyah-scroll-observe');

  /* Divide únicamente los títulos marcados, respetando spans/BR */
  function splitTitleText(root){
    if (!root || root.dataset.splitDone === '1') return;

    let index = 0;
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
      acceptNode:function(node){
        if (!node.nodeValue || !node.nodeValue.trim()) return NodeFilter.FILTER_REJECT;
        if (node.parentElement && node.parentElement.closest('.fyah-char')) return NodeFilter.FILTER_REJECT;
        return NodeFilter.FILTER_ACCEPT;
      }
    });

    const nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);

    nodes.forEach(function(node){
      const frag = document.createDocumentFragment();
      Array.from(node.nodeValue).forEach(function(char){
        if (/\\s/.test(char)) {
          frag.appendChild(document.createTextNode(char));
          return;
        }
        const span = document.createElement('span');
        span.className = 'fyah-char';
        span.style.setProperty('--char-index', index++);
        span.textContent = char;
        frag.appendChild(span);
      });
      node.parentNode.replaceChild(frag,node);
    });

    root.dataset.splitDone = '1';
  }

  document.querySelectorAll('.fyah-scroll-title').forEach(splitTitleText);

  if ('IntersectionObserver' in window) {
    const cinematicObserver = new IntersectionObserver(function(entries, observer){
      entries.forEach(function(entry){
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-inview');
        observer.unobserve(entry.target);
      });
    }, {
      threshold:.16,
      rootMargin:'0px 0px -8% 0px'
    });

    scrollAnimated.forEach(function(element){
      cinematicObserver.observe(element);
    });
  } else {
    scrollAnimated.forEach(function(element){
      element.classList.add('is-inview');
    });
  }

  /* =====================================================
     SCROLL DEPTH / PARALLAX DE IMÁGENES
  ===================================================== */
  const motionMedia = Array.from(document.querySelectorAll(
    '.fyah-scroll-media, .fyah-scroll-card, .fyah-scroll-live'
  ));
  const parallaxSections = Array.from(document.querySelectorAll('.fyah-parallax-section'));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let scrollTicking = false;

  function updateCinematicScroll(){
    scrollTicking = false;
    if (reduceMotion.matches) return;

    const viewportH = window.innerHeight || document.documentElement.clientHeight;

    motionMedia.forEach(function(item, idx){
      const rect = item.getBoundingClientRect();
      if (rect.bottom < -120 || rect.top > viewportH + 120) return;

      const center = rect.top + rect.height / 2;
      const progress = (center - viewportH / 2) / viewportH;
      const strength = window.innerWidth < 768 ? 12 : 27;
      const y = Math.max(-strength, Math.min(strength, -progress * strength));
      const scale = item.classList.contains('fyah-scroll-card') ? 1.075 : 1.09;

      item.style.setProperty('--fyah-img-y', y.toFixed(2) + 'px');
      item.style.setProperty('--fyah-img-scale', scale);
    });

    /* Las secciones viajan unos pocos px a velocidades distintas */
    parallaxSections.forEach(function(section, idx){
      if (window.innerWidth < 992) {
        section.style.setProperty('--fyah-section-shift','0px');
        return;
      }
      const rect = section.getBoundingClientRect();
      if (rect.bottom < 0 || rect.top > viewportH) return;
      const progress = (rect.top + rect.height/2 - viewportH/2) / viewportH;
      const direction = idx % 2 === 0 ? -1 : 1;
      const shift = Math.max(-13,Math.min(13,progress * 9 * direction));
      section.style.setProperty('--fyah-section-shift',shift.toFixed(2) + 'px');
    });
  }

  function requestCinematicScroll(){
    if (scrollTicking) return;
    scrollTicking = true;
    requestAnimationFrame(updateCinematicScroll);
  }

  updateCinematicScroll();
  window.addEventListener('scroll', requestCinematicScroll, {passive:true});
  window.addEventListener('resize', requestCinematicScroll, {passive:true});

  /* =====================================================
     SMOOTH INTERNAL LINKS
  ===================================================== */
  document.querySelectorAll('a[href^="#"]').forEach(function(link){
    link.addEventListener('click', function(event){
      const href = this.getAttribute('href');
      if (!href || href === '#' || href.length < 2) return;

      const target = document.querySelector(href);
      if (!target) return;

      event.preventDefault();
      const y = target.getBoundingClientRect().top + window.pageYOffset - 75;
      window.scrollTo({ top:y, behavior:'smooth' });
    });
  });

});
</script>

</body>
</html>
