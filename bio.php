<?php
declare(strict_types=1);

/* =========================================================
   ANGEL EL FYAH
   BIOGRAFÍA OFICIAL
   MISMO LENGUAJE VISUAL DEL INDEX
========================================================= */

function bioAsset(array $candidates): string
{
    foreach ($candidates as $candidate) {
        if (is_file(__DIR__ . '/' . $candidate)) {
            return $candidate;
        }
    }

    return $candidates[0] ?? '';
}

$bioHeroImage = bioAsset([
    'images/fyah-bio-fire.jpg',
    'images/1B2A7503.jpg',
    'images/ANGEL EL FYAH-BANNER.jpg'
]);

$livePhoto1 = bioAsset([
    'images/1B2A7817.jpg',
    'images/ANGEL EL FYAH-BANNER.jpg'
]);

$livePhoto2 = bioAsset([
    'images/1B2A7884(2).jpg',
    'images/ANGEL EL FYAH-BANNER.jpg'
]);

$livePhoto3 = bioAsset([
    'images/1B2A7481.jpg',
    'images/ANGEL EL FYAH-BANNER.jpg'
]);

$livePhoto4 = bioAsset([
    'images/1B2A7711(1).jpg',
    'images/ANGEL EL FYAH-BANNER.jpg'
]);

$headPath     = __DIR__ . '/include/head.php';
$menuPath     = __DIR__ . '/include/menu.php';
$whatsappPath = __DIR__ . '/include/whatsapp.php';
$footerPath   = __DIR__ . '/include/footer.php';

require $headPath;


/* =========================================================
   FALLBACK MENU
========================================================= */

