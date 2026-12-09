<?php
declare(strict_types=1);

/* ===============================================================
   ANGEL EL FYAH · CONTACTO / BOOKING
   Diseño alineado con INDEX · LANZAMIENTOS · BIO · PRODUCCIONES
   Copiar este archivo como contacto.php en la raíz del proyecto.
   =============================================================== */

/* WhatsApp OFICIAL: escribe aquí el número real con indicativo,
   solo dígitos, p. ej. 34XXXXXXXXX. No se inventa un destinatario.
   Si queda vacío, se intenta usar el enlace del include/whatsapp.php.
   Si tampoco hay número, los CTA abren el correo del artista. */
$contactWhatsappNumber = '';

$contactEmail     = 'angelelfyah@gmail.com';
$contactInstagram = 'https://www.instagram.com/angelelfyah/';
$contactFacebook  = 'https://www.facebook.com/angel.casanovaortiz';
$contactTiktok    = 'https://www.tiktok.com/@angelelfyah';
$contactYoutube   = 'https://www.youtube.com/@AngelElFyah';
$contactSpotify   = 'https://open.spotify.com/artist/1Ns1QJYhsTi3kKHr2v6Apy';

$menuPath     = __DIR__ . '/include/menu.php';
$whatsappPath = __DIR__ . '/include/whatsapp.php';
$footerPath   = __DIR__ . '/include/footer.php';

function aefContactEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function aefContactAsset(array $paths): string
{
    foreach ($paths as $path) {
        if (is_file(__DIR__ . '/' . $path)) return $path;
    }
    return $paths[count($paths) - 1];
}

$heroImage = aefContactAsset([
    'images/ANGEL EL FYAH-BANNER.jpg',
    'images/live-fyah-01.jpg',
    'images/1B2A7817.jpg'
]);
$showImage = aefContactAsset([
    'images/live-fyah-01.jpg',
    'images/1B2A7817.jpg',
    'images/1B2A7481.jpg',
    'images/ANGEL EL FYAH-BANNER.jpg'
]);
$showImageTwo = aefContactAsset([
    'images/live-fyah-02.jpg',
    'images/1B2A7884(2).jpg',
    'images/1B2A7711(1).jpg',
    'images/ANGEL EL FYAH-BANNER.jpg'
]);

/* SEO de Contacto respetando los estilos y scripts del head.php compartido. */
ob_start();
require __DIR__ . '/include/head.php';
$contactHead = (string) ob_get_clean();
$pageTitle = 'Booking y contacto | Angel El Fyah · Shows en Barcelona';
$pageDescription = 'Contrata a Angel El Fyah para sunsets, rooftops y eventos privados en Barcelona y Europa. Reggae, Dancehall y Afrobeat en vivo. Shows desde 200 €.';
$contactHead = preg_replace('~<title\b[^>]*>.*?</title>~is', '<title>' . aefContactEscape($pageTitle) . '</title>', $contactHead, 1) ?? $contactHead;
$contactHead = preg_replace('~<meta\s+(?:name|property)\s*=\s*["\'](?:description|og:title|og:description|og:url|twitter:title|twitter:description)["\'][^>]*>\s*~i', '', $contactHead) ?? $contactHead;
$seo = '<meta name="description" content="' . aefContactEscape($pageDescription) . '">' . "\n" .
       '<meta property="og:title" content="' . aefContactEscape($pageTitle) . '">' . "\n" .
       '<meta property="og:description" content="' . aefContactEscape($pageDescription) . '">' . "\n" .
       '<meta name="twitter:title" content="' . aefContactEscape($pageTitle) . '">' . "\n" .
       '<meta name="twitter:description" content="' . aefContactEscape($pageDescription) . '">' . "\n";
/* No se publica localhost como canonical. Se construye desde el dominio real. */
$host = (string) ($_SERVER['HTTP_HOST'] ?? '');
if (preg_match('/^[a-z0-9.-]+(?::[0-9]{2,5})?$/i', $host) && !preg_match('/^(localhost|127\.0\.0\.1)(:|$)/i', $host)) {
    $canonical = 'https://' . $host . '/contacto.php';
    $contactHead = preg_replace('~<link\s+rel\s*=\s*["\']canonical["\'][^>]*>\s*~i', '', $contactHead) ?? $contactHead;
    $seo .= '<link rel="canonical" href="' . aefContactEscape($canonical) . '">' . "\n" .
            '<meta property="og:url" content="' . aefContactEscape($canonical) . '">' . "\n";
}
$contactHead = preg_replace('~</head>~i', $seo . '</head>', $contactHead, 1) ?? $contactHead;
echo $contactHead;

function aefContactFallingLine(string $phrase, int $start = 0, string $class = ''): void
{
    $chars = preg_split('//u', $phrase, -1, PREG_SPLIT_NO_EMPTY);
    if (!is_array($chars)) $chars = str_split($phrase);
    echo '<span class="ct-hero-line ' . aefContactEscape($class) . '">';
    foreach ($chars as $i => $char) {
        if ($char === ' ') {
            echo '<span class="ct-hero-space" aria-hidden="true">&nbsp;</span>';
        } else {
            echo '<span class="ct-hero-char" aria-hidden="true" style="--char-i:' . ($start + $i) . ';--tilt:' . (($i % 2 ? 1 : -1) * (3 + ($i % 3))) . 'deg">' . aefContactEscape($char) . '</span>';
        }
    }
    echo '</span>';
}

