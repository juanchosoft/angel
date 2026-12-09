<?php
declare(strict_types=1);

/* ============================================================
   ANGEL EL FYAH | PRODUCCIONES
   Versión cinematográfica / responsive / SEO
   Las cinco canciones conservan sus enlaces reales de Spotify.
============================================================ */

$producciones = [
    [
        'titulo' => 'La Vibra',
        'artista' => 'Bumaia Zoul Zystem · Los Viajeros',
        'rol' => 'Compositor / Arreglista',
        'id' => '2Z55gGucqlIQ4ODquMUWbR',
        'tipo' => 'featured',
        'etiqueta' => '01 / PRIMERA SELECCIÓN'
    ],
    [
        'titulo' => 'Algo Diferente',
        'artista' => 'Liced Daniela · Zuluaga',
        'rol' => 'Compositor',
        'id' => '3qxD6zzhbK3wc7yGZyQ756',
        'tipo' => 'featured',
        'etiqueta' => '02 / SELECCIÓN DESTACADA'
    ],
    [
        'titulo' => 'Preciosa',
        'artista' => 'Juanma Bernal',
        'rol' => 'Productor',
        'id' => '6gRkBgIweTX2Kgw52qVRSq',
        'tipo' => 'middle',
        'etiqueta' => '03 / EN EL ESTUDIO'
    ],
    [
        'titulo' => 'Mala Uva',
        'artista' => 'Juanma Bernal',
        'rol' => 'Productor / Arreglista',
        'id' => '6rb3bzuxJHRT7HmYiZcnu3',
        'tipo' => 'standard',
        'etiqueta' => '04 / SELECTED WORK'
    ],
    [
        'titulo' => 'Juegos de Papel',
        'artista' => 'Juanma Bernal',
        'rol' => 'Productor / Arreglista',
        'id' => '43INc4fBJWDm0lRQnHQeig',
        'tipo' => 'standard',
        'etiqueta' => '05 / SELECTED WORK'
    ]
];

function fyahProdEscape(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* SEO específico de Producciones sin modificar el archivo global head.php. */
ob_start();
require __DIR__ . '/include/head.php';
$prodHead = (string)ob_get_clean();

$pageTitle = 'Producciones musicales | Angel El Fyah - Compositor y productor';
$pageDescription = 'Producciones de Angel El Fyah: composición, arreglos y producción musical. Escucha La Vibra, Algo Diferente, Preciosa, Mala Uva y Juegos de Papel.';
$pageUrl = 'https://angelelfyah.com/produccion.php';

$prodHead = preg_replace(
    '~<title\b[^>]*>.*?</title>~is',
    '<title>' . fyahProdEscape($pageTitle) . '</title>',
    $prodHead,
    1
) ?? $prodHead;

/* Quitar metadatos genéricos duplicados que suelen venir en head.php. */
$prodHead = preg_replace(
    '~<meta\s+(?:name|property)\s*=\s*["\'](?:description|og:title|og:description|og:url|twitter:title|twitter:description)["\'][^>]*>\s*~i',
    '',
    $prodHead
) ?? $prodHead;
$prodHead = preg_replace(
    '~<link\s+rel\s*=\s*["\']canonical["\'][^>]*>\s*~i',
    '',
    $prodHead
) ?? $prodHead;

$seoTags = "\n" .
    '<meta name="description" content="' . fyahProdEscape($pageDescription) . '">' . "\n" .
    '<link rel="canonical" href="' . fyahProdEscape($pageUrl) . '">' . "\n" .
    '<meta property="og:title" content="' . fyahProdEscape($pageTitle) . '">' . "\n" .
    '<meta property="og:description" content="' . fyahProdEscape($pageDescription) . '">' . "\n" .
    '<meta property="og:url" content="' . fyahProdEscape($pageUrl) . '">' . "\n" .
    '<meta name="twitter:title" content="' . fyahProdEscape($pageTitle) . '">' . "\n" .
    '<meta name="twitter:description" content="' . fyahProdEscape($pageDescription) . '">' . "\n";

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => $pageTitle,
    'url' => $pageUrl,
    'inLanguage' => 'es',
    'about' => ['@type' => 'MusicGroup', 'name' => 'Angel El Fyah'],
    'mainEntity' => [
        '@type' => 'ItemList',
        'itemListElement' => array_map(
            static function (array $track, int $i): array {
                return [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $track['titulo'],
                    'url' => 'https://open.spotify.com/track/' . $track['id']
                ];
            },
            $producciones,
            array_keys($producciones)
        )
    ]
];
$seoTags .= '<script type="application/ld+json">' .
    json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) .
    '</script>' . "\n";

$prodHead = preg_replace('~</head>~i', $seoTags . '</head>', $prodHead, 1) ?? $prodHead;
echo $prodHead;

function fyahProdMenu(): void
{
    $links = [
        ['index.php', 'INICIO'],
        ['lanzamiento.php', 'LANZAMIENTOS'],
        ['bio.php', 'BIOGRAFÍA'],
        ['fotos.php', 'GALERÍA'],
        ['produccion.php', 'PRODUCCIONES'],
        ['gira.php', 'SHOWS'],
        ['contacto.php', 'CONTACTO']
    ];
    ?>
    <nav class="prod-fallback-nav" aria-label="Navegación principal">
      <div class="prod-nav-inner">
        <a class="prod-nav-brand" href="index.php" aria-label="Angel El Fyah, inicio">
          <img src="images/8(1).png" alt="" width="72" height="66" onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
          <span>ANGEL EL FYAH</span>
        </a>
        <div class="prod-nav-desktop">
          <?php foreach ($links as [$href, $label]): ?>
            <a href="<?= fyahProdEscape($href) ?>" <?= $href === 'produccion.php' ? 'aria-current="page"' : '' ?>><?= fyahProdEscape($label) ?></a>
          <?php endforeach; ?>
        </div>
        <button id="prodMenuToggle" class="prod-nav-toggle" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="prodMobilePanel">
          <span></span><span></span><span></span>
        </button>
      </div>
      <div id="prodMobilePanel" class="prod-nav-mobile" inert>
        <?php foreach ($links as [$href, $label]): ?>
          <a href="<?= fyahProdEscape($href) ?>" <?= $href === 'produccion.php' ? 'aria-current="page"' : '' ?>><?= fyahProdEscape($label) ?></a>
        <?php endforeach; ?>
        <div class="prod-nav-mobile-bottom">COLOMBIA <span>✳</span> BARCELONA</div>
      </div>
    </nav>
    <?php
}