function renderBioFallbackMenu(): void
{
?>
<nav class="bio-fallback-nav" id="bioFallbackNav">
    <div class="container">
        <div class="bio-fallback-inner">

            <a href="index.php" class="bio-fallback-brand" aria-label="Angel El Fyah">
                <img
                    src="images/8(1).png"
                    alt="Angel El Fyah"
                    onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex';"
                >
                <span>ANGEL EL FYAH</span>
            </a>

            <button
                class="bio-fallback-toggle"
                type="button"
                id="bioMenuToggle"
                aria-label="Abrir menú"
                aria-expanded="false"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="bio-fallback-links" id="bioMenuPanel">
                <a href="index.php">HOME</a>
                <a href="lanzamiento.php">LANZAMIENTOS</a>
                <a href="bio.php" class="active">BIOGRAFÍA</a>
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


/* =========================================================
   FALLBACK WHATSAPP
========================================================= */

function renderBioFallbackWhatsapp(): void
{
?>
<a
    href="https://wa.me/?text=Hola%20Angel,%20vi%20tu%20web%20y%20quiero%20m%C3%A1s%20informaci%C3%B3n"
    target="_blank"
    rel="noopener noreferrer"
    class="bio-fallback-whatsapp"
    aria-label="WhatsApp"
>
    <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M20.52 3.48A11.77 11.77 0 0 0 12.08 0C5.53 0 .2 5.33.2 11.88c0 2.1.55 4.15 1.6 5.95L.1 24l6.33-1.66a11.88 11.88 0 0 0 5.65 1.44h.01c6.54 0 11.87-5.33 11.87-11.88 0-3.17-1.22-6.15-3.44-8.42ZM12.09 21.77h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.22-3.76.99 1-3.66-.24-.38a9.87 9.87 0 0 1-1.52-5.24c0-5.46 4.45-9.9 9.92-9.9a9.84 9.84 0 0 1 7.02 2.91 9.86 9.86 0 0 1 2.9 7.01c0 5.47-4.45 9.87-9.92 9.87Z"/>
    </svg>
</a>
<?php
}


/* =========================================================
   FALLBACK FOOTER
========================================================= */

function renderBioFallbackFooter(): void
{
?>
<footer class="bio-fallback-footer">
    <div class="container">

        <div class="bio-fallback-footer-main">

            <div>
                <span>ANGEL EL FYAH</span>
                <p>Reggae · Dancehall · Afrobeat</p>
            </div>

            <div class="bio-fallback-footer-links">
                <a href="https://www.instagram.com/angelelfyah/" target="_blank" rel="noopener noreferrer">Instagram</a>
                <a href="https://open.spotify.com/artist/1Ns1QJYhsTi3kKHr2v6Apy" target="_blank" rel="noopener noreferrer">Spotify</a>
                <a href="https://www.youtube.com/@AngelElFyah" target="_blank" rel="noopener noreferrer">YouTube</a>
            </div>

        </div>

        <div class="bio-fallback-credit">
            Creado con amor <b>♥</b> por
            <a href="https://spidersoftware.co/" target="_blank" rel="noopener noreferrer">
                SpiderSoftware S.A.S.
            </a>
            · Medellín, Colombia
        </div>

    </div>
</footer>
<?php
}
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Manrope:wght@300;400;500;600;700;800&display=swap');

/* =========================================================
   BIOGRAPHY / FYAH AFTER DARK
========================================================= */

:root{
    --bio-bg:#070707;
    --bio-soft:#0d0d0d;
    --bio-white:#ffffff;
    --bio-text:#f5f1ea;
    --bio-muted:#97928b;
    --bio-line:rgba(255,255,255,.10);
    --bio-acid:#d8ff3e;
    --bio-fire:#ff5a1f;
    --bio-ease:cubic-bezier(.2,.78,.2,1);
}

html{
    background:var(--bio-bg);
    scroll-behavior:smooth;
}

body{
    margin:0;
    background:var(--bio-bg) !important;
    color:var(--bio-text);
    font-family:'Manrope',Arial,sans-serif;
    overflow-x:hidden;
    -webkit-font-smoothing:antialiased;
}

body::before{
    content:"";
    position:fixed;
    inset:0;
    z-index:999999;
    pointer-events:none;
    opacity:.02;
    background-image:radial-gradient(circle,#fff 0 1px,transparent 1px);
    background-size:22px 22px;
}

::selection{
    background:var(--bio-acid);
    color:#050505;
}

a{
    text-decoration:none !important;
}

.unslate_co--site-wrap,
.unslate_co--site-inner{
    background:var(--bio-bg) !important;
}

.lines-wrap{
    display:none !important;
}


/* =========================================================
   FALLBACK NAV
========================================================= */

.bio-fallback-nav{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    z-index:9990;
    background:rgba(5,5,5,.72);
    border-bottom:1px solid rgba(255,255,255,.08);
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
}

.bio-fallback-inner{
    min-height:82px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:28px;
}

.bio-fallback-brand{
    display:flex;
    align-items:center;
    color:#fff !important;
    font-weight:900;
    letter-spacing:1.4px;
}

.bio-fallback-brand img{
    height:58px;
    width:auto;
}

.bio-fallback-brand span{
    display:none;
}

.bio-fallback-links{
    display:flex;
    align-items:center;
    gap:24px;
}

.bio-fallback-links a{
    position:relative;
    color:rgba(255,255,255,.84) !important;
    font-size:11px;
    font-weight:800;
    letter-spacing:1.25px;
    text-transform:uppercase;
}

.bio-fallback-links a::after{
    content:"";
    position:absolute;
    left:0;
    bottom:-8px;
    width:0;
    height:2px;
    background:linear-gradient(90deg,var(--bio-acid),var(--bio-fire));
    transition:width .3s ease;
}

.bio-fallback-links a:hover::after,
.bio-fallback-links a.active::after{
    width:100%;
}

.bio-fallback-toggle{
    display:none;
}


/* =========================================================
   HERO
========================================================= */

.bio-hero{
    position:relative;
    min-height:100vh;
    min-height:100svh;
    display:flex;
    align-items:flex-end;
    overflow:hidden;
    background:#050505;
}

.bio-hero-background{
    position:absolute;
    inset:0;
    background:
        radial-gradient(circle at 70% 42%,rgba(255,90,31,.14),transparent 29%),
        radial-gradient(circle at 15% 10%,rgba(216,255,62,.04),transparent 20%),
        #080808;
}

.bio-hero-logo{
    position:absolute;
    z-index:1;
    right:4%;
    top:7%;
    width:min(47vw,650px);
    opacity:.065;
    filter:drop-shadow(0 0 45px rgba(255,90,31,.25));
    animation:
        bioLogoDrop 1.45s cubic-bezier(.18,.95,.25,1) forwards,
        bioLogoFloat 6s ease-in-out 1.6s infinite;
}

@keyframes bioLogoDrop{
    0%{
        transform:translateY(-270px) rotate(-10deg) scale(.72);
        opacity:0;
    }
    70%{
        transform:translateY(18px) rotate(1deg) scale(1.02);
        opacity:.075;
    }
    100%{
        transform:translateY(0) rotate(0) scale(1);
        opacity:.065;
    }
}

@keyframes bioLogoFloat{
    50%{
        transform:translateY(-14px);
    }
}

.bio-hero-inner{
    position:relative;
    z-index:4;
    width:100%;
    padding:145px 0 65px;
}

.bio-hero-grid{
    display:grid;
    grid-template-columns:1.05fr .95fr;
    align-items:end;
    gap:75px;
}

.bio-kicker{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:21px;
    color:var(--bio-acid);
    font-size:9px;
    font-weight:900;
    letter-spacing:3px;
    text-transform:uppercase;
}

.bio-kicker::before{
    content:"";
    width:38px;
    height:1px;
    background:var(--bio-acid);
}


/* =========================================================
   HERO TITLE - MISMO EFECTO INDEX
========================================================= */

.bio-hero-title{
    margin:0;
    color:#fff;
    font-family:'Bebas Neue',sans-serif;
    font-size:clamp(92px,13vw,190px);
    font-weight:400;
    line-height:.69;
    letter-spacing:-3px;
    text-transform:uppercase;
}

.bio-hero-word{
    display:block;
    white-space:nowrap;
}

.bio-hero-char{
    position:relative;
    display:inline-block;
    opacity:0;
    transform:translateY(-190px) rotate(var(--char-rotate,-5deg)) scale(.84);
    filter:blur(11px);
    animation:bioHeroCharDrop 1.05s var(--bio-ease) forwards;
    animation-delay:var(--char-delay,0s);
    transform-origin:center bottom;
}

@keyframes bioHeroCharDrop{
    0%{
        opacity:0;
        transform:translateY(-190px) rotate(var(--char-rotate,-5deg)) scale(.84);
        filter:blur(12px);
    }
    58%{
        opacity:1;
        transform:translateY(20px) rotate(1.8deg) scale(1.045);
        filter:blur(0);
    }
    76%{
        transform:translateY(-7px) rotate(-.8deg) scale(.99);
    }
    100%{
        opacity:1;
        transform:translateY(0) rotate(0) scale(1);
        filter:blur(0);
    }
}

.bio-hero-word.fire .bio-hero-char{
    color:#fff9ee;
    text-shadow:
        0 0 10px rgba(255,171,98,.55),
        0 0 28px rgba(255,90,31,.42),
        0 0 58px rgba(255,90,31,.18);
    animation-name:bioHeroCharDrop,bioFireFlicker;
    animation-duration:1.05s,2.4s;
    animation-timing-function:var(--bio-ease),ease-in-out;
    animation-fill-mode:forwards;
    animation-iteration-count:1,infinite;
    animation-delay:var(--char-delay,0s),calc(var(--char-delay,0s) + 1.1s);
}

@keyframes bioFireFlicker{
    0%,100%{
        text-shadow:
            0 0 9px rgba(255,160,80,.46),
            0 0 20px rgba(255,90,31,.35),
            0 0 42px rgba(255,90,31,.16);
    }
    50%{
        text-shadow:
            0 0 14px rgba(255,187,112,.82),
            0 0 33px rgba(255,90,31,.58),
            0 0 65px rgba(255,90,31,.27);
    }
}

.bio-hero-word.outline .bio-hero-char{
    color:transparent;
    -webkit-text-stroke:1.5px rgba(255,255,255,.75);
    text-shadow:0 0 26px rgba(255,90,31,.16);
}


/* =========================================================
   HERO TEXT - HOJA / PAGE REVEAL
========================================================= */

.bio-hero-sheet{
    position:relative;
    max-width:630px;
    margin-top:35px;
    overflow:hidden;
    padding:20px 22px 20px 27px;
    border-left:2px solid var(--bio-acid);
    background:linear-gradient(90deg,rgba(255,255,255,.035),transparent);
    clip-path:inset(0 100% 0 0);
    opacity:0;
    transform:translateY(26px);
    animation:bioHeroSheet 1.05s var(--bio-ease) 1.25s forwards;
}

.bio-hero-sheet::after{
    content:"";
    position:absolute;
    top:0;
    bottom:0;
    left:-18%;
    width:18%;
    background:linear-gradient(90deg,transparent,rgba(216,255,62,.42),transparent);
    filter:blur(7px);
    animation:bioSheetSweep 1.3s ease 1.4s forwards;
}

@keyframes bioHeroSheet{
    to{
        opacity:1;
        transform:translateY(0);
        clip-path:inset(0);
    }
}

@keyframes bioSheetSweep{
    to{
        left:118%;
    }
}

.bio-hero-intro{
    margin:0;
    color:rgba(255,255,255,.70);
    font-size:15px;
    line-height:1.85;
}

.bio-hero-intro strong{
    color:#fff;
}

.bio-hero-genres{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:8px 20px;
    margin-top:24px;
}

.bio-genre-pill{
    display:flex;
    align-items:center;
    gap:7px;
    color:rgba(255,255,255,.55);
    font-size:8px;
    font-weight:900;
    letter-spacing:1.5px;
    text-transform:uppercase;
    opacity:0;
    transform:translateY(16px);
    animation:bioGenreUp .6s var(--bio-ease) forwards;
    animation-delay:var(--genre-delay,1.7s);
}

.bio-genre-pill::before{
    content:"";
    width:5px;
    height:5px;
    border-radius:50%;
    background:var(--bio-fire);
}

@keyframes bioGenreUp{
    to{
        opacity:1;
        transform:translateY(0);
    }
}


/* =========================================================
   HERO PHOTO
========================================================= */

.bio-hero-photo{
    position:relative;
    overflow:hidden;
    min-height:650px;
    border-radius:26px 26px 160px 26px;
    border:1px solid rgba(255,255,255,.10);
    background:#111;
    clip-path:inset(100% 0 0 0 round 26px);
    animation:bioPhotoOpen 1.25s var(--bio-ease) .48s forwards;
}

@keyframes bioPhotoOpen{
    to{
        clip-path:inset(0 round 26px);
    }
}

.bio-hero-photo img{
    position:absolute;
    inset:-8% 0;
    width:100%;
    height:116%;
    object-fit:cover;
    transition:transform .15s linear;
}

.bio-hero-photo::before{
    content:"";
    position:absolute;
    z-index:2;
    inset:0;
    background:linear-gradient(0deg,rgba(0,0,0,.72),transparent 48%);
}

.bio-hero-photo::after{
    content:"";
    position:absolute;
    z-index:3;
    top:-20%;
    left:-42%;
    width:34%;
    height:140%;
    background:linear-gradient(90deg,transparent,rgba(216,255,62,.23),transparent);
    transform:skewX(-15deg);
    animation:bioPhotoLight 4.7s ease-in-out 1.45s infinite;
}

@keyframes bioPhotoLight{
    0%,45%{
        left:-50%;
        opacity:0;
    }
    60%{
        opacity:.75;
    }
    100%{
        left:130%;
        opacity:0;
    }
}

.bio-photo-label{
    position:absolute;
    z-index:5;
    left:25px;
    bottom:23px;
}

.bio-photo-label small{
    display:block;
    margin-bottom:7px;
    color:var(--bio-acid);
    font-size:8px;
    font-weight:900;
    letter-spacing:2px;
    text-transform:uppercase;
}

.bio-photo-label strong{
    color:#fff;
    font-family:'Bebas Neue',sans-serif;
    font-size:40px;
    font-weight:400;
    line-height:.9;
}


/* =========================================================
   MARQUEE
========================================================= */

.bio-marquee{
    position:relative;
    z-index:5;
    overflow:hidden;
    padding:16px 0;
    background:var(--bio-acid);
    color:#050505;
    transform:rotate(-.6deg) scale(1.02);
}

.bio-marquee-track{
    display:flex;
    width:max-content;
    animation:bioMarquee 28s linear infinite;
}

.bio-marquee-content{
    display:flex;
    align-items:center;
    gap:24px;
    padding-right:24px;
    font-family:'Bebas Neue',sans-serif;
    font-size:24px;
    white-space:nowrap;
}

.bio-marquee-dot{
    width:7px;
    height:7px;
    border-radius:50%;
    background:#050505;
}

@keyframes bioMarquee{
    to{
        transform:translateX(-50%);
    }
}


/* =========================================================
   STORY
========================================================= */

.bio-story{
    position:relative;
    overflow:hidden;
    padding:120px 0;
    background:#080808;
}

.bio-story-grid{
    display:grid;
    grid-template-columns:.75fr 1.25fr;
    gap:90px;
    align-items:start;
}

.bio-section-number{
    color:var(--bio-fire);
    font-size:9px;
    font-weight:900;
    letter-spacing:2px;
}

.bio-section-title{
    margin:18px 0 0;
    color:#fff;
    font-family:'Bebas Neue',sans-serif;
    font-size:clamp(72px,9vw,135px);
    font-weight:400;
    line-height:.78;
    text-transform:uppercase;
}

.bio-section-title .outline{
    color:transparent;
    -webkit-text-stroke:1px rgba(255,255,255,.42);
}


/* =========================================================
   TITLES ON SCROLL - CAÍDA LETRA POR LETRA
========================================================= */

.bio-scroll-char{
    display:inline-block;
    opacity:0;
    transform:translateY(-120px) rotate(var(--scroll-rotate,-4deg)) scale(.90);
    filter:blur(8px);
    transition:
        opacity .62s ease,
        transform .85s var(--bio-ease),
        filter .75s ease;
    transition-delay:var(--scroll-delay,0s);
}

.bio-split-title.visible .bio-scroll-char{
    opacity:1;
    transform:translateY(0) rotate(0) scale(1);
    filter:blur(0);
}


/* =========================================================
   TEXT SHEETS ON SCROLL
========================================================= */

.bio-story-copy{
    position:relative;
}

.bio-page-reveal{
    position:relative;
    overflow:hidden;
    padding:22px 24px 22px 29px;
    margin-bottom:30px;
    opacity:0;
    transform:translateY(40px);
    clip-path:inset(0 100% 0 0);
    background:linear-gradient(90deg,rgba(255,255,255,.025),transparent);
    transition:
        clip-path 1.1s var(--bio-ease),
        opacity .75s ease,
        transform .9s var(--bio-ease);
}

.bio-page-reveal::before{
    content:"";
    position:absolute;
    left:0;
    top:0;
    width:2px;
    height:100%;
    background:linear-gradient(to bottom,var(--bio-acid),var(--bio-fire));
    box-shadow:0 0 20px rgba(216,255,62,.25);
}

.bio-page-reveal::after{
    content:"";
    position:absolute;
    top:0;
    bottom:0;
    left:-22%;
    width:16%;
    background:linear-gradient(90deg,transparent,rgba(216,255,62,.30),transparent);
    filter:blur(7px);
    opacity:0;
}

.bio-page-reveal.visible{
    opacity:1;
    transform:translateY(0);
    clip-path:inset(0);
}

.bio-page-reveal.visible::after{
    animation:bioPageSweep 1.25s ease .15s forwards;
}

@keyframes bioPageSweep{
    0%{
        left:-22%;
        opacity:0;
    }
    30%{
        opacity:.8;
    }
    100%{
        left:120%;
        opacity:0;
    }
}

.bio-page-reveal p{
    margin:0;
    color:#d9d5ce;
    font-size:clamp(18px,2vw,28px);
    font-weight:400;
    line-height:1.6;
}

.bio-page-reveal strong{
    color:#fff;
    font-weight:800;
}

.bio-page-reveal em{
    color:var(--bio-acid);
    font-style:normal;
}


/* =========================================================
   MANIFESTO
========================================================= */

.bio-manifesto{
    position:relative;
    overflow:hidden;
    padding:105px 0;
    background:var(--bio-fire);
}

.bio-manifesto::before{
    content:"FYAH";
    position:absolute;
    right:-30px;
    bottom:-110px;
    color:rgba(0,0,0,.07);
    font-family:'Bebas Neue',sans-serif;
    font-size:330px;
    line-height:1;
}

.bio-manifesto-content{
    position:relative;
    z-index:2;
}

.bio-manifesto small{
    display:block;
    margin-bottom:20px;
    color:rgba(0,0,0,.60);
    font-size:9px;
    font-weight:900;
    letter-spacing:3px;
    text-transform:uppercase;
}

.bio-manifesto h2{
    max-width:1150px;
    margin:0;
    color:#fff;
    font-family:'Bebas Neue',sans-serif;
    font-size:clamp(75px,10vw,145px);
    font-weight:400;
    line-height:.78;
    text-transform:uppercase;
}

.bio-manifesto h2 .accent{
    color:var(--bio-acid);
}


/* =========================================================
   TIMELINE
========================================================= */

.bio-timeline{
    padding:115px 0;
    background:#0a0a0a;
}

.bio-timeline-head{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:50px;
    margin-bottom:55px;
}

.bio-timeline-copy{
    max-width:420px;
    margin:0;
    color:var(--bio-muted);
    font-size:13px;
    line-height:1.8;
}

.bio-timeline-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    border-top:1px solid var(--bio-line);
    border-bottom:1px solid var(--bio-line);
}

.bio-timeline-item{
    position:relative;
    min-height:290px;
    padding:32px 28px;
    border-right:1px solid var(--bio-line);
    overflow:hidden;
    opacity:0;
    transform:translateY(70px) scale(.95);
    transition:
        opacity .8s ease,
        transform .9s var(--bio-ease),
        background .35s ease;
}

.bio-timeline-item:last-child{
    border-right:0;
}

.bio-timeline-item.visible{
    opacity:1;
    transform:translateY(0) scale(1);
}

.bio-timeline-item:hover{
    background:rgba(255,255,255,.025);
    transform:translateY(-6px) scale(1);
}

.bio-timeline-index{
    color:var(--bio-acid);
    font-size:8px;
    font-weight:900;
    letter-spacing:2px;
}

.bio-timeline-item h3{
    margin:65px 0 13px;
    color:#fff;
    font-family:'Bebas Neue',sans-serif;
    font-size:43px;
    font-weight:400;
    line-height:.88;
    text-transform:uppercase;
}

.bio-timeline-item p{
    margin:0;
    color:#817d77;
    font-size:11px;
    line-height:1.7;
}


/* =========================================================
   LIVE ARCHIVE
========================================================= */

.bio-live{
    padding:110px 0;
    background:#070707;
}

.bio-live-head{
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    gap:50px;
    margin-bottom:50px;
}

.bio-live-copy{
    max-width:440px;
    margin:0;
    color:var(--bio-muted);
    font-size:13px;
    line-height:1.8;
}

.bio-live-grid{
    display:grid;
    grid-template-columns:1.25fr .75fr .75fr;
    grid-template-rows:330px 330px;
    gap:18px;
}

.bio-live-card{
    position:relative;
    overflow:hidden;
    border-radius:22px;
    background:#111;
    opacity:0;
    transform:translateY(80px) scale(.93);
    clip-path:inset(15% 8% 15% 8% round 22px);
    transition:
        opacity .8s ease,
        transform 1s var(--bio-ease),
        clip-path 1s var(--bio-ease);
}

.bio-live-card:nth-child(even){
    transform:translateX(90px) scale(.93);
}

.bio-live-card:nth-child(odd){
    transform:translateX(-90px) scale(.93);
}

.bio-live-card.visible{
    opacity:1;
    transform:translate3d(0,0,0) scale(1);
    clip-path:inset(0 round 22px);
}

.bio-live-card:first-child{
    grid-row:span 2;
}

.bio-live-card:nth-child(4){
    grid-column:2 / 4;
}

.bio-live-card img{
    position:absolute;
    inset:-8% 0;
    width:100%;
    height:116%;
    object-fit:cover;
    transition:
        transform .15s linear,
        filter .5s ease;
}

.bio-live-card:hover img{
    filter:saturate(1.15) contrast(1.06);
}

.bio-live-card::before{
    content:"";
    position:absolute;
    z-index:2;
    inset:0;
    background:linear-gradient(0deg,rgba(0,0,0,.82),transparent 50%);
}

.bio-live-card::after{
    content:"";
    position:absolute;
    z-index:3;
    top:0;
    left:-60%;
    width:35%;
    height:100%;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.11),transparent);
    transform:skewX(-16deg);
    transition:left .8s ease;
}

