<?php
declare(strict_types=1);

/* =========================================================
   ANGEL EL FYAH
   LANZAMIENTOS / MUSIC ARCHIVE
   FYAH AFTER DARK
========================================================= */

function fyahAsset(string $relative, string $fallback = 'images/ANGEL EL FYAH-BANNER.jpg'): string
{
    return is_file(__DIR__ . '/' . $relative) ? $relative : $fallback;
}

$spotifyArtist = 'https://open.spotify.com/artist/1Ns1QJYhsTi3kKHr2v6Apy';

/* Cuando tengas los enlaces directos de estos dos temas, reemplaza solo estas variables. */
$todaUnaVidaUrl = $spotifyArtist;
$paraAmbosUrl   = $spotifyArtist;

$releases = [
    [
        'title' => 'Waina',
        'image' => fyahAsset('images/waina.jpg'),
        'url' => 'https://www.youtube.com/watch?v=StzVPKPmcY0',
        'platform' => 'YouTube',
        'badge' => 'MÁS ESCUCHADA 🔥',
        'badgeClass' => 'hot',
    ],
    [
        'title' => 'Toda Una Vida',
        'image' => fyahAsset('images/toda_una_vida.jpg'),
        'url' => $todaUnaVidaUrl,
        'platform' => 'Spotify',
        'badge' => 'NUEVO ✨',
        'badgeClass' => 'new',
    ],
    [
        'title' => 'Tú y Yo',
        'image' => fyahAsset('images/tu_y_yo.jpg'),
        'url' => 'https://open.spotify.com/track/6Y4m2IUFoez8rROvaMlBt6?si=0DcmrG_XQr-xss1ecm_s7w',
        'platform' => 'Spotify',
        'badge' => '',
        'badgeClass' => '',
    ],
    [
        'title' => 'No Cry',
        'image' => fyahAsset('images/lanzamiento 1.jpg'),
        'url' => 'https://www.youtube.com/watch?v=pSGULBMZbLQ',
        'platform' => 'YouTube',
        'badge' => '',
        'badgeClass' => '',
    ],
    [
        'title' => 'Mykonos',
        'image' => fyahAsset('images/lanzamiento2.jpg'),
        'url' => 'https://www.youtube.com/watch?v=pCTCCL0qLbs',
        'platform' => 'YouTube',
        'badge' => '',
        'badgeClass' => '',
    ],
    [
        'title' => 'La Llama',
        'image' => fyahAsset('images/llama.jpg'),
        'url' => 'https://www.youtube.com/watch?v=6nuym0O-ylw',
        'platform' => 'YouTube',
        'badge' => '',
        'badgeClass' => '',
    ],
    [
        'title' => 'Wayoyo',
        'image' => fyahAsset('images/wayoyo2.jpg'),
        'url' => 'https://www.youtube.com/watch?v=0T3E3LErf4U&list=OLAK5uy_mhYTQyC1Lm81pZoceABE4aP9ZQaRMrlBs',
        'platform' => 'YouTube',
        'badge' => '',
        'badgeClass' => '',
    ],
    [
        'title' => 'Para Ambos',
        'image' => fyahAsset('images/para_ambos.jpg'),
        'url' => $paraAmbosUrl,
        'platform' => 'Spotify',
        'badge' => '',
        'badgeClass' => '',
    ],
];

$headPath = __DIR__ . '/include/head.php';
$menuPath = __DIR__ . '/include/menu.php';
$whatsappPath = __DIR__ . '/include/whatsapp.php';
$footerPath = __DIR__ . '/include/footer.php';

function fyahMusicFallbackMenu(): void
{
    ?>
    <nav class="music-fallback-nav" id="musicFallbackNav">
      <div class="container">
        <div class="music-fallback-nav-inner">
          <a href="index.php" class="music-fallback-brand" aria-label="Angel El Fyah - Inicio">
            <img src="images/8(1).png" alt="Angel El Fyah" onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex';">
            <span>ANGEL EL FYAH</span>
          </a>

          <button class="music-fallback-toggle" type="button" id="musicMenuToggle" aria-label="Abrir menú" aria-expanded="false">
            <span></span><span></span><span></span>
          </button>

          <div class="music-fallback-links" id="musicMenuPanel">
            <a href="index.php">HOME</a>
            <a href="lanzamiento.php" class="active">LANZAMIENTOS</a>
            <a href="bio.php">BIOGRAFÍA</a>
            <a href="fotos.php">GALERÍA</a>
            <a href="produccion.php">PRODUCCIONES</a>
            <a href="gira.php">GIRA</a>
            <a href="contacto.php">CONTACTO</a>
          </div>
        </div>
      </div>
    </nav>
    <?php
}

function fyahMusicFallbackWhatsapp(): void
{
    ?>
    <a class="music-fallback-wa" href="https://wa.me/?text=Hola%20Angel,%20vi%20tu%20web%20y%20quiero%20m%C3%A1s%20informaci%C3%B3n" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.77 11.77 0 0 0 12.08 0C5.53 0 .2 5.33.2 11.88c0 2.1.55 4.15 1.6 5.95L.1 24l6.33-1.66a11.88 11.88 0 0 0 5.65 1.44h.01c6.54 0 11.87-5.33 11.87-11.88 0-3.17-1.22-6.15-3.44-8.42ZM12.09 21.77h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.22-3.76.99 1-3.66-.24-.38a9.87 9.87 0 0 1-1.52-5.24c0-5.46 4.45-9.9 9.92-9.9a9.84 9.84 0 0 1 7.02 2.91 9.86 9.86 0 0 1 2.9 7.01c0 5.47-4.45 9.87-9.92 9.87Zm5.44-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35Z"/></svg>
    </a>
    <?php
}

function fyahMusicFallbackFooter(): void
{
    ?>
    <footer class="music-fallback-footer">
      <div class="container">
        <div class="music-fallback-footer-top">
          <div>
            <p class="music-fallback-footer-kicker">Music · Booking · FYAH</p>
            <h3>ANGEL EL FYAH</h3>
            <p>Reggae, Dancehall y Afrobeat desde Barcelona para el mundo.</p>
          </div>
          <div class="music-fallback-footer-links">
            <a href="https://www.instagram.com/angelelfyah/" target="_blank" rel="noopener noreferrer">Instagram</a>
            <a href="https://open.spotify.com/artist/1Ns1QJYhsTi3kKHr2v6Apy" target="_blank" rel="noopener noreferrer">Spotify</a>
            <a href="https://www.youtube.com/@AngelElFyah" target="_blank" rel="noopener noreferrer">YouTube</a>
            <a href="mailto:angelelfyah@gmail.com">Email</a>
          </div>
        </div>
        <div class="music-fallback-footer-bottom">
          <span>Angel El Fyah © <script>document.write(new Date().getFullYear())</script></span>
          <span>Creado con amor ♥ por <a href="https://spidersoftware.co/" target="_blank" rel="noopener noreferrer">SpiderSoftware S.A.S. · Medellín, Colombia</a></span>
        </div>
      </div>
    </footer>
    <?php
}