function fyahProdFooter(): void
{
    ?>
    <footer class="prod-fallback-footer">
      <div class="prod-shell prod-fallback-footer-row">
        <div>
          <p class="prod-footer-label">ANGEL EL FYAH — OFICIAL</p>
          <h2>KEEP THE FYAH<br><span>ALIVE.</span></h2>
        </div>
        <div class="prod-footer-social">
          <a href="https://www.instagram.com/angelelfyah/" target="_blank" rel="noopener noreferrer">INSTAGRAM ↗</a>
          <a href="https://open.spotify.com/artist/1Ns1QJYhsTi3kKHr2v6Apy" target="_blank" rel="noopener noreferrer">SPOTIFY ↗</a>
          <a href="https://www.youtube.com/@AngelElFyah" target="_blank" rel="noopener noreferrer">YOUTUBE ↗</a>
          <a href="mailto:angelelfyah@gmail.com">EMAIL ↗</a>
        </div>
      </div>
      <div class="prod-shell prod-footer-bottom">
        <span>© <?= date('Y') ?> Angel El Fyah · Todos los derechos reservados.</span>
        <span>Creado con amor <span class="prod-footer-heart">♥</span> por <a href="https://spidersoftware.co/" target="_blank" rel="noopener noreferrer">SpiderSoftware S.A.S.</a> · Medellín, Colombia</span>
      </div>
    </footer>
    <?php
}