.bio-live-card:hover::after{
    left:130%;
}

.bio-live-label{
    position:absolute;
    z-index:4;
    left:22px;
    bottom:20px;
}

.bio-live-label small{
    display:block;
    color:var(--bio-acid);
    font-size:7px;
    font-weight:900;
    letter-spacing:2px;
    text-transform:uppercase;
}

.bio-live-label strong{
    display:block;
    margin-top:5px;
    color:#fff;
    font-family:'Bebas Neue',sans-serif;
    font-size:33px;
    font-weight:400;
}


/* =========================================================
   MUSIC
========================================================= */

.bio-music{
    padding:105px 0;
    background:
        radial-gradient(circle at 50% 100%,rgba(30,215,96,.08),transparent 40%),
        #080808;
}

.bio-music-grid{
    display:grid;
    grid-template-columns:.8fr 1.2fr;
    gap:70px;
    align-items:center;
}

.bio-music-copy p{
    max-width:400px;
    color:var(--bio-muted);
    font-size:13px;
    line-height:1.8;
}

.bio-spotify-card{
    padding:11px;
    border:1px solid rgba(255,255,255,.10);
    border-radius:25px;
    background:rgba(255,255,255,.035);
    opacity:0;
    transform:translateY(70px) scale(.95);
    transition:
        opacity .85s ease,
        transform 1s var(--bio-ease);
}