if (is_file($headPath)) {
    include $headPath;
}
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Manrope:wght@400;500;600;700;800&family=Oswald:wght@500;600;700&display=swap');

:root{
  --music-bg:#060606;
  --music-panel:#0d0d0d;
  --music-panel-2:#121212;
  --music-white:#fff;
  --music-text:#f4f0e9;
  --music-muted:#8b8780;
  --music-line:rgba(255,255,255,.10);
  --music-acid:#d8ff3e;
  --music-fire:#ff5a1f;
  --music-amber:#ff9a3d;
  --music-ease:cubic-bezier(.2,.7,.2,1);
}

html{background:var(--music-bg);scroll-behavior:smooth;}
body{
  margin:0;
  background:var(--music-bg)!important;
  color:var(--music-text);
  font-family:'Manrope',sans-serif;
  overflow-x:hidden;
  -webkit-font-smoothing:antialiased;
}
body::before{
  content:"";
  position:fixed;
  inset:0;
  z-index:99999;
  pointer-events:none;
  opacity:.022;
  background-image:radial-gradient(circle,#fff 0 1px,transparent 1px);
  background-size:22px 22px;
}
::selection{background:var(--music-acid);color:#050505;}
a{text-decoration:none!important;}
.lines-wrap{display:none!important;}
.unslate_co--site-wrap,.unslate_co--site-inner{background:var(--music-bg)!important;}

/* =========================================================
   FALLBACK NAV / FOOTER / WHATSAPP
========================================================= */
.music-fallback-nav{
  position:fixed;top:0;left:0;width:100%;z-index:12000;
  background:rgba(5,5,5,.72);border-bottom:1px solid rgba(255,255,255,.08);
  backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
}
.music-fallback-nav-inner{min-height:84px;display:flex;align-items:center;justify-content:space-between;gap:20px;}
.music-fallback-brand{display:inline-flex;align-items:center;gap:10px;color:#fff!important;font-family:'Oswald',sans-serif;font-size:22px;font-weight:700;letter-spacing:1px;text-transform:uppercase;}
.music-fallback-brand img{height:58px;width:auto;object-fit:contain;}
.music-fallback-brand span{display:none;}
.music-fallback-links{display:flex;align-items:center;gap:23px;}
.music-fallback-links a{position:relative;color:rgba(255,255,255,.84)!important;font-size:11px;font-weight:800;letter-spacing:1.4px;text-transform:uppercase;}
.music-fallback-links a::after{content:"";position:absolute;left:0;bottom:-8px;width:0;height:2px;background:linear-gradient(90deg,var(--music-acid),var(--music-fire));transition:width .3s ease;}
.music-fallback-links a:hover::after,.music-fallback-links a.active::after{width:100%;}
.music-fallback-links a.active{color:var(--music-acid)!important;}
.music-fallback-toggle{display:none;width:48px;height:48px;padding:0;border:1px solid rgba(255,255,255,.14);border-radius:14px;background:rgba(255,255,255,.04);align-items:center;justify-content:center;flex-direction:column;gap:5px;}
.music-fallback-toggle span{width:20px;height:2px;background:#fff;border-radius:2px;}
.music-fallback-wa{position:fixed;right:18px;bottom:18px;z-index:12000;width:62px;height:62px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#25d366;box-shadow:0 0 0 8px rgba(37,211,102,.08),0 15px 40px rgba(37,211,102,.34);}
.music-fallback-wa svg{width:30px;height:30px;fill:#fff;}
.music-fallback-footer{position:relative;overflow:hidden;padding:75px 0 28px;background:#050505;border-top:1px solid rgba(255,255,255,.08);}
.music-fallback-footer-top{display:grid;grid-template-columns:1fr auto;align-items:end;gap:35px;}
.music-fallback-footer-kicker{margin:0 0 10px;color:var(--music-acid);font-size:10px;font-weight:900;letter-spacing:2.2px;text-transform:uppercase;}
.music-fallback-footer h3{margin:0 0 10px;color:#fff;font-family:'Bebas Neue',sans-serif;font-size:68px;line-height:.85;}
.music-fallback-footer p{margin:0;color:rgba(255,255,255,.58);}
.music-fallback-footer-links{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:10px;}
.music-fallback-footer-links a{min-height:44px;display:inline-flex;align-items:center;padding:0 17px;border:1px solid rgba(255,255,255,.12);border-radius:999px;color:#fff!important;font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase;}
.music-fallback-footer-links a:hover{background:var(--music-acid);color:#050505!important;}
.music-fallback-footer-bottom{display:flex;justify-content:space-between;gap:20px;margin-top:30px;padding-top:20px;border-top:1px solid rgba(255,255,255,.08);color:rgba(255,255,255,.54);font-size:12px;}
.music-fallback-footer-bottom a{color:#fff!important;}

/* =========================================================
   HERO
========================================================= */
.music-hero{
  position:relative;
  min-height:92vh;
  min-height:92svh;
  display:flex;
  align-items:flex-end;
  overflow:hidden;
  background:#050505;
}
.music-hero-bg{
  position:absolute;
  inset:-3%;
  background-image:url('images/ANGEL EL FYAH-BANNER.jpg');
  background-size:cover;
  background-position:center;
  filter:saturate(.72) contrast(1.08);
  transform:scale(1.08);
  animation:heroBreath 16s ease-out forwards;
}
@keyframes heroBreath{to{transform:scale(1.01);}}
.music-hero::before{
  content:"";
  position:absolute;
  inset:0;
  z-index:1;
  background:
    linear-gradient(90deg,rgba(0,0,0,.92) 0%,rgba(0,0,0,.58) 43%,rgba(0,0,0,.20) 76%),
    linear-gradient(0deg,#060606 0%,rgba(6,6,6,.90) 14%,transparent 58%);
}
.music-hero::after{
  content:"";
  position:absolute;
  z-index:2;
  width:720px;
  height:720px;
  right:-260px;
  bottom:-280px;
  border-radius:50%;
  background:rgba(255,90,31,.22);
  filter:blur(135px);
}
.music-hero-content{
  position:relative;
  z-index:3;
  width:100%;
  padding:170px 0 68px;
}
.music-hero-kicker{
  display:flex;
  align-items:center;
  gap:12px;
  margin-bottom:22px;
  color:var(--music-acid);
  font-size:9px;
  font-weight:900;
  letter-spacing:3px;
  text-transform:uppercase;
}
.music-hero-kicker::before{content:"";width:38px;height:1px;background:var(--music-acid);}
.music-hero-title{
  margin:0;
  max-width:1100px;
  color:#fff;
  font-family:'Bebas Neue',sans-serif;
  font-size:clamp(105px,16vw,235px);
  font-weight:400;
  line-height:.68;
  letter-spacing:-4px;
  text-transform:uppercase;
}
.music-hero-title{
  overflow:visible;
  perspective:1000px;
}

/* =========================================================
   HERO TITLE: MISMO EFECTO DEL INDEX
   MUSIC CAE LETRA POR LETRA / ARCHIVE CAE DESPUÉS
========================================================= */
.music-hero-line{
  position:relative;
  display:block;
  width:max-content;
  overflow:visible;
}

.music-hero-line.line-1{
  display:flex;
  align-items:flex-end;
  gap:.01em;
  min-height:.78em;
}

.music-hero-letter{
  position:relative;
  display:inline-block;
  opacity:0;
  transform-origin:50% 100%;
  transform:translate3d(0,-72vh,0) rotate(var(--rot,0deg)) scale(.72);
  filter:blur(13px);
  will-change:transform,opacity,filter;
  animation:
    musicLetterDrop 1.28s cubic-bezier(.16,.94,.27,1.16) forwards,
    musicLetterGlow 2.6s ease-in-out 1.55s infinite;
  animation-delay:calc(var(--i) * 85ms + 80ms),calc(var(--i) * 85ms + 1450ms);
}

.music-hero-letter::before{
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
    rgba(255,77,15,.54) 78%,
    rgba(255,77,15,0)
  );
  filter:blur(10px);
  opacity:0;
  transform:scaleY(.4);
  transform-origin:bottom;
  animation:musicLetterTrail .82s ease-out calc(var(--i) * 85ms + 180ms) forwards;
}

.music-hero-letter:nth-child(1){--rot:-8deg;}
.music-hero-letter:nth-child(2){--rot:5deg;}
.music-hero-letter:nth-child(3){--rot:-4deg;}
.music-hero-letter:nth-child(4){--rot:6deg;}
.music-hero-letter:nth-child(5){--rot:-3deg;}

@keyframes musicLetterDrop{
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
  72%{transform:translate3d(0,-11px,0) rotate(1deg) scale(.995);}
  86%{transform:translate3d(0,5px,0) rotate(-.4deg) scale(1.005);}
  100%{
    opacity:1;
    transform:translate3d(0,0,0) rotate(0deg) scale(1);
    filter:blur(0);
  }
}

@keyframes musicLetterTrail{
  0%{opacity:0;transform:translateY(-10px) scaleY(.25);}
  28%{opacity:.95;}
  100%{opacity:0;transform:translateY(48px) scaleY(1.15);}
}

@keyframes musicLetterGlow{
  0%,100%{
    text-shadow:
      0 0 8px rgba(255,178,97,.32),
      0 0 20px rgba(255,90,31,.28),
      0 0 42px rgba(255,90,31,.14);
  }
  50%{
    text-shadow:
      0 0 12px rgba(255,207,142,.62),
      0 0 31px rgba(255,90,31,.52),
      0 0 64px rgba(255,72,16,.24);
  }
}

.music-hero-line.line-2{
  opacity:0;
  transform:translate3d(0,-48vh,0) rotateX(18deg) scale(.82);
  filter:blur(12px);
  will-change:transform,opacity,filter;
  animation:musicWordDrop 1.20s cubic-bezier(.17,.94,.25,1.14) .68s forwards;
}

@keyframes musicWordDrop{
  0%{
    opacity:0;
    transform:translate3d(0,-48vh,0) rotateX(18deg) scale(.82);
    filter:blur(12px);
  }
  58%{
    opacity:1;
    transform:translate3d(0,20px,0) rotateX(0) scale(1.025);
    filter:blur(0);
  }
  78%{transform:translate3d(0,-8px,0) scale(.995);}
  100%{
    opacity:1;
    transform:translate3d(0,0,0) scale(1);
    filter:blur(0);
  }
}

.music-hero-title .outline{
  color:transparent;
  -webkit-text-stroke:1.5px rgba(255,255,255,.72);
  text-shadow:0 0 28px rgba(255,90,31,.13);
}
.music-hero-title .fire-word{
  position:relative;
  display:inline-block;
  text-shadow:0 0 14px rgba(255,122,45,.22),0 0 55px rgba(255,90,31,.15);
}
.music-hero-title .fire-word::after{
  content:"";
  position:absolute;
  left:2%;right:1%;bottom:5%;height:18%;
  background:linear-gradient(90deg,transparent,rgba(255,90,31,.38),rgba(255,181,77,.25),transparent);
  filter:blur(12px);
  opacity:.85;
}
.music-hero-bottom{
  display:grid;
  grid-template-columns:minmax(0,650px) auto;
  align-items:end;
  justify-content:space-between;
  gap:50px;
  margin-top:42px;
}
.music-hero-copy{
  margin:0;
  color:rgba(255,255,255,.67);
  font-size:15px;
  line-height:1.8;
}
.music-hero-copy strong{color:#fff;}
.music-hero-status{
  display:inline-flex;
  align-items:center;
  gap:10px;
  padding:13px 18px;
  border-radius:999px;
  border:1px solid rgba(216,255,62,.23);
  color:var(--music-acid);
  background:rgba(0,0,0,.42);
  backdrop-filter:blur(14px);
  font-size:8px;
  font-weight:900;
  letter-spacing:1.5px;
  text-transform:uppercase;
  white-space:nowrap;
}
.music-hero-status::before{
  content:"";
  width:7px;height:7px;border-radius:50%;background:var(--music-acid);
  box-shadow:0 0 15px rgba(216,255,62,.6);
  animation:statusPulse 1.8s ease-in-out infinite;
}
@keyframes statusPulse{50%{transform:scale(1.5);opacity:.5;}}

/* =========================================================
   MARQUEE
========================================================= */
.music-marquee{
  position:relative;
  z-index:8;
  overflow:hidden;
  padding:16px 0;
  background:var(--music-acid);
  color:#050505;
  transform:rotate(-.65deg) scale(1.02);
}
.music-marquee-track{display:flex;width:max-content;animation:musicMarquee 29s linear infinite;}
.music-marquee-line{
  display:flex;align-items:center;gap:23px;padding-right:23px;
  font-family:'Bebas Neue',sans-serif;font-size:25px;white-space:nowrap;line-height:1;
}
.music-marquee-dot{width:7px;height:7px;border-radius:50%;background:#050505;}
@keyframes musicMarquee{to{transform:translateX(-50%);}}

/* =========================================================
   COMMON
========================================================= */
.music-section{position:relative;padding:110px 0;overflow:hidden;}
.music-kicker{
  display:flex;align-items:center;gap:11px;margin-bottom:18px;
  color:var(--music-acid);font-size:9px;font-weight:900;letter-spacing:2.8px;text-transform:uppercase;
}
.music-kicker::before{content:"";width:35px;height:1px;background:var(--music-acid);}
.music-title{
  margin:0;color:#fff;font-family:'Bebas Neue',sans-serif;
  font-size:clamp(68px,9vw,135px);font-weight:400;line-height:.79;text-transform:uppercase;
}
.music-title .outline{color:transparent;-webkit-text-stroke:1px rgba(255,255,255,.43);}

/* =========================================================
   FEATURED - TODA UNA VIDA
========================================================= */
.music-featured{
  background:radial-gradient(circle at 85% 25%,rgba(216,255,62,.055),transparent 27%),#080808;
}
.music-featured-head{
  display:flex;justify-content:space-between;align-items:flex-end;gap:45px;margin-bottom:55px;
}
.music-featured-head p{max-width:430px;margin:0;color:var(--music-muted);font-size:14px;line-height:1.85;}
.featured-record{
  position:relative;
  display:grid;
  grid-template-columns:1.06fr .94fr;
  min-height:660px;
  overflow:hidden;
  border:1px solid var(--music-line);
  border-radius:34px;
  background:#0d0d0d;
  box-shadow:0 35px 100px rgba(0,0,0,.35);
}
.featured-record-media{position:relative;overflow:hidden;min-height:660px;}
.featured-record-media img{
  width:100%;height:100%;object-fit:cover;transform:scale(1.08);
  transition:transform 1s var(--music-ease),filter .7s ease;
}
.featured-record:hover .featured-record-media img{transform:scale(1.02);filter:saturate(1.10);}
.featured-record-media::after{
  content:"";position:absolute;inset:0;
  background:linear-gradient(90deg,transparent 60%,#0d0d0d 100%),linear-gradient(0deg,rgba(0,0,0,.42),transparent 42%);
}
.featured-badge{
  position:absolute;z-index:5;left:26px;top:26px;
  padding:11px 17px;border-radius:999px;background:var(--music-acid);color:#050505;
  font-size:8px;font-weight:900;letter-spacing:1.5px;text-transform:uppercase;
  box-shadow:0 15px 38px rgba(216,255,62,.16);
}
.featured-record-content{display:flex;flex-direction:column;justify-content:center;padding:58px;}
.featured-number{color:var(--music-fire);font-size:9px;font-weight:900;letter-spacing:2.5px;text-transform:uppercase;}
.featured-name{
  margin:12px 0 24px;color:#fff;font-family:'Bebas Neue',sans-serif;
  font-size:clamp(78px,8vw,128px);font-weight:400;line-height:.76;text-transform:uppercase;
}
.featured-text{max-width:420px;margin:0;color:#96918a;font-size:14px;line-height:1.9;}
.featured-platform{display:flex;align-items:center;gap:9px;margin-top:25px;color:#fff;font-size:8px;font-weight:900;letter-spacing:1.5px;text-transform:uppercase;}
.featured-platform::before{content:"";width:8px;height:8px;border-radius:50%;background:#1ed760;box-shadow:0 0 14px rgba(30,215,96,.45);}
.music-button{
  min-height:55px;display:inline-flex;align-items:center;justify-content:center;gap:13px;
  margin-top:28px;padding:0 25px;border-radius:999px;background:var(--music-acid);color:#050505!important;
  font-size:9px;font-weight:900;letter-spacing:1.3px;text-transform:uppercase;
  transition:transform .35s var(--music-ease),box-shadow .35s ease;
}
.music-button:hover{transform:translateY(-4px);box-shadow:0 18px 50px rgba(216,255,62,.16);}

/* =========================================================
   CATALOG
========================================================= */
.music-catalog{background:#090909;}
.music-catalog-head{display:flex;justify-content:space-between;align-items:flex-end;gap:40px;margin-bottom:50px;}
.music-count{
  padding:11px 15px;border:1px solid var(--music-line);border-radius:999px;background:#111;
  color:#858079;font-size:8px;font-weight:900;letter-spacing:1.4px;text-transform:uppercase;
}
.music-count strong{color:var(--music-acid);}
.release-grid{display:grid;grid-template-columns:repeat(12,1fr);gap:20px;}
.release-card{
  position:relative;grid-column:span 4;min-height:500px;overflow:hidden;border-radius:26px;
  border:1px solid rgba(255,255,255,.08);background:#111;
  transform-style:preserve-3d;transition:transform .28s ease,box-shadow .45s ease,border-color .35s ease;
}
.release-card.feature-wide{grid-column:span 8;}
.release-card:hover{box-shadow:0 30px 85px rgba(0,0,0,.48);border-color:rgba(216,255,62,.18);}
.release-media{position:absolute;inset:0;overflow:hidden;}
.release-media img{
  width:100%;height:115%;object-fit:cover;position:absolute;left:0;top:-7%;
  transform:scale(1.06);transition:filter .5s ease;
}
.release-card:hover .release-media img{filter:saturate(1.13) contrast(1.04);}
.release-card::before{
  content:"";position:absolute;inset:0;z-index:2;
  background:linear-gradient(0deg,rgba(0,0,0,.97) 0%,rgba(0,0,0,.68) 28%,rgba(0,0,0,.06) 68%);
}
.release-card::after{
  content:"";position:absolute;inset:0;z-index:2;opacity:0;
  background:linear-gradient(135deg,rgba(216,255,62,.11),transparent 48%,rgba(255,90,31,.18));
  transition:opacity .4s ease;
}
.release-card:hover::after{opacity:1;}
.release-badge{
  position:absolute;z-index:5;left:20px;top:20px;display:inline-flex;align-items:center;min-height:35px;padding:0 13px;
  border-radius:999px;background:rgba(0,0,0,.70);border:1px solid rgba(255,255,255,.14);backdrop-filter:blur(10px);
  color:#fff;font-size:8px;font-weight:900;letter-spacing:1.2px;text-transform:uppercase;
}
.release-badge.hot{background:var(--music-fire);border-color:var(--music-fire);box-shadow:0 12px 35px rgba(255,90,31,.23);}
.release-badge.new{background:var(--music-acid);border-color:var(--music-acid);color:#050505;box-shadow:0 12px 35px rgba(216,255,62,.17);}
.release-platform{
  position:absolute;z-index:5;right:20px;top:20px;width:43px;height:43px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;background:#fff;color:#050505;font-size:12px;font-weight:900;
}
.release-info{
  position:absolute;z-index:5;left:25px;right:25px;bottom:24px;
  display:flex;align-items:flex-end;justify-content:space-between;gap:20px;
  transform:translateZ(30px);
}
.release-index{margin-bottom:8px;color:var(--music-acid);font-size:8px;font-weight:900;letter-spacing:1.8px;text-transform:uppercase;}
.release-name{
  margin:0;color:#fff;font-family:'Bebas Neue',sans-serif;
  font-size:clamp(43px,4vw,68px);font-weight:400;line-height:.82;text-transform:uppercase;
}
.release-meta{margin-top:9px;color:rgba(255,255,255,.52);font-size:9px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;}
.release-play{
  flex:0 0 57px;width:57px;height:57px;border-radius:50%;display:flex;align-items:center;justify-content:center;
  color:#050505!important;background:#fff;font-size:15px;transition:transform .3s ease,background .3s ease;
}
.release-card:hover .release-play{transform:scale(1.08);background:var(--music-acid);}

/* =========================================================
   SPOTIFY
========================================================= */
.music-spotify{
  background:radial-gradient(circle at 50% 100%,rgba(30,215,96,.11),transparent 38%),#070707;
}
.spotify-head{text-align:center;max-width:800px;margin:0 auto 45px;}
.spotify-head .music-kicker{justify-content:center;}
.spotify-shell{
  max-width:1000px;margin:0 auto;padding:12px;border:1px solid rgba(255,255,255,.10);border-radius:28px;
  background:rgba(255,255,255,.035);box-shadow:0 30px 100px rgba(0,0,0,.40);
}
.spotify-shell iframe{display:block;width:100%;border:0;border-radius:20px;}

/* =========================================================
   FINAL CTA
========================================================= */
.music-final{
  position:relative;min-height:520px;display:flex;align-items:center;overflow:hidden;background:#111;
}
.music-final-bg{position:absolute;inset:0;background:url('images/ANGEL EL FYAH-BANNER.jpg') center/cover no-repeat;filter:saturate(.7);}
.music-final::before{
  content:"";position:absolute;inset:0;z-index:1;
  background:linear-gradient(90deg,rgba(0,0,0,.94),rgba(0,0,0,.65),rgba(0,0,0,.34)),linear-gradient(0deg,rgba(0,0,0,.88),transparent);
}
.music-final-content{position:relative;z-index:2;}
.music-final-title{
  margin:0 0 27px;max-width:850px;color:#fff;font-family:'Bebas Neue',sans-serif;
  font-size:clamp(75px,10vw,145px);font-weight:400;line-height:.77;text-transform:uppercase;
}
.music-final-title span{color:var(--music-acid);}

/* =========================================================
   MINI PLAYER
========================================================= */
.music-mini{
  position:fixed;z-index:9000;left:20px;bottom:20px;display:flex;align-items:center;gap:11px;
  padding:7px 14px 7px 7px;border-radius:999px;border:1px solid rgba(255,255,255,.12);
  background:rgba(7,7,7,.86);backdrop-filter:blur(15px);box-shadow:0 15px 50px rgba(0,0,0,.38);
  color:#fff!important;transform:translateY(100px);opacity:0;transition:.5s var(--music-ease);
}
.music-mini.visible{transform:translateY(0);opacity:1;}
.music-mini img{width:44px;height:44px;border-radius:50%;object-fit:cover;animation:discSpin 14s linear infinite;}
@keyframes discSpin{to{transform:rotate(360deg);}}
.music-mini small{display:block;color:#716d66;font-size:7px;letter-spacing:1.5px;text-transform:uppercase;}
.music-mini strong{display:block;margin-top:3px;color:#fff;font-size:10px;}
.music-mini-play{width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:var(--music-acid);color:#050505;font-size:9px;}

/* =========================================================
   SCROLL WOW
========================================================= */
.wow-reveal{
  opacity:0;
  transform:translate3d(0,72px,0) scale(.97);
  filter:blur(8px);
  transition:opacity .95s var(--music-ease),transform .95s var(--music-ease),filter .95s ease;
}
.wow-reveal.visible{
  opacity:1;
  transform:translate3d(0,0,0) scale(1);
  filter:blur(0);
}

.wow-left{
  opacity:0;
  transform:translate3d(-110px,35px,0) rotate(-2deg);
  filter:blur(6px);
  transition:opacity 1s var(--music-ease),transform 1s var(--music-ease),filter 1s ease;
}
.wow-left.visible{opacity:1;transform:translate3d(0,0,0) rotate(0);filter:blur(0);}

.wow-right{
  opacity:0;
  transform:translate3d(110px,35px,0) rotate(2deg);
  filter:blur(6px);
  transition:opacity 1s var(--music-ease),transform 1s var(--music-ease),filter 1s ease;
}
.wow-right.visible{opacity:1;transform:translate3d(0,0,0) rotate(0);filter:blur(0);}

.wow-image{
  position:relative;
  clip-path:inset(0 100% 0 0 round 28px);
  transform:scale(.94) translateY(36px);
  filter:blur(8px) saturate(.75);
  transition:clip-path 1.18s var(--music-ease),transform 1.18s var(--music-ease),filter 1.18s ease;
}
.wow-image::after{
  content:"";
  position:absolute;
  z-index:6;
  inset:0;
  pointer-events:none;
  background:linear-gradient(105deg,transparent 28%,rgba(216,255,62,.30) 48%,rgba(255,90,31,.22) 55%,transparent 72%);
  transform:translateX(-130%);
  transition:transform 1.25s .20s cubic-bezier(.2,.8,.2,1);
}
.wow-image.visible{
  clip-path:inset(0 0 0 0 round 28px);
  transform:scale(1) translateY(0);
  filter:blur(0) saturate(1);
}
.wow-image.visible::after{transform:translateX(130%);}

.split-title{
  perspective:900px;
  overflow:visible;
}
.split-title .char{
  display:inline-block;
  opacity:0;
  transform:translate3d(0,-105px,0) rotateX(52deg) rotateZ(3deg) scale(.82);
  transform-origin:50% 100%;
  filter:blur(8px);
  transition:opacity .78s var(--music-ease),transform .78s cubic-bezier(.16,.94,.27,1.12),filter .78s ease;
}
.split-title.visible .char{
  opacity:1;
  transform:translate3d(0,0,0) rotateX(0) rotateZ(0) scale(1);
  filter:blur(0);
}
.split-title .space{width:.24em;}

/* Tarjetas: alternancia cinematográfica */
.release-card{
  opacity:0;
  filter:blur(7px);
  transform:translate3d(0,95px,0) scale(.92) rotateX(4deg);
  transition:opacity .9s var(--music-ease),transform .9s var(--music-ease),filter .9s ease,box-shadow .45s ease;
}
.release-card:nth-child(odd){transform:translate3d(-70px,95px,0) scale(.92) rotate(-1deg);}
.release-card:nth-child(even){transform:translate3d(70px,95px,0) scale(.92) rotate(1deg);}
.release-card.visible,
.release-card:nth-child(odd).visible,
.release-card:nth-child(even).visible{
  opacity:1;
  filter:blur(0);
  transform:translate3d(0,0,0) scale(1) rotate(0);
}
.release-card:nth-child(2){transition-delay:.08s;}
.release-card:nth-child(3){transition-delay:.16s;}
.release-card:nth-child(4){transition-delay:.06s;}
.release-card:nth-child(5){transition-delay:.14s;}
.release-card:nth-child(6){transition-delay:.22s;}
.release-card:nth-child(7){transition-delay:.10s;}
.release-card:nth-child(8){transition-delay:.18s;}

/* =========================================================
   POINTER GLOW
========================================================= */
.music-pointer{
  position:fixed;z-index:0;width:360px;height:360px;border-radius:50%;pointer-events:none;
  background:radial-gradient(circle,rgba(255,90,31,.09),transparent 68%);filter:blur(20px);
  transform:translate(-50%,-50%);opacity:0;transition:opacity .25s ease;
}

/* =========================================================
   RESPONSIVE
========================================================= */
@media(max-width:991.98px){
  .music-fallback-toggle{display:flex;}
  .music-fallback-links{
    position:fixed;top:84px;left:16px;right:16px;padding:18px;
    flex-direction:column;align-items:flex-start;gap:15px;
    border:1px solid rgba(255,255,255,.10);border-radius:22px;
    background:rgba(5,5,5,.97);box-shadow:0 24px 65px rgba(0,0,0,.45);
    opacity:0;visibility:hidden;transform:translateY(-14px);transition:.32s ease;
  }
  .music-fallback-links.open{opacity:1;visibility:visible;transform:translateY(0);}
  .music-fallback-footer-top,.music-fallback-footer-bottom{grid-template-columns:1fr;display:grid;}
  .music-fallback-footer-links{position:static;opacity:1;visibility:visible;transform:none;flex-direction:row;justify-content:flex-start;padding:0;border:0;background:none;box-shadow:none;}

  .music-section{padding:88px 0;}
  .music-hero-bottom{grid-template-columns:1fr;gap:24px;}
  .music-hero-status{width:max-content;}
  .music-featured-head{display:block;}
  .music-featured-head p{margin-top:25px;}
  .featured-record{grid-template-columns:1fr;min-height:0;}
  .featured-record-media{min-height:0;aspect-ratio:1/1;}
  .featured-record-media::after{background:linear-gradient(0deg,#0d0d0d,transparent 42%);}
  .featured-record-content{padding:46px;}
  .release-card,.release-card.feature-wide{grid-column:span 6;}
}

@media(max-width:767.98px){
  .container{padding-left:20px!important;padding-right:20px!important;}
  .music-hero{min-height:86svh;}
  .music-hero-bg{background-position:center top;}
  .music-hero-content{padding:135px 0 45px;}
  .music-hero-title{font-size:clamp(86px,27vw,126px);line-height:.72;letter-spacing:-1px;}
  .music-hero-copy{font-size:13px;}
  .music-marquee-line{font-size:20px;}
  .music-section{padding:70px 0;}
  .music-title{font-size:clamp(58px,18vw,88px);}
  .featured-record{border-radius:22px;}
  .featured-record-content{padding:30px 22px 34px;}
  .featured-name{font-size:clamp(64px,20vw,86px);}
  .release-grid{grid-template-columns:1fr;gap:16px;}
  .release-card,.release-card.feature-wide{grid-column:1!important;min-height:430px;}
  .release-info{left:20px;right:20px;bottom:20px;}
  .release-name{font-size:52px;}
  .release-play{width:52px;height:52px;flex-basis:52px;}
  .music-final{min-height:500px;}
  .music-final-title{font-size:clamp(68px,21vw,100px);}
  .music-mini{display:none;}
  .music-pointer{display:none;}
}

@media(prefers-reduced-motion:reduce){
  *,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important;}
  .wow-reveal,.wow-left,.wow-right{opacity:1;transform:none;filter:none;}
  .wow-image{clip-path:none;transform:none;filter:none;}
  .split-title .char{opacity:1;transform:none;filter:none;}
  .music-hero-letter,.music-hero-line.line-2{opacity:1!important;transform:none!important;filter:none!important;}
  .release-card,.release-card:nth-child(odd),.release-card:nth-child(even){opacity:1!important;transform:none!important;filter:none!important;}
}
</style>

<body data-spy="scroll" data-target=".site-nav-target" data-offset="200">

<div class="music-pointer" id="musicPointer" aria-hidden="true"></div>

<div class="unslate_co--site-wrap">
  <div class="unslate_co--site-inner">

    <?php if (is_file($menuPath)) { include $menuPath; } else { fyahMusicFallbackMenu(); } ?>

    <!-- HERO -->
    <section class="music-hero" id="home-section">
      <div class="music-hero-bg" id="musicHeroBg" aria-hidden="true"></div>

      <div class="music-hero-content">
        <div class="container">
          <div class="music-hero-kicker wow-reveal">02 / Music Archive · Angel El Fyah</div>

          <h1 class="music-hero-title music-hero-drop-title" aria-label="Music Archive">
            <span class="music-hero-line line-1 fire-word" aria-hidden="true">
              <span class="music-hero-letter" style="--i:0">M</span>
              <span class="music-hero-letter" style="--i:1">U</span>
              <span class="music-hero-letter" style="--i:2">S</span>
              <span class="music-hero-letter" style="--i:3">I</span>
              <span class="music-hero-letter" style="--i:4">C</span>
            </span>
            <span class="music-hero-line line-2 outline">ARCHIVE</span>
          </h1>

          <div class="music-hero-bottom">
            <p class="music-hero-copy wow-reveal">
              <strong>Reggae, Dancehall y Afrobeat</strong> hechos para sentirse fuerte.
              Recorre los lanzamientos de Angel El Fyah, desde la energía de <strong>Waina</strong>
              hasta el nuevo capítulo de <strong>Toda Una Vida</strong>.
            </p>

            <div class="music-hero-status wow-reveal">Nuevo single disponible</div>
          </div>
        </div>
      </div>
    </section>

    <!-- MARQUEE -->
    <div class="music-marquee" aria-hidden="true">
      <div class="music-marquee-track">
        <?php for($i=0;$i<2;$i++): ?>
          <div class="music-marquee-line">
            WAINA <span class="music-marquee-dot"></span>
            TODA UNA VIDA <span class="music-marquee-dot"></span>
            TÚ Y YO <span class="music-marquee-dot"></span>
            NO CRY <span class="music-marquee-dot"></span>
            MYKONOS <span class="music-marquee-dot"></span>
            LA LLAMA <span class="music-marquee-dot"></span>
            WAYOYO <span class="music-marquee-dot"></span>
            PARA AMBOS <span class="music-marquee-dot"></span>
          </div>
        <?php endfor; ?>
      </div>
    </div>

    <!-- FEATURED -->
    <section class="music-section music-featured">
      <div class="container">
        <div class="music-featured-head">
          <div>
            <div class="music-kicker wow-left">Nuevo lanzamiento</div>
            <h2 class="music-title split-title" data-split>
              AHORA <span class="outline">SONANDO</span>
            </h2>
          </div>
          <p class="wow-right">Una nueva página del universo FYAH. Intimidad, evolución y una energía distinta dentro del recorrido musical del artista.</p>
        </div>

        <article class="featured-record wow-reveal" id="toda-una-vida">
          <div class="featured-record-media wow-image">
            <div class="featured-badge">NUEVO ✨</div>
            <img
              src="<?= htmlspecialchars(fyahAsset('images/toda_una_vida.jpg'), ENT_QUOTES, 'UTF-8'); ?>"
              alt="Toda Una Vida - Angel El Fyah"
              onerror="this.onerror=null;this.src='images/ANGEL EL FYAH-BANNER.jpg';"
            >
          </div>

          <div class="featured-record-content">
            <div class="featured-number">Release 02 · Nuevo single</div>
            <h2 class="featured-name">TODA<br>UNA VIDA</h2>
            <p class="featured-text">
              Un nuevo capítulo dentro de la identidad musical de Angel El Fyah. Una canción que conecta experiencia, emoción, raíz caribeña y evolución artística.
            </p>
            <div class="featured-platform">Escúchalo en plataformas</div>
            <a href="<?= htmlspecialchars($todaUnaVidaUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="music-button">
              ▶ ESCUCHAR AHORA <span>↗</span>
            </a>
          </div>
        </article>
      </div>
    </section>

    <!-- CATALOG -->
    <section class="music-section music-catalog" id="discography">
      <div class="container">
        <div class="music-catalog-head">
          <div>
            <div class="music-kicker wow-left">Discografía oficial</div>
            <h2 class="music-title split-title" data-split>
              THE <span class="outline">RELEASES</span>
            </h2>
          </div>
          <div class="music-count wow-right"><strong>08</strong> lanzamientos</div>
        </div>

        <div class="release-grid">
          <?php foreach($releases as $index => $release): ?>
            <?php
              $num = str_pad((string)($index+1), 2, '0', STR_PAD_LEFT);
              $wide = ($index === 0 || $index === 7) ? ' feature-wide' : '';
            ?>
            <article class="release-card wow-reveal<?= $wide; ?>" data-tilt-card>
              <div class="release-media">
                <img
                  src="<?= htmlspecialchars($release['image'], ENT_QUOTES, 'UTF-8'); ?>"
                  alt="<?= htmlspecialchars($release['title'] . ' - Angel El Fyah', ENT_QUOTES, 'UTF-8'); ?>"
                  loading="lazy"
                  data-parallax-image
                  onerror="this.onerror=null;this.src='images/ANGEL EL FYAH-BANNER.jpg';"
                >
              </div>

              <?php if($release['badge'] !== ''): ?>
                <div class="release-badge <?= htmlspecialchars($release['badgeClass'], ENT_QUOTES, 'UTF-8'); ?>">
                  <?= htmlspecialchars($release['badge'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
              <?php else: ?>
                <div class="release-badge">Single</div>
              <?php endif; ?>

              <div class="release-platform">▶</div>

              <div class="release-info">
                <div>
                  <div class="release-index">Release <?= $num; ?></div>
                  <h3 class="release-name"><?= htmlspecialchars($release['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                  <div class="release-meta">Angel El Fyah · <?= htmlspecialchars($release['platform'], ENT_QUOTES, 'UTF-8'); ?></div>
                </div>

                <a
                  href="<?= htmlspecialchars($release['url'], ENT_QUOTES, 'UTF-8'); ?>"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="release-play"
                  aria-label="Escuchar <?= htmlspecialchars($release['title'], ENT_QUOTES, 'UTF-8'); ?>"
                >▶</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- SPOTIFY -->
    <section class="music-section music-spotify">
      <div class="container">
        <div class="spotify-head">
          <div class="music-kicker wow-reveal">Spotify</div>
          <h2 class="music-title split-title" data-split>KEEP <span class="outline">LISTENING</span></h2>
        </div>

        <div class="spotify-shell wow-reveal">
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
    </section>

    <!-- FINAL CTA -->
    <section class="music-final">
      <div class="music-final-bg" data-final-parallax aria-hidden="true"></div>
      <div class="container music-final-content">
        <div class="music-kicker wow-left">The journey continues</div>
        <h2 class="music-final-title split-title" data-split>
          LA HISTORIA<br>SIGUE <span>SONANDO.</span>
        </h2>
        <a href="<?= htmlspecialchars($spotifyArtist, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="music-button wow-reveal">
          SEGUIR EN SPOTIFY <span>↗</span>
        </a>
      </div>
    </section>

    <!-- MINI PLAYER -->
    <a href="https://www.youtube.com/watch?v=StzVPKPmcY0" target="_blank" rel="noopener noreferrer" class="music-mini" id="musicMini">
      <img src="images/waina.jpg" alt="Waina">
      <div>
        <small>Más escuchada 🔥</small>
        <strong>Waina · Angel El Fyah</strong>
      </div>
      <div class="music-mini-play">▶</div>
    </a>

    <?php if (is_file($whatsappPath)) { include $whatsappPath; } else { fyahMusicFallbackWhatsapp(); } ?>
    <?php if (is_file($footerPath)) { include $footerPath; } else { fyahMusicFallbackFooter(); } ?>

  </div>
</div>

<div id="unslate_co--overlayer"></div>
<div class="site-loader-wrap"><div class="site-loader"></div></div>

<script src="js/scripts-dist.js"></script>
<script src="js/main.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function(){

  /* =====================================================
     FALLBACK MENU
  ===================================================== */
  const menuToggle = document.getElementById('musicMenuToggle');
  const menuPanel = document.getElementById('musicMenuPanel');

  if(menuToggle && menuPanel){
    menuToggle.addEventListener('click', function(){
      const open = menuPanel.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    menuPanel.querySelectorAll('a').forEach(function(link){
      link.addEventListener('click', function(){
        menuPanel.classList.remove('open');
        menuToggle.setAttribute('aria-expanded','false');
      });
    });
  }

  /* =====================================================
     SPLIT TITLES
  ===================================================== */
  document.querySelectorAll('[data-split]').forEach(function(el){
    if (el.dataset.splitReady === '1') return;

    function splitNode(node){
      if(node.nodeType === Node.TEXT_NODE){
        const frag = document.createDocumentFragment();
        Array.from(node.textContent).forEach(function(char){
          const span = document.createElement('span');
          span.className = char === ' ' ? 'char space' : 'char';
          span.innerHTML = char === ' ' ? '&nbsp;' : char;
          frag.appendChild(span);
        });
        node.replaceWith(frag);
        return;
      }

      Array.from(node.childNodes).forEach(splitNode);
    }

    splitNode(el);
    el.dataset.splitReady = '1';

    el.querySelectorAll('.char').forEach(function(char,index){
      char.style.transitionDelay = Math.min(index * 32, 560) + 'ms';
    });
  });

  /* =====================================================
     INTERSECTION REVEAL
  ===================================================== */
  const animated = document.querySelectorAll('.wow-reveal,.wow-left,.wow-right,.wow-image,.split-title');

  if('IntersectionObserver' in window){
    const observer = new IntersectionObserver(function(entries,obs){
      entries.forEach(function(entry){
        if(entry.isIntersecting){
          entry.target.classList.add('visible');
          obs.unobserve(entry.target);
        }
      });
    },{threshold:.13,rootMargin:'0px 0px -35px 0px'});

    animated.forEach(function(el){observer.observe(el);});
  }else{
    animated.forEach(function(el){el.classList.add('visible');});
  }

  /* HERO immediate */
  setTimeout(function(){
    document.querySelectorAll('.music-hero .wow-reveal,.music-hero .split-title').forEach(function(el){
      el.classList.add('visible');
    });
  },160);

  /* =====================================================
     PARALLAX
  ===================================================== */
  const heroBg = document.getElementById('musicHeroBg');
  const parallaxImages = document.querySelectorAll('[data-parallax-image]');
  const finalBg = document.querySelector('[data-final-parallax]');

  function updateParallax(){
    const scrollY = window.scrollY || window.pageYOffset;

    if(heroBg && window.innerWidth > 991){
      const y = Math.min(scrollY * .07, 65);
      heroBg.style.transform = 'translate3d(0,' + y + 'px,0) scale(1.035)';
    }

    parallaxImages.forEach(function(img){
      const card = img.closest('.release-card');
      if(!card) return;
      const rect = card.getBoundingClientRect();
      if(rect.bottom < 0 || rect.top > window.innerHeight) return;
      const center = rect.top + rect.height / 2;
      const offset = (center - window.innerHeight / 2) / window.innerHeight;
      img.style.transform = 'translate3d(0,' + (offset * -24) + 'px,0) scale(1.08)';
    });

    if(finalBg){
      const rect = finalBg.parentElement.getBoundingClientRect();
      if(rect.bottom > 0 && rect.top < window.innerHeight){
        const offset = (rect.top / window.innerHeight) * 30;
        finalBg.style.transform = 'translate3d(0,' + offset + 'px,0) scale(1.04)';
      }
    }
  }

  updateParallax();
  window.addEventListener('scroll', updateParallax, {passive:true});

  /* =====================================================
     CARD TILT - DESKTOP ONLY
  ===================================================== */
  if(window.matchMedia('(pointer:fine)').matches){
    document.querySelectorAll('[data-tilt-card]').forEach(function(card){
      card.addEventListener('mousemove', function(e){
        const rect = card.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - .5;
        const y = (e.clientY - rect.top) / rect.height - .5;
        card.style.transform = 'perspective(900px) rotateX(' + (-y * 4) + 'deg) rotateY(' + (x * 5) + 'deg) translateY(-6px)';
      });

      card.addEventListener('mouseleave', function(){
        card.style.transform = '';
      });
    });
  }

  /* =====================================================
     MINI PLAYER
  ===================================================== */
  const mini = document.getElementById('musicMini');
  function miniState(){
    if(!mini) return;
    mini.classList.toggle('visible', window.scrollY > window.innerHeight * .72);
  }
  miniState();
  window.addEventListener('scroll', miniState, {passive:true});

  /* =====================================================
     POINTER GLOW
  ===================================================== */
  const pointer = document.getElementById('musicPointer');
  if(pointer && window.matchMedia('(pointer:fine)').matches){
    document.addEventListener('mousemove', function(e){
      pointer.style.left = e.clientX + 'px';
      pointer.style.top = e.clientY + 'px';
      pointer.style.opacity = '1';
    });
    document.addEventListener('mouseleave', function(){pointer.style.opacity='0';});
  }

});
</script>

</body>
</html>