/* URL válida incluso si aún no se detecta el número del botón flotante. */
$whatsappMensaje = 'Hola Angel, vi tu web y quiero que produzcas mi tema. Quisiera recibir información y una cotización.';
$whatsappFallback = 'https://wa.me/?text=' . rawurlencode($whatsappMensaje);
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Manrope:wght@400;500;600;700;800&display=swap');
:root{
  --prod-bg:#070707;--prod-bg2:#10100e;--prod-acid:#d8ff3e;
  --prod-fire:#ff5a1f;--prod-cream:#f8f3eb;--prod-muted:#97938b;
  --prod-line:rgba(255,255,255,.12);--prod-ease:cubic-bezier(.19,.8,.22,1)
}
html{scroll-behavior:smooth;background:var(--prod-bg)}
body{margin:0;background:var(--prod-bg)!important;color:var(--prod-cream);font-family:'Manrope',Arial,sans-serif;-webkit-font-smoothing:antialiased;overflow-x:hidden}
body::selection,.prod-page ::selection{background:var(--prod-acid);color:#070707}
.prod-page,.prod-page *,.prod-fallback-nav,.prod-fallback-nav *,.prod-fallback-footer,.prod-fallback-footer *{box-sizing:border-box}
.prod-page{width:100%;overflow:hidden;background:#070707;color:#fff}
.prod-shell{width:min(1290px,calc(100% - 60px));margin-inline:auto}
.prod-page a,.prod-fallback-nav a,.prod-fallback-footer a{text-decoration:none!important}
.prod-page button{font:inherit}
.lines-wrap{display:none!important}
.unslate_co--site-wrap,.unslate_co--site-inner{background:#070707!important}
.prod-ink{color:var(--prod-acid)}
.prod-outline{color:transparent!important;-webkit-text-stroke:1.4px rgba(255,255,255,.78)}
.prod-kicker{display:flex;align-items:center;gap:12px;color:var(--prod-acid);font-size:10px;font-weight:800;letter-spacing:2.8px;text-transform:uppercase}
.prod-kicker::before{content:'';display:block;height:1px;width:34px;background:currentColor;flex-shrink:0}
.prod-font-display{font-family:'Bebas Neue','Arial Narrow',Impact,sans-serif;font-weight:400;letter-spacing:-.018em;line-height:.83}

/* NAV propio solo si no está disponible include/menu.php */
.prod-fallback-nav{position:fixed;inset:0 0 auto;z-index:9899;background:rgba(7,7,7,.7);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border-bottom:1px solid rgba(255,255,255,.12)}
.prod-nav-inner{width:min(1290px,calc(100% - 60px));min-height:90px;margin:auto;display:flex;align-items:center;justify-content:space-between;gap:30px}
.prod-nav-brand{display:flex;align-items:center;gap:10px;color:#fff!important;font-family:'Bebas Neue',Impact,sans-serif;font-size:23px;letter-spacing:.055em;white-space:nowrap}
.prod-nav-brand img{display:block;width:auto;height:70px;max-width:105px;object-fit:contain}
.prod-nav-brand span{display:none}
.prod-nav-desktop{display:flex;align-items:center;gap:clamp(12px,1.8vw,26px)}
.prod-nav-desktop a{font-size:10px;font-weight:800;letter-spacing:1.15px;color:#ddd!important;position:relative;white-space:nowrap}
.prod-nav-desktop a::after{content:'';position:absolute;left:0;right:100%;bottom:-9px;height:2px;background:var(--prod-acid);transition:right .35s}
.prod-nav-desktop a:is(:hover,[aria-current="page"])::after{right:0}
.prod-nav-desktop a:is(:hover,[aria-current="page"]){color:#fff!important}
.prod-nav-toggle{display:none;border:1px solid rgba(255,255,255,.2);background:#161616;width:46px;height:46px;border-radius:13px;align-items:center;justify-content:center;flex-direction:column;gap:5px;cursor:pointer}
.prod-nav-toggle span{width:20px;height:2px;background:#fff;transition:transform .3s,opacity .3s}
.prod-nav-mobile{display:none}

/* HERO */
.prod-hero{min-height:96svh;position:relative;isolation:isolate;display:flex;align-items:end;background:#080808}
.prod-hero-media{position:absolute;inset:0;z-index:-3;overflow:hidden}
.prod-hero-media img{display:block;width:100%;height:100%;object-fit:cover;object-position:center 35%;transform:scale(1.085);animation:prodHeroZoom 13s ease-out forwards}
@keyframes prodHeroZoom{to{transform:scale(1.025)}}
.prod-hero::before{content:'';position:absolute;inset:0;z-index:-2;background:linear-gradient(90deg,rgba(0,0,0,.91) 0%,rgba(0,0,0,.68) 42%,rgba(0,0,0,.20) 78%),linear-gradient(0deg,#070707 0%,rgba(0,0,0,.6) 22%,transparent 65%)}
.prod-hero::after{content:'';position:absolute;inset:0;z-index:-1;pointer-events:none;background:radial-gradient(circle at 78% 54%,rgba(255,90,31,.16),transparent 30%)}
.prod-hero-logo{position:absolute;z-index:-1;width:min(38vw,470px);right:4%;top:11%;opacity:.1;filter:drop-shadow(0 0 34px rgba(255,94,24,.65));animation:prodLogoDown 1.45s var(--prod-ease) both,prodLogoFloat 6s ease-in-out 1.5s infinite}
@keyframes prodLogoDown{0%{transform:translateY(-220px) rotate(-10deg) scale(.75);opacity:0}70%{transform:translateY(18px) rotate(2deg) scale(1.035);opacity:.11}100%{transform:translateY(0) rotate(0) scale(1);opacity:.1}}
@keyframes prodLogoFloat{50%{transform:translateY(-14px)}}
/* El hero utiliza el mismo eje visual centrado de INDEX / BIO / GALERÍA.
   Antes width:100% anulaba el ancho de .prod-shell y pegaba el título a x=0. */
.prod-hero-content.prod-shell{
  position:relative;
  z-index:3;
  width:min(1100px,calc(100% - 52px));
  max-width:1100px;
  margin-inline:auto;
  padding:170px 0 87px;
}
.prod-hero-h1{margin:29px 0 35px;font-size:clamp(90px,15.5vw,235px);max-width:1050px}
.prod-hero-row{display:block;white-space:nowrap}
.prod-hero-char{display:inline-block;opacity:0;transform:translate3d(0,-155px,0) rotate(var(--rot,-5deg)) scale(.85);filter:blur(11px);animation:prodDrop 1.03s var(--prod-ease) forwards;animation-delay:var(--delay,0s);transform-origin:center bottom}
@keyframes prodDrop{0%{opacity:0;transform:translate3d(0,-155px,0) rotate(var(--rot,-5deg)) scale(.85);filter:blur(11px)}60%{opacity:1;transform:translate3d(0,18px,0) rotate(1deg) scale(1.03);filter:blur(0)}78%{transform:translateY(-6px) rotate(-.6deg) scale(.99)}100%{opacity:1;transform:translate3d(0,0,0) rotate(0) scale(1);filter:blur(0)}}
.prod-fire .prod-hero-char{color:#fff9ef;text-shadow:0 0 12px rgba(255,164,62,.5),0 0 38px rgba(255,84,21,.35)}
.prod-hero-description{position:relative;overflow:hidden;width:min(625px,100%);border-left:2px solid var(--prod-acid);padding:21px 25px;background:linear-gradient(90deg,rgba(255,255,255,.06),transparent);opacity:0;clip-path:inset(0 100% 0 0);transform:translateY(23px);animation:prodSheet 1.15s var(--prod-ease) 1.07s forwards}
.prod-hero-description::after{content:'';position:absolute;inset:0 auto 0 -20%;width:16%;background:linear-gradient(90deg,transparent,rgba(216,255,62,.5),transparent);filter:blur(8px);animation:prodSheetLight 1.25s ease 1.25s forwards}
@keyframes prodSheet{to{opacity:1;clip-path:inset(0);transform:translateY(0)}}
@keyframes prodSheetLight{to{left:125%}}
.prod-hero-description p{margin:0;color:rgba(255,255,255,.82);font-size:clamp(14px,1.5vw,17px);line-height:1.85}
.prod-hero-description strong{color:#fff}
.prod-hero-bottom{display:flex;flex-wrap:wrap;align-items:center;gap:25px;margin-top:30px}
.prod-hero-bottom span{font-size:10px;font-weight:800;letter-spacing:1.9px;color:rgba(255,255,255,.7);text-transform:uppercase}
.prod-hero-bottom span::before{content:'✳';color:var(--prod-fire);margin-right:9px}
.prod-scroll-cue{position:absolute;right:5%;bottom:33px;color:#ddd;font-size:9px;letter-spacing:2.3px;text-transform:uppercase;writing-mode:vertical-rl;display:flex;align-items:center;gap:16px}
.prod-scroll-cue::after{content:'';height:63px;width:1px;background:linear-gradient(var(--prod-acid),transparent)}

/* CINTA */
.prod-ticker{background:var(--prod-acid);color:#030303;position:relative;z-index:3;overflow:hidden;transform:rotate(-.6deg) scale(1.02);padding:14px 0}
.prod-ticker-track{width:max-content;display:flex;animation:prodTicker 33s linear infinite}
.prod-ticker-track>span{white-space:nowrap;font-family:'Bebas Neue',Impact,sans-serif;font-size:27px;letter-spacing:.035em;line-height:1;padding-right:30px}
.prod-ticker b{margin:0 25px;font-family:'Manrope',sans-serif;font-size:13px;vertical-align:middle}
@keyframes prodTicker{to{transform:translateX(-50%)}}

/* PORTADA SECTION */
.prod-intro{padding:125px 0 75px;background:radial-gradient(circle at 90% 10%,rgba(216,255,62,.045),transparent 25%),#070707}
.prod-title{margin:20px 0 0;font-size:clamp(70px,9.5vw,145px)}
.prod-title-line{display:block;white-space:nowrap}
.prod-section-lead{max-width:620px;color:var(--prod-muted);font-size:clamp(14px,1.5vw,17px);line-height:1.9;margin:26px 0 0}
.prod-intro-grid{display:flex;justify-content:space-between;align-items:end;gap:35px}
.prod-counter{border-left:1px solid rgba(216,255,62,.45);padding-left:28px;min-width:145px}
.prod-counter strong{display:block;color:#fff;font-family:'Bebas Neue',sans-serif;font-size:70px;line-height:.9}
.prod-counter small{color:var(--prod-acid);font-size:9px;letter-spacing:2.4px;font-weight:800}

/* scroll titles, sheets */
.prod-scroll-char{display:inline-block;opacity:0;filter:blur(9px);transform:translateY(-115px) rotate(var(--scroll-rot,-5deg)) scale(.88);transition:opacity .75s ease,transform .95s var(--prod-ease),filter .8s;transition-delay:var(--scroll-delay,0s)}
.prod-split-title.is-visible .prod-scroll-char{opacity:1;filter:blur(0);transform:translateY(0) rotate(0) scale(1)}
.prod-sheet{position:relative;opacity:0;transform:translateY(35px);clip-path:inset(0 100% 0 0);transition:clip-path 1.1s var(--prod-ease),opacity .8s ease,transform 1s var(--prod-ease)}
.prod-sheet.is-visible{opacity:1;transform:none;clip-path:inset(0)}
.prod-sheet::after{content:'';pointer-events:none;position:absolute;left:-30%;top:0;bottom:0;width:17%;background:linear-gradient(90deg,transparent,rgba(216,255,62,.18),transparent);filter:blur(9px)}
.prod-sheet.is-visible::after{animation:prodSheetLight 1.25s ease .1s forwards}

/* GRID / CARDS */
.prod-work-section{position:relative;padding:25px 0 125px;background:#070707}
.prod-work-grid{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:24px}
.prod-work-card{grid-column:span 6;position:relative;overflow:hidden;min-height:580px;isolation:isolate;border-radius:25px;border:1px solid rgba(255,255,255,.12);background:#111;opacity:0;transform:translate3d(var(--entrance-x,0px),76px,0) scale(.94);clip-path:inset(8% 5% round 23px);transition:opacity .9s ease,transform 1.05s var(--prod-ease),clip-path 1.1s var(--prod-ease),border-color .35s ease,box-shadow .45s ease;will-change:transform}
.prod-work-card:nth-child(even){--entrance-x:65px}
.prod-work-card:nth-child(odd){--entrance-x:-65px}
.prod-work-card.is-visible{opacity:1;clip-path:inset(0 round 23px);transform:translate3d(0,0,0) scale(1)}
.prod-work-card.is-visible:hover{border-color:rgba(216,255,62,.35);box-shadow:0 27px 75px rgba(0,0,0,.45)}
.prod-work-card--middle{grid-column:span 12;min-height:440px}
.prod-card-backdrop{position:absolute;inset:0;pointer-events:none;z-index:-1;background:radial-gradient(circle at 12% 10%,rgba(255,90,31,.18),transparent 35%),radial-gradient(circle at 90% 92%,rgba(216,255,62,.10),transparent 29%),linear-gradient(130deg,#161514,#090909)}
.prod-work-card:nth-child(2) .prod-card-backdrop{background:radial-gradient(circle at 85% 15%,rgba(216,255,62,.12),transparent 40%),radial-gradient(circle at 0% 80%,rgba(255,90,31,.14),transparent 30%),#111}
.prod-work-card:nth-child(3) .prod-card-backdrop{background:radial-gradient(circle at 76% 55%,rgba(255,90,31,.2),transparent 35%),#0f1010}
.prod-disc{pointer-events:none;position:absolute;right:-95px;top:15px;width:390px;height:390px;border-radius:50%;border:1px solid rgba(255,255,255,.08);opacity:.65;background:repeating-radial-gradient(circle at 50%,transparent 0,transparent 9px,rgba(255,255,255,.045) 10px,transparent 11px),radial-gradient(circle,#161616 0 12%,#050505 13% 36%,#111 40% 100%);box-shadow:0 0 0 35px rgba(255,255,255,.012);transform:rotate(0deg);animation:prodVinylSpin 35s linear infinite}
.prod-disc::after{content:'';position:absolute;left:47%;top:47%;width:6%;height:6%;border-radius:50%;background:var(--prod-fire);box-shadow:0 0 0 12px rgba(255,90,31,.13)}
@keyframes prodVinylSpin{to{transform:rotate(360deg)}}
.prod-card-number{position:absolute;top:35px;left:38px;color:var(--prod-acid);font-size:9px;font-weight:900;letter-spacing:2.2px;text-transform:uppercase}
.prod-card-vertical{position:absolute;top:35px;right:35px;writing-mode:vertical-rl;color:rgba(255,255,255,.47);font-size:9px;letter-spacing:3px;font-weight:800}
.prod-card-content{position:relative;z-index:1;padding:112px 38px 36px;display:flex;flex-direction:column;min-height:inherit}
.prod-card-subtitle{color:var(--prod-fire);font-size:10px;letter-spacing:1.8px;font-weight:900;text-transform:uppercase}
.prod-card-title{margin:11px 0 16px;font-size:clamp(58px,6vw,98px);line-height:.85;max-width:85%;text-wrap:balance}
.prod-work-card--middle .prod-card-title{font-size:clamp(72px,7vw,115px)}
.prod-card-artist{margin:0;color:rgba(255,255,255,.59);font-size:12px;line-height:1.65}
.prod-role{display:inline-flex;align-items:center;gap:8px;max-width:100%;margin-top:21px;padding:11px 14px;border:1px solid rgba(216,255,62,.25);background:rgba(216,255,62,.07);border-radius:100px;color:#fff;font-size:10px;font-weight:800;letter-spacing:.3px}
.prod-role::before{content:'✳';color:var(--prod-acid)}
.prod-card-player{margin-top:auto;padding-top:35px;position:relative;z-index:4}
.prod-card-player iframe{display:block;width:100%;height:152px;border:0;border-radius:13px;background:#242424}
.prod-player-placeholder{min-height:152px;border-radius:13px;background:linear-gradient(90deg,#20201e,#2d2d2b,#20201e);background-size:200% 100%;animation:prodSkeleton 1.8s linear infinite;display:flex;align-items:center;justify-content:center;color:#aaa;font-size:10px;font-weight:800;letter-spacing:1.7px}
@keyframes prodSkeleton{to{background-position:-200% 0}}
.prod-card-footer{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-top:18px}
.prod-spotify-label{color:#97938e;font-size:10px;font-weight:700}
.prod-spotify-link{color:#fff!important;font-size:10px;font-weight:900;letter-spacing:1.2px;text-transform:uppercase;white-space:nowrap;transition:color .2s ease}
.prod-spotify-link:hover{color:var(--prod-acid)!important}
.prod-work-card--middle .prod-card-content{padding-top:66px}
.prod-work-card--middle .prod-card-body{max-width:550px}
.prod-work-card--middle .prod-card-player{max-width:720px}
.prod-card-shine{position:absolute;z-index:2;inset:-20% auto -20% -55%;width:27%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.09),transparent);pointer-events:none;transform:skewX(-18deg);transition:left .85s ease}
.prod-work-card:hover .prod-card-shine{left:145%}

/* STATS / MANIFESTO */
.prod-manifesto{position:relative;isolation:isolate;overflow:hidden;padding:105px 0;background:var(--prod-fire)}
.prod-manifesto::before{content:'FYAH';position:absolute;right:-3%;bottom:-140px;font-family:'Bebas Neue',sans-serif;font-size:min(30vw,430px);color:rgba(0,0,0,.055);z-index:-1}
.prod-manifesto-line{display:flex;align-items:center;justify-content:space-between;gap:45px}
.prod-manifesto h2{font-size:clamp(71px,10vw,148px);margin:0;max-width:900px;color:#fff}
.prod-manifesto h2 .prod-accent{color:var(--prod-acid)}
.prod-manifesto-description{width:230px;flex-shrink:0;font-size:13px;line-height:1.9;color:rgba(255,255,255,.82)}

/* BIG CTA */
.prod-cta{position:relative;overflow:hidden;padding:118px 0 130px;background:radial-gradient(circle at 50% 100%,rgba(216,255,62,.07),transparent 32%),#090909}
.prod-cta-title{max-width:1030px;margin:23px 0 28px;font-size:clamp(76px,10vw,150px)}
.prod-cta-description{max-width:630px;margin:0 0 32px;color:var(--prod-muted);line-height:1.85;font-size:15px}
.prod-cta-button{position:relative;isolation:isolate;width:100%;min-height:118px;display:flex!important;align-items:center;justify-content:space-between;gap:25px;padding:22px 35px;background:var(--prod-acid);color:#070707!important;border-radius:24px;overflow:hidden;transition:transform .4s var(--prod-ease),box-shadow .3s ease}
.prod-cta-button::after{content:'';position:absolute;z-index:-1;right:-80px;top:-130px;width:390px;height:390px;background:rgba(255,255,255,.27);border-radius:50%;transform:scale(.6);transition:transform .65s ease}
.prod-cta-button:hover{transform:translateY(-6px);box-shadow:0 30px 75px rgba(216,255,62,.17);color:#070707!important}
.prod-cta-button:hover::after{transform:scale(1.2)}
.prod-cta-button small{display:block;font-size:10px;font-weight:900;letter-spacing:2px;margin-bottom:8px}
.prod-cta-button strong{display:block;font-family:'Bebas Neue',sans-serif;font-size:clamp(39px,5.8vw,82px);font-weight:400;line-height:.88}
.prod-cta-icon{width:68px;height:68px;border-radius:50%;display:grid;place-items:center;background:#070707;color:#fff;font-size:29px;flex:0 0 68px}
.prod-cta-end{display:flex;flex-wrap:wrap;gap:22px;margin-top:24px;color:#86817b;font-weight:800;font-size:9px;letter-spacing:1.4px;text-transform:uppercase}
.prod-cta-end span::before{content:'✳';margin-right:7px;color:var(--prod-fire)}

/* FALLBACK FOOTER */
.prod-fallback-footer{background:#050505;border-top:1px solid var(--prod-line);padding:75px 0 25px}
.prod-fallback-footer-row{display:flex;justify-content:space-between;align-items:end;gap:40px}
.prod-footer-label{font-size:10px;color:var(--prod-acid);font-weight:800;letter-spacing:2.3px;margin:0 0 20px}
.prod-fallback-footer h2{font-family:'Bebas Neue',sans-serif;font-size:clamp(68px,8vw,115px);font-weight:400;line-height:.8;margin:0;color:#fff}
.prod-fallback-footer h2 span{color:transparent;-webkit-text-stroke:1px #ddd}
.prod-footer-social{display:grid;grid-template-columns:repeat(2,1fr);gap:13px 22px}
.prod-footer-social a{color:#eee!important;font-size:10px;font-weight:800;letter-spacing:1px}
.prod-footer-social a:hover{color:var(--prod-acid)!important}
.prod-footer-bottom{display:flex;gap:15px;justify-content:space-between;flex-wrap:wrap;border-top:1px solid var(--prod-line);padding-top:24px;margin-top:55px;color:#85817c;font-size:11px;line-height:1.7}
.prod-footer-bottom a{color:#fff!important;font-weight:800}
.prod-footer-heart{color:var(--prod-fire);font-size:16px}

/* RESPONSIVE */
@media(max-width:1120px){.prod-nav-desktop{display:none}.prod-nav-toggle{display:flex}.prod-nav-mobile{display:flex;position:fixed;inset:90px 14px auto;max-height:calc(100svh - 105px);overflow-y:auto;flex-direction:column;gap:7px;padding:26px 22px;background:#080808;border:1px solid var(--prod-line);border-radius:20px;box-shadow:0 24px 65px rgba(0,0,0,.65);opacity:0;visibility:hidden;transform:translateY(-18px);transition:.3s var(--prod-ease)}.prod-nav-mobile.is-open{opacity:1;visibility:visible;transform:none}.prod-nav-mobile a{font-family:'Bebas Neue',sans-serif;font-size:31px;color:#fff!important;line-height:1.1;padding:8px 5px}.prod-nav-mobile a[aria-current="page"]{color:var(--prod-acid)!important}.prod-nav-mobile-bottom{border-top:1px solid var(--prod-line);padding-top:20px;margin-top:8px;color:#aaa;font-size:10px;letter-spacing:2px;font-weight:800}.prod-nav-mobile-bottom span{color:var(--prod-acid);margin:0 10px}}
@media(max-width:900px){.prod-work-card{grid-column:span 6;min-height:570px}.prod-work-card--middle{grid-column:span 12;min-height:420px}.prod-card-title{font-size:clamp(53px,7vw,80px)}.prod-card-content{padding-inline:27px}.prod-disc{width:270px;height:270px;right:-90px;top:65px}.prod-manifesto-line{display:block}.prod-manifesto-description{width:auto;max-width:580px;margin:30px 0 0}.prod-hero-h1{font-size:clamp(84px,17vw,160px)}}
@media(max-width:700px){.prod-shell,.prod-nav-inner{width:calc(100% - 36px)}.prod-nav-inner{min-height:76px}.prod-nav-brand img{height:58px}.prod-nav-mobile{top:76px;max-height:calc(100svh - 89px)}.prod-hero{min-height:88svh}.prod-hero-media img{object-position:62% center}.prod-hero::before{background:linear-gradient(0deg,#070707 0%,rgba(0,0,0,.86) 40%,rgba(0,0,0,.38) 85%)}.prod-hero-content{padding:124px 0 61px}.prod-hero-logo{width:200px;top:96px;right:-45px}.prod-hero-h1{font-size:clamp(77px,22vw,129px);line-height:.76;letter-spacing:-.01em;margin-top:24px}.prod-hero-description{padding:14px 17px 14px 19px}.prod-hero-description p{font-size:13px}.prod-hero-bottom{gap:10px 17px}.prod-hero-bottom span{font-size:8px}.prod-scroll-cue{display:none}.prod-ticker-track>span{font-size:23px}.prod-intro{padding:80px 0 50px}.prod-intro-grid{display:block}.prod-title{font-size:clamp(69px,18vw,100px)}.prod-counter{margin-top:35px}.prod-work-grid{grid-template-columns:1fr;gap:18px}.prod-work-card,.prod-work-card--middle{grid-column:1;min-height:535px;transform:translateY(75px) scale(.95);--entrance-x:0px}.prod-work-card.is-visible{transform:none}.prod-card-number{left:23px;top:25px}.prod-card-vertical{right:20px;top:26px}.prod-card-content,.prod-work-card--middle .prod-card-content{padding:95px 22px 24px}.prod-card-title,.prod-work-card--middle .prod-card-title{font-size:clamp(56px,15vw,84px);max-width:100%}.prod-role{font-size:9px}.prod-work-section{padding-bottom:75px}.prod-disc{width:260px;height:260px;right:-120px;top:35px}.prod-card-footer{gap:9px}.prod-spotify-link,.prod-spotify-label{font-size:9px}.prod-manifesto{padding:73px 0}.prod-manifesto h2{font-size:clamp(69px,18vw,115px)}.prod-cta{padding:76px 0 90px}.prod-cta-title{font-size:clamp(75px,17vw,111px)}.prod-cta-description{font-size:13px}.prod-cta-button{padding:24px 20px;min-height:130px;align-items:end;border-radius:20px}.prod-cta-button strong{font-size:clamp(37px,10vw,57px)}.prod-cta-icon{height:50px;width:50px;flex-basis:50px;font-size:23px}.prod-fallback-footer-row{display:block}.prod-footer-social{margin-top:40px;max-width:300px}.prod-footer-bottom{margin-top:34px}}
/* Alineación responsive: el contenido nunca toca el borde del dispositivo. */
@media(max-width:700px){
  .prod-hero-content.prod-shell{
    width:calc(100% - 40px);
    max-width:none;
    padding:124px 0 61px;
  }
}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}.prod-page *, .prod-page *::before, .prod-page *::after, .prod-fallback-nav *, .prod-fallback-footer *{animation:none!important;transition:none!important}.prod-hero-char,.prod-scroll-char,.prod-work-card,.prod-sheet,.prod-hero-description{opacity:1!important;filter:none!important;transform:none!important;clip-path:none!important}}
</style>
<body data-spy="scroll" data-target=".site-nav-target" data-offset="200">

<div class="unslate_co--site-wrap">
<div class="unslate_co--site-inner">
<?php
/* Reutilizar el menú global si existe, sin warnings si falta. */
if (is_file(__DIR__ . '/include/menu.php')) {
    include __DIR__ . '/include/menu.php';
} else {
    fyahProdMenu();
}
?>
<main class="prod-page" id="main-content">
  <section class="prod-hero" aria-labelledby="prodHeroHeading">
    <div class="prod-hero-media" aria-hidden="true"><img src="images/ANGEL EL FYAH-BANNER.jpg" alt="" fetchpriority="high" decoding="async"></div>
    <img class="prod-hero-logo" src="images/8(1).png" alt="" aria-hidden="true" decoding="async">
    <div class="prod-hero-content prod-shell">
      <div class="prod-kicker">Producciones · Creative Studio · Angel El Fyah</div>
      <h1 class="prod-hero-h1 prod-font-display" id="prodHeroHeading" aria-label="Behind the sound">
        <?php
        $wordRows = [
            ['BEHIND', 'prod-fire', 0.02],
            ['THE', '', .36],
            ['SOUND', 'prod-outline', .56]
        ];
        foreach ($wordRows as [$word, $class, $baseDelay]):
        ?>
          <span class="prod-hero-row <?= fyahProdEscape($class) ?>" aria-hidden="true">
          <?php foreach (str_split($word) as $i => $letter): ?>
            <span class="prod-hero-char" style="--delay:<?= number_format($baseDelay + $i * .063, 3, '.', '') ?>s;--rot:<?= $i % 2 ? '5' : '-6' ?>deg"><?= $letter ?></span>
          <?php endforeach; ?>
          </span>
        <?php endforeach; ?>
      </h1>
      <div class="prod-hero-description">
        <p>Además de mi proyecto como <strong>Angel El Fyah</strong>, he participado como <strong>productor/compositor en +30 canciones para otros artistas.</strong></p>
      </div>
      <div class="prod-hero-bottom" aria-label="Especialidades"><span>Composición</span><span>Arreglos</span><span>Producción musical</span></div>
    </div>
    <div class="prod-scroll-cue" aria-hidden="true">DESCUBRE EL SONIDO</div>
  </section>

  <div class="prod-ticker" aria-hidden="true">
    <div class="prod-ticker-track">
      <?php for ($i=0;$i<2;$i++): ?>
      <span>PRODUCCIÓN MUSICAL <b>✳</b> REGGAE <b>✳</b> DANCEHALL <b>✳</b> AFROBEAT <b>✳</b> COMPOSICIÓN <b>✳</b> EL FYAH SOUND <b>✳</b></span>
      <?php endfor; ?>
    </div>
  </div>

  <section class="prod-intro" id="producciones">
    <div class="prod-shell prod-intro-grid">
      <div>
        <div class="prod-kicker">01 / Selected productions</div>
        <h2 class="prod-title prod-font-display prod-split-title" data-prod-split aria-label="Producciones seleccionadas">
          <span class="prod-title-line">PRODUC</span>
          <span class="prod-title-line prod-outline">CIONES.</span>
        </h2>
        <p class="prod-section-lead prod-sheet">Canciones hechas con intención, identidad y emoción. Una selección de trabajos donde la composición, los arreglos y la producción están al servicio del sonido de cada artista.</p>
      </div>
      <div class="prod-counter prod-sheet"><strong>+30</strong><small>CANCIONES / CRÉDITOS</small></div>
    </div>
  </section>

  <section class="prod-work-section" aria-label="Selección de trabajos musicales">
    <div class="prod-shell prod-work-grid">
      <?php foreach ($producciones as $index => $produccion):
        $trackId = $produccion['id'];
        $trackUrl = 'https://open.spotify.com/track/' . $trackId;
        $embedUrl = 'https://open.spotify.com/embed/track/' . $trackId . '?utm_source=generator';
        $isMiddle = $produccion['tipo'] === 'middle';
      ?>
      <article class="prod-work-card <?= $isMiddle ? 'prod-work-card--middle' : '' ?>" data-prod-card>
        <div class="prod-card-backdrop" aria-hidden="true"></div>
        <div class="prod-disc" aria-hidden="true"></div>
        <div class="prod-card-shine" aria-hidden="true"></div>
        <div class="prod-card-number"><?= fyahProdEscape($produccion['etiqueta']) ?></div>
        <div class="prod-card-vertical" aria-hidden="true">ANGEL EL FYAH · STUDIO</div>
        <div class="prod-card-content">
          <div class="prod-card-body">
            <div class="prod-card-subtitle">SELECTED WORK <span aria-hidden="true">✳</span></div>
            <h3 class="prod-card-title prod-font-display"><?= fyahProdEscape($produccion['titulo']) ?></h3>
            <p class="prod-card-artist">Interpretado por: <?= fyahProdEscape($produccion['artista']) ?></p>
            <div class="prod-role">Rol: <?= fyahProdEscape($produccion['rol']) ?></div>
          </div>
          <div class="prod-card-player" data-spotify-wrap>
            <div class="prod-player-placeholder" aria-hidden="true">CARGANDO SPOTIFY...</div>
            <iframe
              data-spotify-src="<?= fyahProdEscape($embedUrl) ?>"
              title="Reproducir <?= fyahProdEscape($produccion['titulo']) ?> en Spotify"
              width="100%" height="152"
              allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
              loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
              style="display:none"
            ></iframe>
            <div class="prod-card-footer">
              <span class="prod-spotify-label">ESCUCHA EN SPOTIFY</span>
              <a class="prod-spotify-link" href="<?= fyahProdEscape($trackUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Abrir <?= fyahProdEscape($produccion['titulo']) ?> en Spotify">ABRIR CANCIÓN ↗</a>
            </div>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="prod-manifesto" aria-label="El sonido FYAH">
    <div class="prod-shell prod-manifesto-line">
      <div>
        <div class="prod-kicker" style="color:#070707">02 / Creative philosophy</div>
        <h2 class="prod-font-display prod-split-title" data-prod-split>NO SOLO<br>HAGO MÚSICA.<br><span class="prod-accent">CREO SONIDOS.</span></h2>
      </div>
      <p class="prod-manifesto-description prod-sheet">Cada producción es un universo diferente. Desde una idea y una melodía hasta un sonido con personalidad propia.</p>
    </div>
  </section>

  <section class="prod-cta" id="booking-produccion">
    <div class="prod-shell">
      <div class="prod-kicker">03 / Let's create</div>
      <h2 class="prod-cta-title prod-font-display prod-split-title" data-prod-split>¿TIENES<br>UNA IDEA?<br><span class="prod-outline">HAGÁMOSLA<br>SONAR.</span></h2>
      <p class="prod-cta-description prod-sheet">¿Quieres que produzca tu tema? Escríbeme. Hablemos de composición, arreglos, sonido y de cómo darle vida a tu próxima canción.</p>
      <a class="prod-cta-button" id="prodWhatsappCTA" href="<?= fyahProdEscape($whatsappFallback) ?>" target="_blank" rel="noopener noreferrer" aria-label="Quiero que Angel El Fyah produzca mi tema, escribir por WhatsApp">
        <span><small>BOOKING DE PRODUCCIÓN · WHATSAPP</small><strong>¿QUIERES QUE PRODUZCA<br>TU TEMA? ESCRÍBEME</strong></span>
        <span class="prod-cta-icon" aria-hidden="true">↗</span>
      </a>
      <div class="prod-cta-end"><span>Composición</span><span>Producción</span><span>Arreglos</span><span>Colaboraciones</span></div>
    </div>
  </section>
</main>

<?php
if (is_file(__DIR__ . '/include/whatsapp.php')) {
    include __DIR__ . '/include/whatsapp.php';
}
if (is_file(__DIR__ . '/include/footer.php')) {
    include __DIR__ . '/include/footer.php';
} else {
    fyahProdFooter();
}
?>
</div></div>

<div id="unslate_co--overlayer"></div>
<div class="site-loader-wrap"><div class="site-loader"></div></div>
<script src="js/scripts-dist.js"></script>
<script src="js/main.js"></script>
<script>
(function(){
 'use strict';
 const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
 const hasObserver = 'IntersectionObserver' in window;
 const hero = document.querySelector('.prod-hero');
 const heroImg = document.querySelector('.prod-hero-media img');

 /* MENÚ RESPALDO */
 const toggle = document.getElementById('prodMenuToggle');
 const panel = document.getElementById('prodMobilePanel');
 const closeMenu = () => {
   if (!panel || !toggle) return;
   panel.classList.remove('is-open');
   panel.setAttribute('inert','');
   toggle.setAttribute('aria-expanded','false');
   toggle.setAttribute('aria-label','Abrir menú');
 };
 if (toggle && panel) {
   toggle.addEventListener('click', () => {
     const opened = !panel.classList.contains('is-open');
     panel.classList.toggle('is-open',opened);
     if (opened) panel.removeAttribute('inert');
     else panel.setAttribute('inert','');
     toggle.setAttribute('aria-expanded',String(opened));
     toggle.setAttribute('aria-label',opened?'Cerrar menú':'Abrir menú');
   });
   panel.querySelectorAll('a').forEach(a => a.addEventListener('click',closeMenu));
   document.addEventListener('keydown', ev => {if(ev.key==='Escape')closeMenu()});
   document.addEventListener('pointerdown', ev=>{
     if(!panel.contains(ev.target) && !toggle.contains(ev.target)) closeMenu();
   });
 }

 /* TEXTO LETRA POR LETRA AL SCROLL; conserva spans de color y saltos BR */
 const titles = document.querySelectorAll('[data-prod-split]');
 titles.forEach(title => {
   let index = 0;
   const walker = document.createTreeWalker(title,NodeFilter.SHOW_TEXT);
   const nodes=[];
   while(walker.nextNode()) nodes.push(walker.currentNode);
   nodes.forEach(node => {
     const text = node.nodeValue;
     if (!text || !text.trim()) return;
     const frag = document.createDocumentFragment();
     for (const char of Array.from(text)) {
       if (/\s/.test(char)) {frag.appendChild(document.createTextNode(' '));continue;}
       const span=document.createElement('span');
       span.className='prod-scroll-char';
       span.textContent=char;
       span.style.setProperty('--scroll-delay',Math.min(index*.031,.85)+'s');
       span.style.setProperty('--scroll-rot',(index%2?-5:5)+'deg');
       frag.appendChild(span);
       index++;
     }
     node.replaceWith(frag);
   });
 });

 const targets=document.querySelectorAll('.prod-work-card,.prod-sheet,.prod-split-title');
 if (reduced || !hasObserver) targets.forEach(el=>el.classList.add('is-visible'));
 else {
   const reveal=new IntersectionObserver((entries,observer)=>{
     entries.forEach(entry=>{
       if(entry.isIntersecting) {
         entry.target.classList.add('is-visible');
         observer.unobserve(entry.target);
       }
     });
   },{threshold:.12,rootMargin:'0px 0px -32px 0px'});
   targets.forEach(el=>reveal.observe(el));
 }

 /* SPOTIFY: reproducir/descargar iframe sólo cuando la tarjeta se aproxima */
 const players = document.querySelectorAll('[data-spotify-wrap]');
 function loadSpotify(wrap){
   const iframe=wrap.querySelector('iframe[data-spotify-src]');
   if(!iframe || iframe.dataset.loaded==='1') return;
   iframe.dataset.loaded='1';
   iframe.addEventListener('load',()=>{
     const placeholder=wrap.querySelector('.prod-player-placeholder');
     if(placeholder)placeholder.remove();
     iframe.style.display='block';
   },{once:true});
   iframe.src=iframe.dataset.spotifySrc;
   // Evitar una tarjeta vacía si la conexión al iframe falla.
   setTimeout(()=>{if(iframe.style.display==='none'){
     iframe.style.display='block';
     const placeholder=wrap.querySelector('.prod-player-placeholder');
     if(placeholder)placeholder.remove();
   }},6000);
 }
 if(hasObserver){
   const spotifyObserver=new IntersectionObserver((entries,obs)=>{
     entries.forEach(entry=>{if(entry.isIntersecting){loadSpotify(entry.target);obs.unobserve(entry.target)}});
   },{rootMargin:'360px 0px',threshold:0});
   players.forEach(p=>spotifyObserver.observe(p));
 } else players.forEach(loadSpotify);

 /* PARALLAX SUAVE EN HERO, EVITANDO REPINTADOS INNECESARIOS */
 let raf=0;
 const updateScroll=()=>{
   raf=0;
   if(reduced || !hero || !heroImg || window.innerWidth<800)return;
   const pos=Math.min(Math.max(window.scrollY,0),window.innerHeight);
   heroImg.style.transform='translate3d(0,'+(pos*.055)+'px,0) scale(1.045)';
 };
 window.addEventListener('scroll',()=>{if(!raf)raf=requestAnimationFrame(updateScroll)},{passive:true});

 /* WhatsApp CTA: reutilizar el número del widget oficial cuando exista */
 const cta=document.getElementById('prodWhatsappCTA');
 if(cta){
   const matches=[...document.querySelectorAll('a[href]')].filter(a=>a!==cta);
   let number='';
   for(const a of matches){
     const raw=a.getAttribute('href') || '';
     if(!/wa\.me|whatsapp\.com|whatsapp:\/\//i.test(raw))continue;
     try{
       const u=new URL(raw,location.href);
       if(u.hostname==='wa.me')number=(u.pathname.match(/^\/(\d+)/)||[])[1]||'';
       if(!number && /whatsapp\.com$/.test(u.hostname))number=u.searchParams.get('phone')||'';
       if(!number && u.protocol==='whatsapp:')number=u.searchParams.get('phone')||'';
       number=number.replace(/\D/g,'');
       if(number)break;
     }catch(e){}
   }
   const message=<?= json_encode($whatsappMensaje, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
   cta.href='https://wa.me/'+number+'?text='+encodeURIComponent(message);
 }
})();
</script>
</body>
</html>