.bio-spotify-card.visible{
    opacity:1;
    transform:translateY(0) scale(1);
}

.bio-spotify-card iframe{
    display:block;
    width:100%;
    border:0;
    border-radius:18px;
}


/* =========================================================
   BUTTONS
========================================================= */

.bio-actions{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
    margin-top:28px;
}

.bio-btn{
    min-height:54px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:12px;
    padding:0 24px;
    border-radius:100px;
    font-size:9px;
    font-weight:900;
    letter-spacing:1.3px;
    text-transform:uppercase;
    transition:.3s ease;
}

.bio-btn-primary{
    color:#050505 !important;
    background:var(--bio-acid);
}

.bio-btn-primary:hover{
    color:#050505 !important;
    transform:translateY(-4px);
    box-shadow:0 15px 40px rgba(216,255,62,.14);
}

.bio-btn-outline{
    color:#fff !important;
    border:1px solid rgba(255,255,255,.20);
    background:rgba(255,255,255,.035);
}

.bio-btn-outline:hover{
    color:#050505 !important;
    background:#fff;
    transform:translateY(-4px);
}


/* =========================================================
   GENERIC REVEAL
========================================================= */

.bio-reveal{
    opacity:0;
    transform:translateY(48px);
    transition:
        opacity .8s ease,
        transform .9s var(--bio-ease);
}

