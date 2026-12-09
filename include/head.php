<?php
/**
 * ANGEL EL FYAH · HEAD SEO GLOBAL
 * Versión: 2026-12
 * Reemplaza el antiguo include/head.php sin cambiar las páginas.
 *
 * Los metadatos se seleccionan usando el nombre del archivo que se visita.
 * No sustituye el contenido real, la velocidad ni la verificación en buscadores.
 *
 * Personalización opcional ANTES de incluir este archivo:
 * $seoTitle = 'Título específico';
 * $seoDescription = 'Descripción específica';
 * $seoImage = 'images/mi-imagen.jpg';
 * $seoNoindex = true; // solo para páginas que realmente no deben indexarse
 */

$seoBase = 'https://angelelfyah.com';
$seoHome = $seoBase . '/';
$seoScriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$seoScript = basename($seoScriptName);
// Soporta tanto https://angelelfyah.com/ como http://localhost/angel/
$seoLocalDir = rtrim(str_replace('\\', '/', dirname($seoScriptName)), '/');
$seoAssetBase = ($seoLocalDir === '' || $seoLocalDir === '.') ? '/' : $seoLocalDir . '/';
$seoPath = ($seoScript === '' || $seoScript === 'index.php') ? '' : $seoScript;

$seoCatalog = [
    'index.php' => [
        'title' => 'Angel El Fyah | Sitio Oficial · Reggae, Dancehall y Afrobeat',
        'description' => 'Angel El Fyah, artista colombiano basado en Barcelona. Descubre su música Reggae, Dancehall y Afrobeat, lanzamientos, conciertos, vídeos y booking oficial.',
        'image' => 'images/seo-angel-fyah.jpg',
        'type' => 'WebPage',
    ],
    'lanzamiento.php' => [
        'title' => 'Lanzamientos y Canciones | Angel El Fyah · Música Oficial',
        'description' => 'Escucha la música oficial de Angel El Fyah: Waina, Toda una Vida, Tú y Yo, No Cry, Mykonos, La Llama, Wayoyo y Para Ambos. Reggae, Dancehall y Afrobeat.',
        'image' => 'images/seo-angel-fyah.jpg',
        'type' => 'CollectionPage',
    ],
    'bio.php' => [
        'title' => 'Biografía de Angel El Fyah | Angel Casanova · Artista Colombiano',
        'description' => 'Conoce la historia de Angel Casanova, Angel El Fyah: cantante colombiano de Reggae, Dancehall y Afrobeat, basado en Barcelona y voz principal de Los Viajeros.',
        'image' => 'images/seo-angel-fyah.jpg',
        'type' => 'AboutPage',
    ],
    'fotos.php' => [
        'title' => 'Fotos y Videos | Angel El Fyah · Galería Oficial',
        'description' => 'Explora el universo visual de Angel El Fyah: Live Show, FYAH Session y Summer Vibes. Fotografías de conciertos, sesiones creativas y vídeos desde Barcelona.',
        'image' => 'images/seo-angel-fyah.jpg',
        'type' => 'CollectionPage',
    ],
    'produccion.php' => [
        'title' => 'Producción Musical y Composición | Angel El Fyah',
        'description' => 'Angel El Fyah también es compositor, productor y arreglista. Descubre sus colaboraciones y participación en más de 30 canciones para otros artistas.',
        'image' => 'images/seo-angel-fyah.jpg',
        'type' => 'CollectionPage',
    ],
    'gira.php' => [
        'title' => 'Shows y Booking en Barcelona | Angel El Fyah · Música en Vivo',
        'description' => 'Contrata a Angel El Fyah para shows de Reggae, Dancehall y Afrobeat, sunsets, rooftops y eventos privados en Barcelona y Europa. Información y contacto oficial.',
        'image' => 'images/seo-angel-fyah.jpg',
        'type' => 'WebPage',
    ],
    'contacto.php' => [
        'title' => 'Contacto y Booking | Angel El Fyah · Barcelona',
        'description' => 'Contacto oficial de Angel El Fyah para contrataciones, conciertos, festivales, eventos privados, colaboraciones, prensa y producción musical en Barcelona y Europa.',
        'image' => 'images/seo-angel-fyah.jpg',
        'type' => 'ContactPage',
    ],
];

$seoData = $seoCatalog[$seoScript] ?? [
    'title' => 'Angel El Fyah | Sitio Oficial',
    'description' => 'Sitio oficial de Angel El Fyah: músico colombiano basado en Barcelona. Reggae, Dancehall, Afrobeat, discografía, conciertos y contacto.',
    'image' => 'images/seo-angel-fyah.jpg',
    'type' => 'WebPage',
];