function aefContactFallbackMenu(): void
{
    $nav = [
        ['index.php', 'INICIO'], ['lanzamiento.php', 'LANZAMIENTOS'],
        ['bio.php', 'BIOGRAFÍA'], ['fotos.php', 'GALERÍA'],
        ['produccion.php', 'PRODUCCIONES'], ['gira.php', 'SHOWS'],
        ['contacto.php', 'CONTACTO']
    ];
    ?>
    <nav class="ct-nav" aria-label="Navegación principal">
      <div class="ct-shell ct-nav-inner">
        <a href="index.php" class="ct-brand" aria-label="Angel El Fyah · Inicio">
          <img src="images/8(1).png" alt="" width="80" height="66" onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
          <span>ANGEL EL FYAH</span>
        </a>
        <div class="ct-nav-links">
          <?php foreach ($nav as [$url, $text]): ?>
            <a href="<?= aefContactEscape($url) ?>" <?= $url === 'contacto.php' ? 'aria-current="page"' : '' ?>><?= aefContactEscape($text) ?></a>
          <?php endforeach; ?>
        </div>
        <button type="button" class="ct-menu-toggle" id="ctMenuToggle" aria-label="Abrir menú" aria-controls="ctMobileLinks" aria-expanded="false"><span></span><span></span><span></span></button>
      </div>
      <div class="ct-nav-mobile" id="ctMobileLinks" inert>
        <?php foreach ($nav as [$url, $text]): ?>
          <a href="<?= aefContactEscape($url) ?>" <?= $url === 'contacto.php' ? 'aria-current="page"' : '' ?>><?= aefContactEscape($text) ?></a>
        <?php endforeach; ?>
      </div>
    </nav>
    <?php
}