.bio-reveal.visible{
    opacity:1;
    transform:translateY(0);
}


/* =========================================================
   FALLBACK WHATSAPP / FOOTER
========================================================= */

.bio-fallback-whatsapp{
    position:fixed;
    right:20px;
    bottom:20px;
    z-index:9990;
    width:60px;
    height:60px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    background:#25d366;
    box-shadow:0 15px 40px rgba(37,211,102,.34);
}

.bio-fallback-whatsapp svg{
    width:28px;
    height:28px;
    fill:#fff;
}

.bio-fallback-footer{
    padding:65px 0 25px;
    background:#050505;
    border-top:1px solid var(--bio-line);
}

.bio-fallback-footer-main{
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    gap:30px;
}

.bio-fallback-footer-main span{
    color:#fff;
    font-family:'Bebas Neue',sans-serif;
    font-size:55px;
}

.bio-fallback-footer-main p{
    margin:3px 0 0;
    color:var(--bio-muted);
}

.bio-fallback-footer-links{
    display:flex;
    gap:16px;
    flex-wrap:wrap;
}

.bio-fallback-footer-links a{
    color:#fff !important;
    font-size:10px;
    font-weight:800;
    text-transform:uppercase;
}

.bio-fallback-credit{
    margin-top:25px;
    padding-top:18px;
    border-top:1px solid var(--bio-line);
    color:#77736d;
    font-size:10px;
}

.bio-fallback-credit b{
    color:var(--bio-fire);
}

.bio-fallback-credit a{
    color:#fff !important;
}


/* =========================================================
   TABLET
========================================================= */

@media(max-width:991.98px){

    .bio-hero-grid,
    .bio-story-grid,
    .bio-music-grid{
        grid-template-columns:1fr;
    }

    .bio-hero-grid{
        gap:45px;
    }

    .bio-hero-photo{
        min-height:550px;
    }

    .bio-story-grid{
        gap:45px;
    }

    .bio-timeline-grid{
        grid-template-columns:1fr 1fr;
    }

    .bio-timeline-item:nth-child(2){
        border-right:0;
    }

    .bio-timeline-item{
        border-bottom:1px solid var(--bio-line);
    }

    .bio-live-grid{
        grid-template-columns:1fr 1fr;
        grid-template-rows:400px 350px;
    }

    .bio-live-card:first-child{
        grid-row:auto;
    }

    .bio-live-card:nth-child(4){
        grid-column:1 / 3;
    }

    .bio-fallback-toggle{
        width:46px;
        height:46px;
        display:flex;
        align-items:center;
        justify-content:center;
        flex-direction:column;
        gap:5px;
        border:1px solid rgba(255,255,255,.12);
        border-radius:13px;
        background:rgba(255,255,255,.04);
    }

    .bio-fallback-toggle span{
        width:20px;
        height:2px;
        display:block;
        background:#fff;
    }

    .bio-fallback-links{
        position:fixed;
        top:82px;
        left:16px;
        right:16px;
        padding:22px;
        align-items:flex-start;
        flex-direction:column;
        background:rgba(6,6,6,.97);
        border:1px solid rgba(255,255,255,.10);
        border-radius:20px;
        opacity:0;
        visibility:hidden;
        transform:translateY(-12px);
        transition:.3s ease;
    }

    .bio-fallback-links.open{
        opacity:1;
        visibility:visible;
        transform:translateY(0);
    }
}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width:767.98px){

    .container{
        padding-left:20px !important;
        padding-right:20px !important;
    }

    .bio-hero{
        min-height:auto;
    }

    .bio-hero-inner{
        padding:118px 0 55px;
    }

    .bio-hero-title{
        font-size:clamp(76px,24vw,112px);
        line-height:.72;
        letter-spacing:-1px;
    }

    .bio-hero-logo{
        width:245px;
        top:86px;
        right:-48px;
    }

    .bio-hero-sheet{
        padding:17px 17px 17px 20px;
    }

    .bio-hero-intro{
        font-size:13px;
    }

    .bio-hero-photo{
        min-height:455px;
        border-radius:20px 20px 90px 20px;
    }

    .bio-story{
        padding:75px 0;
    }

    .bio-section-title{
        font-size:clamp(60px,20vw,88px);
    }

    .bio-page-reveal{
        padding:18px 15px 18px 20px;
    }

    .bio-page-reveal p{
        font-size:18px;
        line-height:1.7;
    }

    .bio-manifesto{
        padding:70px 0;
    }

    .bio-manifesto h2{
        font-size:clamp(64px,20vw,95px);
    }

    .bio-timeline{
        padding:75px 0;
    }

    .bio-timeline-head,
    .bio-live-head{
        display:block;
    }

    .bio-timeline-copy,
    .bio-live-copy{
        margin-top:22px;
    }

    .bio-timeline-grid{
        grid-template-columns:1fr;
    }

    .bio-timeline-item,
    .bio-timeline-item:nth-child(2){
        border-right:0;
    }

    .bio-timeline-item{
        min-height:230px;
    }

    .bio-timeline-item h3{
        margin-top:45px;
    }

    .bio-live{
        padding:75px 0;
    }

    .bio-live-grid{
        display:grid;
        grid-template-columns:1fr;
        grid-template-rows:none;
    }

    .bio-live-card,
    .bio-live-card:nth-child(4){
        grid-column:auto;
        min-height:420px;
        transform:translateY(60px) scale(.94);
    }

    .bio-live-card.visible{
        transform:translateY(0) scale(1);
    }

    .bio-music{
        padding:75px 0;
    }

    .bio-actions{
        display:grid;
    }

    .bio-btn{
        width:100%;
    }

    .bio-fallback-footer-main{
        display:block;
    }

    .bio-fallback-footer-links{
        margin-top:25px;
    }
}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media(prefers-reduced-motion:reduce){

    *,
    *::before,
    *::after{
        animation:none !important;
        transition:none !important;
    }

    .bio-reveal,
    .bio-live-card,
    .bio-page-reveal,
    .bio-timeline-item,
    .bio-spotify-card,
    .bio-scroll-char,
    .bio-hero-char{
        opacity:1 !important;
        transform:none !important;
        clip-path:none !important;
        filter:none !important;
    }
}
</style>