$seoFinalTitle = isset($seoTitle) && is_string($seoTitle) && trim($seoTitle) !== ''
    ? trim($seoTitle) : $seoData['title'];
$seoFinalDescription = isset($seoDescription) && is_string($seoDescription) && trim($seoDescription) !== ''
    ? trim($seoDescription) : $seoData['description'];
$seoFinalImage = isset($seoImage) && is_string($seoImage) && trim($seoImage) !== ''
    ? trim($seoImage) : $seoData['image'];

// La portada social se genera en el paquete; el fallback es el banner del sitio.
if (strpos($seoFinalImage, 'http') !== 0 && !is_file(dirname(__DIR__) . '/' . ltrim($seoFinalImage, '/'))) {
    $seoFinalImage = 'images/ANGEL EL FYAH-BANNER.jpg';
}

$seoCanonical = $seoPath === '' ? $seoHome : $seoHome . rawurlencode($seoPath);
$seoImageUrl = preg_match('~^https?://~i', $seoFinalImage)
    ? $seoFinalImage
    : $seoHome . ltrim($seoFinalImage, '/');
$seoIsHome = ($seoScript === 'index.php' || $seoScript === '');
$seoRobots = !empty($seoNoindex)
    ? 'noindex, nofollow'
    : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';

$seoProfiles = [
    'https://www.instagram.com/angelelfyah/',
    'https://www.facebook.com/angel.casanovaortiz',
    'https://www.tiktok.com/@angelelfyah',
    'https://www.youtube.com/@AngelElFyah',
    'https://open.spotify.com/artist/1Ns1QJYhsTi3kKHr2v6Apy',
];

$seoArtistId = $seoHome . '#artist';
$seoPersonId = $seoHome . '#angel-casanova';
$seoSiteId = $seoHome . '#website';
$seoPageId = $seoCanonical . '#webpage';

$seoGraph = [
    [
        '@type' => 'WebSite',
        '@id' => $seoSiteId,
        'url' => $seoHome,
        'name' => 'Angel El Fyah',
        'inLanguage' => 'es',
        'description' => 'Sitio oficial del artista Angel El Fyah.',
        'publisher' => ['@id' => $seoArtistId],
    ],
    [
        '@type' => 'MusicGroup',
        '@id' => $seoArtistId,
        'name' => 'Angel El Fyah',
        'alternateName' => 'Angel Casanova',
        'url' => $seoHome,
        'image' => $seoImageUrl,
        'description' => 'Proyecto musical del artista colombiano Angel Casanova, basado en Barcelona, con música Reggae, Dancehall y Afrobeat.',
        'genre' => ['Reggae', 'Dancehall', 'Afrobeat'],
        'sameAs' => $seoProfiles,
        'member' => ['@id' => $seoPersonId],
    ],
    [
        '@type' => 'Person',
        '@id' => $seoPersonId,
        'name' => 'Angel Casanova',
        'alternateName' => 'Angel El Fyah',
        'url' => $seoHome,
        'nationality' => ['@type' => 'Country', 'name' => 'Colombia'],
        'homeLocation' => ['@type' => 'Place', 'name' => 'Barcelona, España'],
        'jobTitle' => ['Cantante', 'Compositor', 'Productor musical'],
        'sameAs' => $seoProfiles,
    ],
    [
        '@type' => $seoData['type'],
        '@id' => $seoPageId,
        'url' => $seoCanonical,
        'name' => $seoFinalTitle,
        'description' => $seoFinalDescription,
        'inLanguage' => 'es',
        'isPartOf' => ['@id' => $seoSiteId],
        'about' => ['@id' => $seoArtistId],
        'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $seoImageUrl],
    ],
];

if (!$seoIsHome) {
    $seoGraph[] = [
        '@type' => 'BreadcrumbList',
        '@id' => $seoCanonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $seoHome],
            ['@type' => 'ListItem', 'position' => 2,
             'name' => preg_replace('/\s*\|.*$/u', '', $seoFinalTitle), 'item' => $seoCanonical],
        ],
    ];
}

// Los títulos siguientes pertenecen al catálogo público visible de lanzamientos.
if ($seoScript === 'lanzamiento.php') {
    $tracks = ['Waina','Toda una Vida','Tú y Yo','No Cry','Mykonos','La Llama','Wayoyo','Para Ambos'];
    $items = [];
    foreach ($tracks as $i => $track) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'item' => ['@type' => 'MusicRecording', 'name' => $track, 'byArtist' => ['@id' => $seoArtistId]],
        ];
    }
    $seoGraph[] = [
        '@type' => 'ItemList',
        '@id' => $seoCanonical . '#discography',
        'name' => 'Lanzamientos de Angel El Fyah',
        'itemListOrder' => 'https://schema.org/ItemListOrderAscending',
        'numberOfItems' => count($items),
        'itemListElement' => $items,
    ];
}