function aefContactFallbackFooter(): void
{
    ?>
    <footer class="ct-footer">
      <div class="ct-shell">
        <div class="ct-footer-top">
          <div>
            <p class="ct-label">ANGEL EL FYAH · OFFICIAL</p>
            <h2>KEEP THE FYAH<br><span>ALIVE.</span></h2>
          </div>
          <div class="ct-footer-links">
            <a href="https://www.instagram.com/angelelfyah/" target="_blank" rel="noopener noreferrer">INSTAGRAM ↗</a>
            <a href="https://open.spotify.com/artist/1Ns1QJYhsTi3kKHr2v6Apy" target="_blank" rel="noopener noreferrer">SPOTIFY ↗</a>
            <a href="https://www.youtube.com/@AngelElFyah" target="_blank" rel="noopener noreferrer">YOUTUBE ↗</a>
            <a href="mailto:angelelfyah@gmail.com">EMAIL ↗</a>
          </div>
        </div>
        <div class="ct-footer-bottom">
          <span>© <?= date('Y') ?> Angel El Fyah.</span>
          <span>Creado con amor <b>♥</b> por <a href="https://spidersoftware.co/" target="_blank" rel="noopener noreferrer">SpiderSoftware S.A.S.</a> · Medellín, Colombia</span>
        </div>
      </div>
    </footer>
    <?php
}
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Manrope:wght@400;500;600;700;800&display=swap');
:root{--ct-bg:#070707;--ct-panel:#11110f;--ct-acid:#d8ff3e;--ct-fire:#ff5a1f;--ct-paper:#faf8f1;--ct-muted:#a5a097;--ct-line:rgba(255,255,255,.12);--ct-ease:cubic-bezier(.19,.8,.22,1)}
html{background:var(--ct-bg);scroll-behavior:smooth}
body{background:var(--ct-bg)!important;color:var(--ct-paper);font-family:'Manrope',Arial,sans-serif;margin:0;-webkit-font-smoothing:antialiased;overflow-x:hidden}
.ct-page,.ct-page *,.ct-nav,.ct-nav *,.ct-footer,.ct-footer *{box-sizing:border-box}
.ct-page{width:100%;overflow:clip;position:relative;color:#fff;background:var(--ct-bg)}
.ct-shell{width:min(1290px,calc(100% - 60px));margin-inline:auto}
.ct-page a,.ct-nav a,.ct-footer a{text-decoration:none!important}
.ct-page button,.ct-page input,.ct-page textarea{font:inherit}
.ct-page ::selection{color:#090909;background:var(--ct-acid)}
.lines-wrap,.unslate_co--site-mobile-menu{display:none!important}
.unslate_co--site-wrap,.unslate_co--site-inner{background:#070707!important}
.ct-label{color:var(--ct-acid);font-size:10px;font-weight:800;letter-spacing:2.7px;text-transform:uppercase;display:flex;align-items:center;gap:12px;margin:0 0 23px}
.ct-label::before{content:"";width:34px;height:1px;background:currentColor;flex:0 0 auto}
.ct-display{font-family:'Bebas Neue','Arial Narrow',Impact,sans-serif;font-weight:400;letter-spacing:-.012em;line-height:.8}
.ct-outline{color:transparent!important;-webkit-text-stroke:1.6px rgba(255,255,255,.82)}
.ct-section-title{font-family:'Bebas Neue','Arial Narrow',Impact,sans-serif;font-weight:400;line-height:.83;letter-spacing:-.015em;font-size:clamp(74px,9vw,133px);margin:0}
.ct-muted{color:var(--ct-muted)}

/* Menú de respaldo, únicamente si el proyecto todavía no incluye menú compartido. */
.ct-nav{position:fixed;z-index:9900;inset:0 0 auto;background:rgba(7,7,7,.72);backdrop-filter:blur(19px);-webkit-backdrop-filter:blur(19px);border-bottom:1px solid var(--ct-line)}
.ct-nav-inner{display:flex;align-items:center;justify-content:space-between;gap:30px;min-height:88px}
.ct-brand{display:flex;gap:11px;align-items:center;color:#fff!important;white-space:nowrap;font:400 26px 'Bebas Neue',Impact,sans-serif;letter-spacing:1.4px}
.ct-brand img{height:66px;width:auto;max-width:105px;object-fit:contain}
.ct-brand span{display:none}
.ct-nav-links{display:flex;align-items:center;gap:clamp(11px,1.8vw,26px)}
.ct-nav-links a{color:rgba(255,255,255,.86)!important;font-size:10px;letter-spacing:1.2px;font-weight:800;white-space:nowrap;position:relative}
.ct-nav-links a::after{content:"";position:absolute;left:0;right:100%;height:2px;background:var(--ct-acid);bottom:-9px;transition:right .35s}
.ct-nav-links a:is(:hover,[aria-current="page"]){color:#fff!important}
.ct-nav-links a:is(:hover,[aria-current="page"])::after{right:0}
.ct-menu-toggle{display:none;flex-direction:column;align-items:center;justify-content:center;gap:5px;width:47px;height:47px;background:#181818;border:1px solid #494949;border-radius:13px;color:#fff;cursor:pointer}
.ct-menu-toggle span{width:21px;height:2px;border-radius:2px;background:#fff}
.ct-nav-mobile{display:none}

/* INTRO / HERO */
.ct-hero{position:relative;isolation:isolate;min-height:97svh;display:flex;align-items:end;overflow:hidden;background:#060606}
.ct-hero-image{position:absolute;inset:0;z-index:-3;overflow:hidden}
.ct-hero-image img{width:100%;height:100%;object-fit:cover;object-position:center 38%;display:block;transform:scale(1.07);animation:ctHeroZoom 14s ease-out forwards}
@keyframes ctHeroZoom{to{transform:scale(1.015)}}
.ct-hero::before{content:"";position:absolute;z-index:-2;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.46) 0%,rgba(0,0,0,.62) 33%,rgba(0,0,0,.83) 72%,#070707 100%),linear-gradient(90deg,rgba(0,0,0,.60),transparent 75%)}
.ct-hero::after{content:"";position:absolute;z-index:-1;right:-180px;bottom:-190px;width:670px;height:670px;background:rgba(255,90,31,.15);border-radius:50%;filter:blur(120px);pointer-events:none}
.ct-hero-logo{position:absolute;z-index:-1;width:min(37vw,480px);right:4%;top:10%;opacity:.09;filter:drop-shadow(0 0 38px rgba(255,90,31,.4));animation:ctLogoDrop 1.3s var(--ct-ease) both,ctLogoFloat 6s ease-in-out 1.5s infinite;pointer-events:none}
@keyframes ctLogoDrop{0%{transform:translateY(-230px) scale(.7) rotate(-10deg);opacity:0}67%{transform:translateY(15px) scale(1.03);opacity:.11}100%{transform:none;opacity:.09}}
@keyframes ctLogoFloat{50%{transform:translateY(-12px)}}
.ct-hero-content{width:100%;padding-top:145px;padding-bottom:70px;position:relative;z-index:3;text-align:center}
.ct-hero-content .ct-label{justify-content:center}
.ct-hero-heading{font-family:'Bebas Neue','Arial Narrow',Impact,sans-serif;font-weight:400;line-height:.82;letter-spacing:-.012em;font-size:clamp(86px,10.4vw,153px);margin:25px auto 25px;max-width:1200px;text-align:center;color:#fff}
.ct-hero-line{display:block;white-space:nowrap}
.ct-hero-line.ct-fire .ct-hero-char{color:#fff8ec;text-shadow:0 0 10px rgba(255,171,98,.6),0 0 27px rgba(255,90,31,.43),0 0 59px rgba(255,90,31,.19)}
.ct-hero-char{display:inline-block;opacity:0;filter:blur(11px);transform:translateY(-175px) rotate(var(--tilt,-4deg)) scale(.85);transform-origin:center bottom;animation:ctCharDrop .99s var(--ct-ease) both;animation-delay:calc(var(--char-i)*.042s + .05s)}
@keyframes ctCharDrop{0%{opacity:0;filter:blur(12px);transform:translateY(-180px) rotate(var(--tilt,-4deg)) scale(.83)}56%{opacity:1;filter:blur(0);transform:translateY(19px) rotate(1.5deg) scale(1.045)}76%{transform:translateY(-7px) rotate(-.7deg) scale(.99)}100%{opacity:1;filter:blur(0);transform:translateY(0) rotate(0) scale(1)}}
.ct-hero-sub{max-width:650px;margin:31px auto 0;color:#dad6cf;font-size:15px;line-height:1.8;opacity:0;clip-path:inset(0 100% 0 0);transform:translateY(20px);animation:ctSubUnfold 1s var(--ct-ease) 1.55s forwards}
@keyframes ctSubUnfold{to{opacity:1;transform:translateY(0);clip-path:inset(0)}}
.ct-hero-sub strong{color:#fff}
.ct-hero-pill{margin:21px auto 0;display:inline-flex;align-items:center;gap:11px;padding:11px 17px;border:1px solid rgba(216,255,62,.28);border-radius:100px;background:rgba(0,0,0,.44);color:var(--ct-acid);font-size:10px;font-weight:800;letter-spacing:1.1px;opacity:0;animation:ctPillIn .65s ease 1.80s forwards}
@keyframes ctPillIn{to{opacity:1}}
.ct-pulse{height:7px;width:7px;background:var(--ct-acid);border-radius:50%;box-shadow:0 0 0 0 rgba(216,255,62,.6);animation:ctPulse 2s ease-in-out infinite}
@keyframes ctPulse{60%{box-shadow:0 0 0 8px rgba(216,255,62,0)}}
.ct-hero-actions{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:12px;margin-top:31px;opacity:0;transform:translateY(22px);animation:ctActionsUp .7s var(--ct-ease) 2.05s forwards}
@keyframes ctActionsUp{to{opacity:1;transform:none}}
.ct-btn{min-height:60px;display:inline-flex;justify-content:center;align-items:center;gap:14px;padding:0 28px;border:1px solid transparent;border-radius:999px;color:#070707!important;background:var(--ct-acid);font-size:11px;font-weight:900;letter-spacing:1.05px;text-decoration:none!important;text-transform:uppercase;cursor:pointer;transition:transform .32s var(--ct-ease),box-shadow .32s var(--ct-ease),background .3s}
.ct-btn:hover{transform:translateY(-4px);box-shadow:0 16px 44px rgba(216,255,62,.19);color:#070707!important}
.ct-btn svg{width:22px;height:22px;fill:currentColor}
.ct-btn-outline{background:rgba(255,255,255,.04);border-color:rgba(255,255,255,.27);color:#fff!important;backdrop-filter:blur(10px)}
.ct-btn-outline:hover{color:#111!important;background:#fff;box-shadow:0 16px 44px rgba(255,255,255,.1)}
.ct-scroll-cue{position:absolute;right:4%;bottom:30px;z-index:4;color:rgba(255,255,255,.7);font-size:9px;font-weight:800;letter-spacing:2.2px;writing-mode:vertical-rl;display:flex;align-items:center;gap:16px}
.ct-scroll-cue::after{content:"";height:70px;width:1px;background:linear-gradient(var(--ct-acid),transparent)}

/* MARQUEE */
.ct-ticker{background:var(--ct-acid);color:#080808;position:relative;overflow:hidden;z-index:5;padding:15px 0;transform:rotate(-.6deg) scale(1.02)}
.ct-ticker-track{display:flex;width:max-content;animation:ctTicker 29s linear infinite}
.ct-ticker-copy{display:flex;align-items:center;gap:23px;padding-right:23px;white-space:nowrap;font:400 26px 'Bebas Neue',Impact,sans-serif;line-height:1}
.ct-ticker-dot{width:7px;height:7px;background:#080808;border-radius:50%}
@keyframes ctTicker{to{transform:translateX(-50%)}}

/* REVEALS / TITLES */
.ct-reveal{opacity:0;transform:translateY(65px);transition:opacity .9s ease,transform 1s var(--ct-ease)}
.ct-reveal.ct-visible{opacity:1;transform:none}
.ct-scroll-char{display:inline-block;opacity:0;filter:blur(8px);transform:translateY(-117px) rotate(var(--rot,-5deg)) scale(.86);transition:opacity .68s ease,filter .75s,transform .9s var(--ct-ease);transition-delay:var(--delay,0s)}
.ct-title-split.ct-visible .ct-scroll-char{opacity:1;filter:blur(0);transform:translateY(0) rotate(0) scale(1)}
.ct-sheet{position:relative;overflow:hidden;clip-path:inset(0 100% 0 0);opacity:0;transform:translateY(30px);transition:clip-path 1.05s var(--ct-ease),opacity .9s,transform 1s var(--ct-ease)}
.ct-sheet.ct-visible{clip-path:inset(0);opacity:1;transform:none}
.ct-sheet::after{content:"";position:absolute;z-index:2;pointer-events:none;inset:0 auto 0 -27%;width:21%;background:linear-gradient(90deg,transparent,rgba(216,255,62,.24),transparent);filter:blur(7px);opacity:0}
.ct-sheet.ct-visible::after{animation:ctSheetGlow 1.1s ease .15s both}
@keyframes ctSheetGlow{0%{left:-27%;opacity:0}25%{opacity:.85}100%{left:123%;opacity:0}}

/* MAIN BOOKING */
.ct-booking{padding:122px 0 115px;background:radial-gradient(circle at 90% 24%,rgba(255,90,31,.045),transparent 25%),#080808}
.ct-booking-head{display:grid;grid-template-columns:1.1fr .9fr;gap:80px;align-items:end;margin-bottom:62px}
.ct-booking-head p{max-width:485px;justify-self:end;margin:0;color:var(--ct-muted);font-size:14px;line-height:1.85}
.ct-booking-layout{display:grid;grid-template-columns:.84fr 1.16fr;gap:26px;align-items:stretch}
.ct-options{display:flex;flex-direction:column;gap:22px}
.ct-option-card{position:relative;overflow:hidden;border:1px solid var(--ct-line);border-radius:28px;background:#111;min-height:350px;isolation:isolate;display:flex;align-items:end;transform:translateX(-78px) scale(.96);opacity:0;clip-path:inset(6% 9% round 28px);transition:opacity .9s,transform 1s var(--ct-ease),clip-path 1s var(--ct-ease)}
.ct-option-card.ct-visible{opacity:1;transform:none;clip-path:inset(0 round 28px)}
.ct-option-card img{position:absolute;inset:-8% 0;width:100%;height:116%;object-fit:cover;z-index:-2;transition:transform .2s linear}
.ct-option-card::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(0deg,rgba(0,0,0,.94),rgba(0,0,0,.06) 75%)}
.ct-option-body{padding:30px;position:relative;z-index:1;width:100%}
.ct-option-tag{display:inline-flex;align-items:center;gap:9px;margin:0 0 15px;color:var(--ct-acid);font-size:10px;font-weight:800;letter-spacing:1.7px;text-transform:uppercase}
.ct-option-title{margin:0;color:#fff;font:400 clamp(45px,4.5vw,68px)/.86 'Bebas Neue',Impact,sans-serif}
.ct-option-body p:last-child{font-size:12px;color:#d1cbc3;margin:17px 0 0;line-height:1.7}
.ct-option-card--secondary{min-height:240px}
.ct-option-card--secondary img{object-position:center 25%}
.ct-form-wrap{position:relative;background:linear-gradient(135deg,#151512,#0c0c0b);border:1px solid rgba(255,255,255,.15);border-radius:28px;padding:38px;box-shadow:0 28px 90px rgba(0,0,0,.16);overflow:hidden;opacity:0;transform:translateX(80px) scale(.96);transition:opacity .9s,transform 1s var(--ct-ease)}
.ct-form-wrap.ct-visible{opacity:1;transform:none}
.ct-form-wrap::after{content:"";position:absolute;right:-140px;top:-140px;width:300px;height:300px;background:radial-gradient(circle,rgba(216,255,62,.08),transparent 70%);pointer-events:none}
.ct-form-head{display:flex;justify-content:space-between;gap:20px;align-items:start;margin-bottom:33px}
.ct-form-head strong{color:#fff;font:400 clamp(43px,5vw,63px)/.87 'Bebas Neue',Impact,sans-serif}
.ct-form-index{font:700 12px 'Manrope',sans-serif;color:var(--ct-acid);white-space:nowrap}
.ct-form-head p{color:var(--ct-muted);font-size:13px;line-height:1.7;margin:14px 0 0}
.ct-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:23px 16px}
.ct-field{display:flex;flex-direction:column;gap:9px;min-width:0}
.ct-field-wide{grid-column:1 / -1}
.ct-field label{color:#e4e0d9;font-size:10px;font-weight:900;letter-spacing:1.8px;text-transform:uppercase;margin:0}
.ct-field input,.ct-field textarea{width:100%;border:1px solid rgba(255,255,255,.16);border-radius:13px;background:rgba(255,255,255,.048);color:#fff!important;outline:none;padding:15px 16px;min-height:55px;font-family:'Manrope',Arial,sans-serif;font-size:14px;transition:border-color .25s,box-shadow .25s,background .25s}
.ct-field textarea{min-height:139px;resize:vertical;line-height:1.7}
.ct-field input::placeholder,.ct-field textarea::placeholder{color:#827e77}
.ct-field input:focus,.ct-field textarea:focus{border-color:var(--ct-acid);background:#181914;box-shadow:0 0 0 3px rgba(216,255,62,.10)}
.ct-field input[type=date]{color-scheme:dark}
.ct-form-submit{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-top:28px}
.ct-form-submit .ct-btn{border:0;flex:1;min-width:0;min-height:64px}
.ct-form-note{color:#8c877f;font-size:11px;line-height:1.55;margin:19px 0 0}
.ct-form-status{color:var(--ct-acid);font-size:12px;line-height:1.65;min-height:0;margin:11px 0 0}
.ct-form-status:empty{display:none}

/* SOCIAL / CTA */
.ct-contact-strip{background:#0b0b09;padding:88px 0 95px;border-top:1px solid var(--ct-line)}
.ct-contact-strip-grid{display:grid;grid-template-columns:1fr 1fr;align-items:end;gap:70px}
.ct-contact-strip-title{font:400 clamp(70px,8.6vw,125px)/.82 'Bebas Neue',Impact,sans-serif;margin:0}
.ct-socials{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.ct-socials a{padding:22px 20px;min-height:74px;display:flex;align-items:center;justify-content:space-between;background:#171715;border:1px solid var(--ct-line);border-radius:15px;color:#f5f1e9!important;font-size:11px;font-weight:800;letter-spacing:.8px;text-transform:uppercase;transition:transform .3s var(--ct-ease),background .3s,border-color .3s}
.ct-socials a:hover{background:#25251e;border-color:rgba(216,255,62,.35);transform:translateY(-4px)}
.ct-socials a span{font-size:20px;color:var(--ct-acid)}
.ct-final{padding:90px 0;background:var(--ct-fire);position:relative;overflow:hidden}
.ct-final::after{content:"FYAH";position:absolute;right:-40px;bottom:-150px;font:400 390px/.8 'Bebas Neue',Impact,sans-serif;color:rgba(0,0,0,.07);pointer-events:none}
.ct-final-inner{display:flex;justify-content:space-between;align-items:end;gap:50px;position:relative;z-index:1}
.ct-final h2{color:#fff;font:400 clamp(70px,9vw,133px)/.82 'Bebas Neue',Impact,sans-serif;margin:0}
.ct-final .ct-btn{background:#080808;color:#fff!important;white-space:nowrap}
.ct-final .ct-btn:hover{box-shadow:0 16px 40px rgba(0,0,0,.19)}

/* Fallback footer */
.ct-footer{padding:75px 0 25px;background:#070707;border-top:1px solid var(--ct-line)}
.ct-footer-top{display:grid;grid-template-columns:1fr auto;gap:55px;align-items:end}
.ct-footer h2{margin:0;color:#fff;font:400 65px/.83 'Bebas Neue',Impact,sans-serif}
.ct-footer h2 span{color:var(--ct-acid)}
.ct-footer-links{display:flex;flex-direction:column;align-items:end;gap:14px}
.ct-footer-links a{color:#eae8e2!important;font-size:11px;font-weight:800;letter-spacing:1.4px}
.ct-footer-links a:hover{color:var(--ct-acid)!important}
.ct-footer-bottom{border-top:1px solid var(--ct-line);margin-top:45px;padding-top:22px;display:flex;justify-content:space-between;gap:20px;color:#817d77;font-size:11px;line-height:1.8}
.ct-footer-bottom b{color:var(--ct-fire)}
.ct-footer-bottom a{color:#fff!important}

@media(max-width:1080px){.ct-booking-layout{grid-template-columns:.9fr 1.1fr}.ct-booking-head{gap:40px}.ct-hero-heading{font-size:clamp(77px,10vw,133px)}.ct-form-wrap{padding:28px}}
@media(max-width:900px){.ct-nav-links{display:none}.ct-menu-toggle{display:flex}.ct-nav-mobile{position:fixed;top:88px;left:16px;right:16px;max-height:calc(100svh - 100px);overflow-y:auto;display:flex;flex-direction:column;gap:3px;padding:15px;border-radius:18px;background:rgba(8,8,8,.98);border:1px solid #303030;opacity:0;visibility:hidden;pointer-events:none;transform:translateY(-12px);transition:opacity .3s,transform .3s,visibility .3s}.ct-nav-mobile.ct-open{opacity:1;visibility:visible;pointer-events:auto;transform:none}.ct-nav-mobile a{color:#f1eee8!important;padding:12px;font-size:13px;font-weight:800;letter-spacing:1px}.ct-booking-head,.ct-booking-layout,.ct-contact-strip-grid{grid-template-columns:1fr}.ct-booking-head p{justify-self:start}.ct-options{display:grid;grid-template-columns:1fr 1fr}.ct-option-card,.ct-option-card--secondary{min-height:285px}.ct-form-wrap{transform:translateY(65px)}.ct-final-inner{display:block}.ct-final .ct-btn{margin-top:30px}}
@media(max-width:650px){.ct-shell{width:calc(100% - 36px)}.ct-nav-inner{min-height:76px}.ct-brand img{height:58px}.ct-nav-mobile{top:76px}.ct-hero{min-height:91svh}.ct-hero-image img{object-position:60% center}.ct-hero::before{background:linear-gradient(180deg,rgba(0,0,0,.55),rgba(0,0,0,.7) 35%,#070707 100%)}.ct-hero-content{padding:130px 0 62px}.ct-hero-content .ct-label{font-size:8px;letter-spacing:1.3px;gap:9px;white-space:nowrap}.ct-hero-content .ct-label::before{width:18px}.ct-hero-heading{font-size:clamp(46px,12vw,75px);line-height:.87;letter-spacing:-.016em}.ct-hero-line{white-space:nowrap}.ct-hero-logo{width:190px;right:-50px;top:100px}.ct-hero-sub{font-size:13px;margin-top:24px}.ct-hero-pill{font-size:9px;padding:9px 12px}.ct-hero-actions{flex-direction:column;align-items:stretch}.ct-hero-actions .ct-btn{width:100%}.ct-scroll-cue{display:none}.ct-booking{padding:77px 0}.ct-booking-head{margin-bottom:32px;gap:22px}.ct-section-title{font-size:clamp(65px,16vw,91px)}.ct-booking-head p{font-size:13px}.ct-options{grid-template-columns:1fr}.ct-option-card,.ct-option-card--secondary{min-height:340px}.ct-option-body{padding:25px}.ct-form-wrap{padding:24px 18px;border-radius:22px}.ct-form-grid{grid-template-columns:1fr;gap:19px}.ct-field-wide{grid-column:auto}.ct-form-submit{display:block}.ct-form-submit .ct-btn{width:100%}.ct-form-head strong{font-size:54px}.ct-contact-strip{padding:73px 0}.ct-contact-strip-title{font-size:clamp(65px,16vw,92px)}.ct-socials{margin-top:30px;grid-template-columns:1fr 1fr;gap:9px}.ct-socials a{min-height:68px;padding:14px;font-size:9px}.ct-final{padding:70px 0}.ct-final h2{font-size:clamp(70px,18vw,105px)}.ct-final .ct-btn{width:100%;white-space:normal}.ct-footer-top{grid-template-columns:1fr}.ct-footer-links{align-items:start}.ct-footer h2{font-size:58px}.ct-footer-bottom{display:grid;gap:5px}}
@media(max-width:370px){.ct-hero-heading{font-size:44px}.ct-socials{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}.ct-page *, .ct-page *::before, .ct-page *::after, .ct-nav *, .ct-footer *{animation:none!important;transition:none!important}.ct-hero-char,.ct-hero-sub,.ct-hero-pill,.ct-hero-actions,.ct-reveal,.ct-sheet,.ct-scroll-char,.ct-option-card,.ct-form-wrap{opacity:1!important;transform:none!important;filter:none!important;clip-path:none!important}}
</style>
<body data-spy="scroll" data-target=".site-nav-target" data-offset="200">
<div class="unslate_co--site-wrap"><div class="unslate_co--site-inner">
<?php if (is_file($menuPath)): include $menuPath; else: aefContactFallbackMenu(); endif; ?>
<main class="ct-page">
  <!-- ========================================================== HERO -->
  <section class="ct-hero" id="home-section">
    <div class="ct-hero-image" aria-hidden="true"><img src="<?= aefContactEscape($heroImage) ?>" alt="" fetchpriority="high" decoding="async"></div>
    <img class="ct-hero-logo" src="images/8(1).png" alt="" aria-hidden="true">
    <div class="ct-shell ct-hero-content">
      <p class="ct-label">07 / BOOKING & CONTACT · ANGEL EL FYAH</p>
      <h1 class="ct-hero-heading" aria-label="¿Quieres un show FYAH en tu venue?">
        <?php aefContactFallingLine('¿QUIERES UN', 0, 'ct-fire'); ?>
        <?php aefContactFallingLine('SHOW FYAH', 14, ''); ?>
        <?php aefContactFallingLine('EN TU VENUE?', 26, 'ct-outline'); ?>
      </h1>
      <div class="ct-hero-sub"><strong>Sunsets en Barcelona desde 200 €.</strong> Reggae, Dancehall y Afrobeat para rooftops, venues y eventos privados. Una experiencia que enciende el FYAH.</div>
      <div class="ct-hero-pill"><span class="ct-pulse"></span> RESPUESTA ESTIMADA EN 1H · BARCELONA & EUROPA</div>
      <div class="ct-hero-actions">
        <a class="ct-btn js-contact-whatsapp" href="mailto:<?= aefContactEscape($contactEmail) ?>?subject=Booking%20Angel%20El%20Fyah" data-message="Hola Angel, vi tu web y quiero cotizar un sunset en BCN para el " aria-label="Consultar booking por WhatsApp">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.77 11.77 0 0 0 12.08 0C5.53 0 .2 5.33.2 11.88c0 2.1.55 4.15 1.6 5.95L.1 24l6.33-1.66a11.88 11.88 0 0 0 5.65 1.44h.01c6.54 0 11.87-5.33 11.87-11.88 0-3.17-1.22-6.15-3.44-8.42Z"/></svg>
          COTIZAR MI SHOW <span aria-hidden="true">↗</span>
        </a>
        <a class="ct-btn ct-btn-outline" href="fotos.php#live-show">▶ VER VIDEOS LIVE</a>
      </div>
    </div>
    <div class="ct-scroll-cue" aria-hidden="true">DESCUBRE MÁS</div>
  </section>

  <!-- ========================================================== MARQUEE -->
  <div class="ct-ticker" aria-label="Booking de eventos musicales">
    <div class="ct-ticker-track">
      <?php for ($i = 0; $i < 2; $i++): ?>
        <div class="ct-ticker-copy">SUNSETS <span class="ct-ticker-dot"></span> ROOFTOPS <span class="ct-ticker-dot"></span> LIVE AFRO <span class="ct-ticker-dot"></span> BARCELONA <span class="ct-ticker-dot"></span> PRIVATE EVENTS <span class="ct-ticker-dot"></span> BOOK THE FYAH <span class="ct-ticker-dot"></span></div>
      <?php endfor; ?>
    </div>
  </div>

  <!-- ========================================================== BOOKING + FORM -->
  <section class="ct-booking" id="booking-form">
    <div class="ct-shell">
      <div class="ct-booking-head">
        <div><p class="ct-label">LET'S MAKE IT HAPPEN</p><h2 class="ct-section-title ct-title-split" data-ct-split>BRING THE<br><span class="ct-outline">FYAH LIVE.</span></h2></div>
        <p class="ct-sheet">¿Estás organizando un sunset, una fiesta en un rooftop o un evento privado? Cuéntame qué tienes en mente. Podemos crear una experiencia musical cercana, potente y adaptada a tu espacio.</p>
      </div>
      <div class="ct-booking-layout">
        <div class="ct-options">
          <article class="ct-option-card ct-reveal" data-ct-parallax>
            <img src="<?= aefContactEscape($showImage) ?>" alt="Angel El Fyah durante una presentación en vivo" loading="lazy" decoding="async">
            <div class="ct-option-body"><div class="ct-option-tag">01 / FORMATO PRINCIPAL</div><h3 class="ct-option-title">SUNSET LIVE AFRO</h3><p>Barcelona desde <strong>200 €</strong> · Show de 1 hora · Voz + pistas</p></div>
          </article>
          <article class="ct-option-card ct-option-card--secondary ct-reveal" data-ct-parallax>
            <img src="<?= aefContactEscape($showImageTwo) ?>" alt="Concierto de Angel El Fyah" loading="lazy" decoding="async">
            <div class="ct-option-body"><div class="ct-option-tag">02 / BOOKING FLEXIBLE</div><h3 class="ct-option-title">ROOFTOPS & PRIVATE EVENTS</h3><p>Barcelona y Europa · Cotización según fecha, duración y ubicación</p></div>
          </article>
        </div>
        <div class="ct-form-wrap ct-reveal">
          <div class="ct-form-head">
            <div><strong>CUÉNTAME<br>TU PLAN.</strong><p>Completa los datos y prepara tu solicitud para contactar con Angel El Fyah.</p></div>
            <span class="ct-form-index">01 — 04</span>
          </div>
          <form id="ctBookingForm" novalidate>
            <div class="ct-form-grid">
              <div class="ct-field"><label for="ctName">TU NOMBRE *</label><input type="text" id="ctName" name="name" placeholder="Nombre y apellido" autocomplete="name" maxlength="100" required></div>
              <div class="ct-field"><label for="ctPhone">TU WHATSAPP *</label><input type="tel" id="ctPhone" name="phone" placeholder="+34 600 000 000" autocomplete="tel" inputmode="tel" minlength="7" maxlength="24" required></div>
              <div class="ct-field ct-field-wide"><label for="ctDate">FECHA DEL EVENTO</label><input type="date" id="ctDate" name="event_date"></div>
              <div class="ct-field ct-field-wide"><label for="ctMessage">CUÉNTAME SOBRE TU EVENTO *</label><textarea id="ctMessage" name="message" placeholder="Lugar, tipo de evento, horario, número de personas, lo que imaginas..." maxlength="1500" required></textarea></div>
            </div>
            <div class="ct-form-submit"><button class="ct-btn" type="submit">PREPARAR MI SOLICITUD <span aria-hidden="true">↗</span></button></div>
            <p class="ct-form-note">El formulario no guarda tus datos ni confirma un envío automático: abre WhatsApp o tu correo con el mensaje listo para enviarlo.</p>
            <p id="ctFormStatus" class="ct-form-status" aria-live="polite"></p>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================== CONTACT CHANNELS -->
  <section class="ct-contact-strip" id="contact-channels">
    <div class="ct-shell ct-contact-strip-grid">
      <div><p class="ct-label">FIND ME ONLINE</p><h2 class="ct-contact-strip-title ct-title-split" data-ct-split>KEEP IN<br><span class="ct-outline">TOUCH.</span></h2></div>
      <div class="ct-socials ct-reveal">
        <a href="<?= aefContactEscape($contactInstagram) ?>" target="_blank" rel="noopener noreferrer">INSTAGRAM <span>↗</span></a>
        <a href="mailto:<?= aefContactEscape($contactEmail) ?>">EMAIL <span>↗</span></a>
        <a href="<?= aefContactEscape($contactTiktok) ?>" target="_blank" rel="noopener noreferrer">TIKTOK <span>↗</span></a>
        <a href="<?= aefContactEscape($contactYoutube) ?>" target="_blank" rel="noopener noreferrer">YOUTUBE <span>↗</span></a>
      </div>
    </div>
  </section>

  <!-- ========================================================== FINAL -->
  <section class="ct-final"><div class="ct-shell ct-final-inner"><h2 class="ct-title-split" data-ct-split>READY TO<br>FEEL THE FYAH?</h2><a class="ct-btn js-contact-whatsapp" href="mailto:<?= aefContactEscape($contactEmail) ?>?subject=Show%20Angel%20El%20Fyah" data-message="Hola Angel, vi tu web y quiero cotizar un sunset en BCN para el ">RESERVAR MI SHOW <span aria-hidden="true">↗</span></a></div></section>
</main>

<!-- Se conserva el botón flotante existente; su teléfono alimenta las CTA. -->
<?php if (is_file($whatsappPath)) include $whatsappPath; ?>
<?php if (is_file($footerPath)) include $footerPath; else aefContactFallbackFooter(); ?>
</div></div>

<div id="unslate_co--overlayer"></div><div class="site-loader-wrap"><div class="site-loader"></div></div>
<?php if (is_file(__DIR__ . '/js/scripts-dist.js')): ?><script src="js/scripts-dist.js"></script><?php endif; ?>
<?php if (is_file(__DIR__ . '/js/main.js')): ?><script src="js/main.js"></script><?php endif; ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  'use strict';
  const page = document.querySelector('.ct-page');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const configuredNumber = <?= json_encode(preg_replace('/\D+/', '', $contactWhatsappNumber), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
  const artistEmail = <?= json_encode($contactEmail, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
  const standardMessage = 'Hola Angel, vi tu web y quiero cotizar un sunset en BCN para el ';

  /* Menú alternativo seguro: no requiere plugins externos. */
  const toggle = document.getElementById('ctMenuToggle');
  const mobile = document.getElementById('ctMobileLinks');
  if (toggle && mobile) {
    const setOpen = (open) => {
      mobile.classList.toggle('ct-open', open);
      toggle.setAttribute('aria-expanded', String(open));
      mobile.inert = !open;
    };
    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    mobile.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setOpen(false)));
    document.addEventListener('click', (e) => { if (!mobile.contains(e.target) && !toggle.contains(e.target)) setOpen(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
  }

  /* Obtener únicamente un número real de enlaces WhatsApp existentes. */
  function resolveWhatsappNumber() {
    if (/^\d{8,15}$/.test(configuredNumber)) return configuredNumber;
    for (const a of document.querySelectorAll('a[href]')) {
      if (a.classList.contains('js-contact-whatsapp')) continue;
      const href = a.getAttribute('href') || '';
      let number = '';
      const pathMatch = href.match(/(?:wa\.me\/|whatsapp\.com\/send\/)(\d{8,15})(?:\b|\/|\?)/i);
      if (pathMatch) number = pathMatch[1];
      if (!number && /(?:whatsapp\.com|whatsapp:)/i.test(href)) {
        try { number = new URL(href, window.location.href).searchParams.get('phone') || ''; } catch (e) {}
      }
      number = number.replace(/\D/g,'');
      if (/^\d{8,15}$/.test(number)) return number;
    }
    return '';
  }

  const whatsappNumber = resolveWhatsappNumber();
  const mailto = (message) => 'mailto:' + artistEmail + '?subject=' + encodeURIComponent('Booking / Show - Angel El Fyah') + '&body=' + encodeURIComponent(message);
  const contactUrl = (message) => whatsappNumber ? ('https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(message)) : mailto(message);
  document.querySelectorAll('.js-contact-whatsapp').forEach(a => {
    a.href = contactUrl(a.dataset.message || standardMessage);
    if (whatsappNumber) { a.target='_blank'; a.rel='noopener noreferrer'; }
    else { a.title = 'Número de WhatsApp aún no configurado; se abrirá el correo del artista'; }
  });

  /* Formulario sin falsos mensajes de éxito. */
  const form = document.getElementById('ctBookingForm');
  const status = document.getElementById('ctFormStatus');
  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      form.classList.add('ct-touched');
      if (!form.reportValidity()) return;
      const name = document.getElementById('ctName').value.trim();
      const phone = document.getElementById('ctPhone').value.trim();
      const date = document.getElementById('ctDate').value;
      const msg = document.getElementById('ctMessage').value.trim();
      if (!name || !phone || !msg) { status.textContent = 'Completa nombre, WhatsApp y mensaje.'; return; }
      const lines = [
        'Hola Angel, vi tu web y quiero cotizar un sunset en BCN para el ' + (date || '[fecha por definir]') + '.',
        '', 'Nombre: ' + name,
        'Mi WhatsApp: ' + phone,
        'Fecha del evento: ' + (date || 'Por definir'),
        'Detalles del evento: ' + msg
      ];
      const message = lines.join('\n');
      if (whatsappNumber) {
        status.textContent = 'Se abrirá WhatsApp con tu solicitud. Debes pulsar Enviar para que llegue al artista.';
        const popup = window.open(contactUrl(message), '_blank', 'noopener,noreferrer');
        if (!popup) window.location.href = contactUrl(message);
      } else {
        status.textContent = 'No hay un número de WhatsApp configurado. Abriremos tu aplicación de correo con la solicitud preparada.';
        window.location.href = mailto(message);
      }
    });
  }

  /* Construir letras sin destruir spans con colores ni saltos de línea. */
  function splitTitle(el) {
    if (!el || el.dataset.ctDone) return;
    el.dataset.ctDone = '1';
    const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
    const nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);
    let index = 0;
    nodes.forEach(node => {
      if (!node.textContent.trim()) return;
      const frag = document.createDocumentFragment();
      Array.from(node.textContent).forEach(ch => {
        if (/\s/.test(ch)) { frag.appendChild(document.createTextNode(ch)); return; }
        const span = document.createElement('span');
        span.className = 'ct-scroll-char'; span.textContent = ch;
        span.style.setProperty('--delay', Math.min(index*.033, .83) + 's');
        span.style.setProperty('--rot', (index % 2 ? -4 : 4) + 'deg');
        frag.appendChild(span); index++;
      });
      node.replaceWith(frag);
    });
  }
  const splitTitles = page.querySelectorAll('[data-ct-split]');
  splitTitles.forEach(splitTitle);
  const reveals = page.querySelectorAll('.ct-reveal,.ct-sheet,.ct-title-split');
  if (reduceMotion || !('IntersectionObserver' in window)) {
    reveals.forEach(el => el.classList.add('ct-visible'));
  } else {
    const io = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) { entry.target.classList.add('ct-visible'); io.unobserve(entry.target); }
      });
    }, {threshold:.08, rootMargin:'0px 0px -30px 0px'});
    reveals.forEach(el => io.observe(el));
  }

  /* Parallax leve, solo para dispositivos capaces. */
  if (!reduceMotion && window.matchMedia('(min-width:900px)').matches) {
    const cards = Array.from(page.querySelectorAll('[data-ct-parallax]'));
    const heroImage = page.querySelector('.ct-hero-image img');
    let raf = 0;
    function parallax() {
      raf = 0;
      for (const card of cards) {
        const rect = card.getBoundingClientRect();
        if (rect.bottom < 0 || rect.top > innerHeight) continue;
        const img = card.querySelector('img');
        if (!img) continue;
        const y = Math.max(-30, Math.min(30, (rect.top + rect.height/2 - innerHeight/2)*-.028));
        img.style.transform = `translate3d(0,${y}px,0) scale(1.04)`;
      }
      if (heroImage) {
        const y = Math.min(Math.max(scrollY,0),innerHeight)*.045;
        heroImage.style.transform = `translate3d(0,${y}px,0) scale(1.035)`;
      }
    }
    parallax();
    window.addEventListener('scroll',() => { if(!raf) raf=requestAnimationFrame(parallax); },{passive:true});
  }
});
</script>
</body></html>