<body
    data-spy="scroll"
    data-target=".site-nav-target"
    data-offset="200"
>

<div class="unslate_co--site-wrap">
<div class="unslate_co--site-inner">


<!-- ========================================================
     MENU
======================================================== -->

<?php
if (is_file($menuPath)) {
    include $menuPath;
} else {
    renderBioFallbackMenu();
}
?>


<!-- ========================================================
     HERO
======================================================== -->

<section class="bio-hero">

    <div class="bio-hero-background"></div>

    <img
        src="images/8(1).png"
        class="bio-hero-logo"
        alt=""
        aria-hidden="true"
    >

    <div class="bio-hero-inner">

        <div class="container">

            <div class="bio-hero-grid">


                <!-- COPY -->

                <div>

                    <div class="bio-kicker">
                        Biography · Barcelona · Colombia
                    </div>


                    <h1 class="bio-hero-title" aria-label="Angel El Fyah">

                        <span class="bio-hero-word fire">
                            <span class="bio-hero-char" style="--char-delay:.02s;--char-rotate:-7deg;">A</span>
                            <span class="bio-hero-char" style="--char-delay:.08s;--char-rotate:5deg;">N</span>
                            <span class="bio-hero-char" style="--char-delay:.14s;--char-rotate:-4deg;">G</span>
                            <span class="bio-hero-char" style="--char-delay:.20s;--char-rotate:4deg;">E</span>
                            <span class="bio-hero-char" style="--char-delay:.26s;--char-rotate:-3deg;">L</span>
                        </span>

                        <span class="bio-hero-word">
                            <span class="bio-hero-char" style="--char-delay:.38s;--char-rotate:-4deg;">E</span>
                            <span class="bio-hero-char" style="--char-delay:.45s;--char-rotate:4deg;">L</span>
                        </span>

                        <span class="bio-hero-word outline">
                            <span class="bio-hero-char" style="--char-delay:.57s;--char-rotate:-6deg;">F</span>
                            <span class="bio-hero-char" style="--char-delay:.64s;--char-rotate:4deg;">Y</span>
                            <span class="bio-hero-char" style="--char-delay:.71s;--char-rotate:-3deg;">A</span>
                            <span class="bio-hero-char" style="--char-delay:.78s;--char-rotate:5deg;">H</span>
                        </span>

                    </h1>


                    <div class="bio-hero-sheet">

                        <p class="bio-hero-intro">

                            Artista colombiano de

                            <strong>
                                Reggae, Dancehall y Afrobeat
                            </strong>

                            basado en Barcelona. Música con raíz caribeña,
                            identidad latina y una energía diseñada para
                            encender el FYAH interior.

                        </p>

                    </div>


                    <div class="bio-hero-genres">

                        <span class="bio-genre-pill" style="--genre-delay:1.75s;">
                            Reggae
                        </span>

                        <span class="bio-genre-pill" style="--genre-delay:1.87s;">
                            Dancehall
                        </span>

                        <span class="bio-genre-pill" style="--genre-delay:1.99s;">
                            Afrobeat
                        </span>

                        <span class="bio-genre-pill" style="--genre-delay:2.11s;">
                            Live Energy
                        </span>

                    </div>

                </div>


                <!-- PHOTO -->

                <div class="bio-hero-photo">

                    <img
                        src="<?= htmlspecialchars($bioHeroImage, ENT_QUOTES, 'UTF-8'); ?>"
                        alt="Angel El Fyah"
                        class="bio-parallax-image"
                        fetchpriority="high"
                    >

                    <div class="bio-photo-label">
                        <small>The artist</small>
                        <strong>ANGEL CASANOVA</strong>
                    </div>

                </div>


            </div>

        </div>

    </div>

</section>


<!-- ========================================================
     MARQUEE
======================================================== -->

<div class="bio-marquee">

    <div class="bio-marquee-track">

        <?php for ($i = 0; $i < 2; $i++): ?>

        <div class="bio-marquee-content">

            REGGAE
            <span class="bio-marquee-dot"></span>

            DANCEHALL
            <span class="bio-marquee-dot"></span>

            AFROBEAT
            <span class="bio-marquee-dot"></span>

            COLOMBIA
            <span class="bio-marquee-dot"></span>

            BARCELONA
            <span class="bio-marquee-dot"></span>

            LOS VIAJEROS
            <span class="bio-marquee-dot"></span>

            LIVE FYAH
            <span class="bio-marquee-dot"></span>

            WORLDWIDE
            <span class="bio-marquee-dot"></span>

        </div>

        <?php endfor; ?>

    </div>

</div>


<!-- ========================================================
     STORY
======================================================== -->

<section class="bio-story">

    <div class="container">

        <div class="bio-story-grid">


            <div>

                <div class="bio-section-number">
                    01 / THE STORY
                </div>

                <h2
                    class="bio-section-title bio-split-title"
                    data-split-title
                >
                    THIS IS
                    <br>
                    <span class="outline">
                        THE FYAH
                    </span>
                </h2>

            </div>


            <div class="bio-story-copy">


                <div class="bio-page-reveal">
                    <p>
                        Soy
                        <strong>Angel Casanova, Angel El Fyah.</strong>
                        Artista colombiano de
                        <em>Reggae, Dancehall y Afrobeat</em>
                        basado en Barcelona.
                    </p>
                </div>


                <div class="bio-page-reveal">
                    <p>
                        Desde los
                        <strong>12 años</strong>
                        escribo canciones influenciado por la
                        <em>cultura Rastafari, la música latina y caribeña.</em>
                        Mi estilo original no solo suena:
                        <strong>enciende el FYAH interior.</strong>
                    </p>
                </div>


                <div class="bio-page-reveal">
                    <p>
                        Como
                        <strong>voz principal de Los Viajeros</strong>,
                        he compartido escenario con artistas internacionales en
                        <em>Colombia, EEUU y España.</em>
                    </p>
                </div>


                <div class="bio-page-reveal">
                    <p>
                        Una
                        <strong>energía potente en vivo</strong>
                        y la conexión directa con el público
                        son parte esencial de mi propuesta.
                        <em>Eso es lo que me diferencia.</em>
                    </p>
                </div>


                <div class="bio-actions bio-reveal">

                    <a href="fotos.php" class="bio-btn bio-btn-primary">
                        ▶ VER LIVE ARCHIVE
                    </a>

                    <a href="gira.php" class="bio-btn bio-btn-outline">
                        SHOWS / BOOKING →
                    </a>

                </div>


            </div>

        </div>

    </div>