$seoJsonLd = json_encode(
    ['@context' => 'https://schema.org', '@graph' => $seoGraph],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);

// Codificación única para texto, títulos y atributos.
if (!function_exists('fyahSeoEscape')) {
    function fyahSeoEscape(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#070707">
  <meta name="color-scheme" content="dark">

  <!-- SEO individual para cada página -->
  <title><?= fyahSeoEscape($seoFinalTitle) ?></title>
  <meta name="description" content="<?= fyahSeoEscape($seoFinalDescription) ?>">
  <meta name="author" content="Angel El Fyah">
  <meta name="robots" content="<?= fyahSeoEscape($seoRobots) ?>">
  <meta name="googlebot" content="<?= fyahSeoEscape($seoRobots) ?>">
  <link rel="canonical" href="<?= fyahSeoEscape($seoCanonical) ?>">

  <!-- Compartir en Facebook, WhatsApp, Telegram y LinkedIn -->
  <meta property="og:locale" content="es_ES">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Angel El Fyah">
  <meta property="og:title" content="<?= fyahSeoEscape($seoFinalTitle) ?>">
  <meta property="og:description" content="<?= fyahSeoEscape($seoFinalDescription) ?>">
  <meta property="og:url" content="<?= fyahSeoEscape($seoCanonical) ?>">
  <meta property="og:image" content="<?= fyahSeoEscape($seoImageUrl) ?>">
  <meta property="og:image:alt" content="Angel El Fyah · Reggae, Dancehall y Afrobeat desde Barcelona">
<?php if (strpos($seoImageUrl, "/images/seo-angel-fyah.jpg") !== false): ?>
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:type" content="image/jpeg">
<?php endif; ?>

  <!-- X / Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= fyahSeoEscape($seoFinalTitle) ?>">
  <meta name="twitter:description" content="<?= fyahSeoEscape($seoFinalDescription) ?>">
  <meta name="twitter:image" content="<?= fyahSeoEscape($seoImageUrl) ?>">
  <meta name="twitter:image:alt" content="Angel El Fyah · Sitio Oficial">

  <!-- Identidad visual y favicon -->
  <link rel="icon" type="image/x-icon" href="<?= fyahSeoEscape($seoAssetBase) ?>favicon/favicon.ico">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= fyahSeoEscape($seoAssetBase) ?>favicon/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="96x96" href="<?= fyahSeoEscape($seoAssetBase) ?>favicon/favicon-96x96.png">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= fyahSeoEscape($seoAssetBase) ?>favicon/apple-icon-180x180.png">
  <link rel="manifest" href="<?= fyahSeoEscape($seoAssetBase) ?>favicon/manifest.json">
  <meta name="msapplication-TileImage" content="<?= fyahSeoEscape($seoAssetBase) ?>favicon/ms-icon-144x144.png">

  <!-- Tipografías oficiales (no duplica CSS) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Manrope:wght@400;500;600;700;800&family=Oswald:wght@400;500;600;700&family=Staatliches&family=Shadows+Into+Light&family=Truculenta:opsz,wght@12..72,100..900&display=swap" rel="stylesheet">

  <!-- Dependencias de la plantilla actual -->
  <link rel="stylesheet" href="<?= fyahSeoEscape($seoAssetBase) ?>css/vendor/icomoon/style.css">
  <link rel="stylesheet" href="<?= fyahSeoEscape($seoAssetBase) ?>css/vendor/owl.carousel.min.css">
  <link rel="stylesheet" href="<?= fyahSeoEscape($seoAssetBase) ?>css/vendor/animate.min.css">
  <link rel="stylesheet" href="<?= fyahSeoEscape($seoAssetBase) ?>css/vendor/aos.css">
  <link rel="stylesheet" href="<?= fyahSeoEscape($seoAssetBase) ?>css/vendor/bootstrap.min.css">
  <link rel="stylesheet" href="<?= fyahSeoEscape($seoAssetBase) ?>css/vendor/jquery.fancybox.min.css">
  <link rel="stylesheet" href="<?= fyahSeoEscape($seoAssetBase) ?>css/style.css">
  <link rel="stylesheet" href="<?= fyahSeoEscape($seoAssetBase) ?>css/estilo.css">

  <!-- Datos estructurados, visibles también para motores de respuesta que consumen HTML -->
  <script type="application/ld+json"><?= $seoJsonLd ?: '{}' ?></script>
</head>