</section>


<!-- ========================================================
     MANIFESTO
======================================================== -->

<section class="bio-manifesto">

    <div class="container bio-manifesto-content">

        <small>
            THE FYAH PHILOSOPHY
        </small>

        <h2 class="bio-split-title" data-split-title>
            MI MÚSICA
            <br>
            NO SOLO
            <br>
            SUENA.
            <br>
            <span class="accent">
                ENCIENDE.
            </span>
        </h2>

    </div>

</section>


<!-- ========================================================
     JOURNEY
======================================================== -->

<section class="bio-timeline">

    <div class="container">


        <div class="bio-timeline-head">

            <div>

                <div class="bio-kicker">
                    Journey
                </div>

                <h2
                    class="bio-section-title bio-split-title"
                    data-split-title
                >
                    BUILT
                    <br>
                    <span class="outline">
                        BY MUSIC
                    </span>
                </h2>

            </div>


            <p class="bio-timeline-copy bio-reveal">
                Una trayectoria construida desde la escritura,
                las raíces caribeñas, los escenarios y una
                evolución artística constante.
            </p>

        </div>


        <div class="bio-timeline-grid">


            <article class="bio-timeline-item">

                <div class="bio-timeline-index">
                    01
                </div>

                <h3>
                    12 AÑOS
                </h3>

                <p>
                    Comienza a escribir canciones influenciado
                    por el reggae, la cultura Rastafari y los
                    sonidos latinos y caribeños.
                </p>

            </article>


            <article class="bio-timeline-item">

                <div class="bio-timeline-index">
                    02
                </div>

                <h3>
                    LOS VIAJEROS
                </h3>

                <p>
                    Se consolida como voz principal de Los Viajeros
                    y desarrolla experiencia de escenario,
                    composición y conexión con el público.
                </p>

            </article>


            <article class="bio-timeline-item">

                <div class="bio-timeline-index">
                    03
                </div>

                <h3>
                    WORLDWIDE
                </h3>

                <p>
                    Comparte escenario con artistas internacionales
                    en Colombia, Estados Unidos y España.
                </p>

            </article>


            <article class="bio-timeline-item">

                <div class="bio-timeline-index">
                    04
                </div>

                <h3>
                    BARCELONA
                </h3>

                <p>
                    Barcelona se convierte en una nueva base para
                    expandir el sonido FYAH hacia Europa y nuevos públicos.
                </p>

            </article>


        </div>


    </div>

</section>


<!-- ========================================================
     LIVE
======================================================== -->

<section class="bio-live">

    <div class="container">


        <div class="bio-live-head">

            <div>

                <div class="bio-kicker">
                    Live energy
                </div>

                <h2
                    class="bio-section-title bio-split-title"
                    data-split-title
                >
                    THE STAGE
                    <br>
                    <span class="outline">
                        IS HOME
                    </span>
                </h2>

            </div>


            <p class="bio-live-copy bio-reveal">
                La energía en vivo es uno de los elementos que
                define a Angel El Fyah. No se trata solamente de cantar:
                se trata de crear una conexión real con el público.
            </p>

        </div>


        <div class="bio-live-grid">


            <article class="bio-live-card">

                <img
                    src="<?= htmlspecialchars($livePhoto1, ENT_QUOTES, 'UTF-8'); ?>"
                    alt="Angel El Fyah en vivo"
                    class="bio-parallax-image"
                    loading="lazy"
                >

                <div class="bio-live-label">
                    <small>Live archive</small>
                    <strong>FYAH LIVE</strong>
                </div>

            </article>


            <article class="bio-live-card">

                <img
                    src="<?= htmlspecialchars($livePhoto2, ENT_QUOTES, 'UTF-8'); ?>"
                    alt="Angel El Fyah show"
                    class="bio-parallax-image"
                    loading="lazy"
                >

                <div class="bio-live-label">
                    <small>Stage</small>
                    <strong>ENERGY</strong>
                </div>

            </article>


            <article class="bio-live-card">

                <img
                    src="<?= htmlspecialchars($livePhoto3, ENT_QUOTES, 'UTF-8'); ?>"
                    alt="Angel El Fyah escenario"
                    class="bio-parallax-image"
                    loading="lazy"
                >

                <div class="bio-live-label">
                    <small>Connection</small>
                    <strong>PEOPLE</strong>
                </div>

            </article>


            <article class="bio-live-card">

                <img
                    src="<?= htmlspecialchars($livePhoto4, ENT_QUOTES, 'UTF-8'); ?>"
                    alt="Angel El Fyah concierto"
                    class="bio-parallax-image"
                    loading="lazy"
                >

                <div class="bio-live-label">
                    <small>Barcelona · Europe</small>
                    <strong>NEXT CHAPTER</strong>
                </div>

            </article>


        </div>


        <div
            class="bio-actions bio-reveal"
            style="justify-content:center;margin-top:38px;"
        >
            <a href="fotos.php" class="bio-btn bio-btn-outline">
                VER GALERÍA COMPLETA →
            </a>
        </div>


    </div>

</section>


<!-- ========================================================
     MUSIC
======================================================== -->

<section class="bio-music">

    <div class="container">

        <div class="bio-music-grid">


            <div class="bio-music-copy">

                <div class="bio-kicker">
                    Listen now
                </div>

                <h2
                    class="bio-section-title bio-split-title"
                    data-split-title
                >
                    HEAR
                    <br>
                    <span class="outline">
                        THE FYAH
                    </span>
                </h2>

                <p class="bio-reveal">
                    Conoce el sonido de Angel El Fyah
                    y sigue sus próximos lanzamientos
                    directamente desde Spotify.
                </p>

                <div class="bio-actions bio-reveal">

                    <a href="lanzamiento.php" class="bio-btn bio-btn-primary">
                        ESCUCHAR MÚSICA →
                    </a>

                    <a href="contacto.php" class="bio-btn bio-btn-outline">
                        CONTACTO →
                    </a>

                </div>

            </div>


            <div class="bio-spotify-card">

                <iframe
                    src="https://open.spotify.com/embed/artist/1Ns1QJYhsTi3kKHr2v6Apy?utm_source=generator"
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


<!-- ========================================================
     WHATSAPP
======================================================== -->

<?php
if (is_file($whatsappPath)) {
    include $whatsappPath;
} else {
    renderBioFallbackWhatsapp();
}
?>


<!-- ========================================================
     FOOTER
======================================================== -->

<?php
if (is_file($footerPath)) {
    include $footerPath;
} else {
    renderBioFallbackFooter();
}
?>


</div>
</div>


<!-- ========================================================
     LOADER
======================================================== -->

<div id="unslate_co--overlayer"></div>

<div class="site-loader-wrap">
    <div class="site-loader"></div>
</div>


<script src="js/scripts-dist.js"></script>
<script src="js/main.js"></script>


<script>
document.addEventListener('DOMContentLoaded', function(){

    /* =====================================================
       FALLBACK MENU
    ===================================================== */

    const menuToggle =
        document.getElementById('bioMenuToggle');

    const menuPanel =
        document.getElementById('bioMenuPanel');


    if(menuToggle && menuPanel){

        menuToggle.addEventListener('click', function(){

            const open =
                menuPanel.classList.toggle('open');

            menuToggle.setAttribute(
                'aria-expanded',
                open ? 'true' : 'false'
            );

        });


        menuPanel
            .querySelectorAll('a')
            .forEach(function(link){

                link.addEventListener('click', function(){

                    menuPanel.classList.remove('open');

                    menuToggle.setAttribute(
                        'aria-expanded',
                        'false'
                    );

                });

            });

    }


    /* =====================================================
       PREPARAR TITULOS PARA SCROLL
       CONSERVA BEBAS NEUE
    ===================================================== */

    const splitTitles =
        document.querySelectorAll('[data-split-title]');


    function splitTextNode(node, globalIndex){

        const text =
            node.textContent || '';

        const fragment =
            document.createDocumentFragment();


        Array.from(text).forEach(function(char){

            if(/\s/.test(char)){

                fragment.appendChild(
                    document.createTextNode(char)
                );

                return;

            }


            const span =
                document.createElement('span');

            span.className =
                'bio-scroll-char';

            span.textContent =
                char;

            span.style.setProperty(
                '--scroll-delay',
                (globalIndex.value * .035) + 's'
            );

            const direction =
                globalIndex.value % 2 === 0
                    ? -4
                    : 4;

            span.style.setProperty(
                '--scroll-rotate',
                direction + 'deg'
            );

            globalIndex.value++;

            fragment.appendChild(span);

        });


        node.replaceWith(fragment);

    }


    function walkAndSplit(element){

        const globalIndex = {
            value:0
        };


        Array.from(
            element.childNodes
        ).forEach(function(node){

            if(node.nodeType === Node.TEXT_NODE){

                splitTextNode(
                    node,
                    globalIndex
                );

                return;

            }


            if(
                node.nodeType === Node.ELEMENT_NODE &&
                node.tagName !== 'BR'
            ){

                Array.from(
                    node.childNodes
                ).forEach(function(child){

                    if(
                        child.nodeType ===
                        Node.TEXT_NODE
                    ){

                        splitTextNode(
                            child,
                            globalIndex
                        );

                    }

                });

            }

        });

    }


    splitTitles.forEach(function(title){

        walkAndSplit(title);

    });


    /* =====================================================
       INTERSECTION OBSERVER
    ===================================================== */

    const revealElements =
        document.querySelectorAll(
            '.bio-reveal,' +
            '.bio-page-reveal,' +
            '.bio-live-card,' +
            '.bio-timeline-item,' +
            '.bio-spotify-card'
        );


    const observer =
        new IntersectionObserver(
            function(entries, obs){

                entries.forEach(function(entry){

                    if(entry.isIntersecting){

                        entry.target
                            .classList
                            .add('visible');

                        obs.unobserve(
                            entry.target
                        );

                    }

                });

            },
            {
                threshold:.12,
                rootMargin:'0px 0px -25px 0px'
            }
        );


    revealElements.forEach(function(element){

        observer.observe(element);

    });


    /* TITULOS */

    const titleObserver =
        new IntersectionObserver(
            function(entries, obs){

                entries.forEach(function(entry){

                    if(entry.isIntersecting){

                        entry.target
                            .classList
                            .add('visible');

                        obs.unobserve(
                            entry.target
                        );

                    }

                });

            },
            {
                threshold:.22
            }
        );


    splitTitles.forEach(function(title){

        titleObserver.observe(title);

    });


    /* =====================================================
       STAGGER CARDS
    ===================================================== */

    document
        .querySelectorAll('.bio-timeline-item')
        .forEach(function(card,index){

            card.style.transitionDelay =
                (index * .11) + 's';

        });


    document
        .querySelectorAll('.bio-live-card')
        .forEach(function(card,index){

            card.style.transitionDelay =
                (index * .10) + 's';

        });


    /* =====================================================
       PARALLAX IMAGES
    ===================================================== */

    const parallaxImages =
        document.querySelectorAll(
            '.bio-parallax-image'
        );


    function updateParallax(){

        if(window.innerWidth < 768){
            return;
        }


        parallaxImages.forEach(function(image){

            const parent =
                image.parentElement;

            const rect =
                parent.getBoundingClientRect();


            if(
                rect.bottom < 0 ||
                rect.top > window.innerHeight
            ){
                return;
            }


            const center =
                rect.top +
                rect.height / 2;

            const viewportCenter =
                window.innerHeight / 2;

            const distance =
                center - viewportCenter;

            const translate =
                distance * -.035;


            image.style.transform =
                'translate3d(0,' +
                translate +
                'px,0) scale(1.035)';

        });

    }


    updateParallax();


    window.addEventListener(
        'scroll',
        updateParallax,
        {
            passive:true
        }
    );


    /* =====================================================
       HERO LOGO DEPTH
    ===================================================== */

    const heroLogo =
        document.querySelector(
            '.bio-hero-logo'
        );


    const hero =
        document.querySelector(
            '.bio-hero'
        );


    if(
        heroLogo &&
        hero &&
        window.matchMedia(
            '(pointer:fine)'
        ).matches
    ){

        hero.addEventListener(
            'mousemove',
            function(event){

                const rect =
                    hero.getBoundingClientRect();

                const x =
                    (
                        event.clientX -
                        rect.left
                    ) /
                    rect.width -
                    .5;

                const y =
                    (
                        event.clientY -
                        rect.top
                    ) /
                    rect.height -
                    .5;


                heroLogo.style.marginRight =
                    (x * -16) + 'px';

                heroLogo.style.marginTop =
                    (y * -12) + 'px';

            }
        );

    }

});
</script>


</body>
</html>
