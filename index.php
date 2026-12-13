<?php
// San Bruno Water Damage Restoration — front controller / router. Plain PHP 8.
// Clean URLs, no trailing slash except the homepage. Slash forms of a
// no-slash route answer 308 to the no-slash form.
// Local only: no deploy, no domain, no external service calls.
$ROOT = __DIR__;
require $ROOT . '/data/pages.php';
require $ROOT . '/data/media.php';
require $ROOT . '/includes/functions.php';

$PAGES = build_pages();
// Sitemap lastmod + any date output use the user's (PKT) date, not the
// server's UTC date — an export run at 04:00 PKT is still the previous
// UTC day, which shipped a stale lastmod (2026-11-15) on the 2026-11-16
// deploy. 10x round 2026-11-16, crawler P3.
date_default_timezone_set('Asia/Karachi');
$TODAY = date('Y-m-d');

$rawPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($rawPath);

// 1. Slash form of a no-slash route -> 308 to the no-slash form.
if ($path !== '/' && strlen($path) > 1 && str_ends_with($path, '/')) {
    $target = rtrim($path, '/');
    header('Location: ' . $target, true, 308);
    exit;
}

// 2. Sitemap (dynamic, loc + date-only lastmod).
// Sitemap lastmod is an EXPLICIT per-page map — set 2026-11-17 by the
// user's order: the 16 form pages (home + 14 service pages + contact)
// carry today's date (2026-11-17) — the form on those pages was just
// fixed (no-cors) and proven working end-to-end; the other 12 pages
// (about, service-areas, 5 area pages, 5 guides) carry 2026-11-15.
// To change a date, edit this map only — never go back to a single
// $TODAY for all pages. Any slug missing from the map falls back to $TODAY.
$LASTMOD = [
    // 2026-11-17 — home + 14 service pages + contact (the 16 form pages).
    '/' => '2026-12-13',
    '/emergency-water-extraction' => '2026-12-13',
    '/structural-drying' => '2026-12-13',
    '/burst-pipe-water-damage' => '2026-12-13',
    '/sewage-backup-cleanup' => '2026-12-13',
    '/crawl-space-water-damage' => '2026-12-13',
    '/storm-flood-water-damage' => '2026-12-13',
    '/garage-in-law-unit-flooding' => '2026-12-13',
    '/roof-leak-ceiling-water-damage' => '2026-12-13',
    '/slab-leak-hidden-leak-water-damage' => '2026-12-13',
    '/water-heater-appliance-leak' => '2026-12-13',
    '/mold-remediation' => '2026-12-13',
    '/condo-water-damage' => '2026-12-13',
    '/commercial-water-damage' => '2026-12-13',
    '/hardwood-floor-water-damage' => '2026-12-13',
    '/contact' => '2026-12-13',
    // 2026-11-15 — about + service-areas + 5 area pages + 5 guides.
    '/about' => '2026-12-13',
    '/service-areas' => '2026-12-13',
    '/south-san-francisco-ca' => '2026-12-13',
    '/millbrae-ca' => '2026-12-13',
    '/pacifica-ca' => '2026-12-13',
    '/burlingame-ca' => '2026-12-13',
    '/brisbane-ca' => '2026-12-13',
    '/resources/san-bruno-sewer-lateral-inspection' => '2026-11-15',
    '/resources/belle-air-storm-flood-checklist' => '2026-12-13',
    '/resources/old-pipe-warning-signs-san-bruno' => '2026-11-15',
    '/resources/peninsula-fog-mold-prevention' => '2026-11-15',
    '/resources/water-damage-restoration-cost-san-bruno' => '2026-11-15',
];
if ($path === '/sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    $all = array_merge(['/'], array_keys($PAGES));
    foreach ($all as $slug) {
        echo '  <url><loc>' . esc(site_url($slug)) . '</loc><lastmod>' . ($LASTMOD[$slug] ?? $TODAY) . '</lastmod></url>' . "\n";
    }
    echo '</urlset>';
    exit;
}

// 3. Static files (assets, favicons, manifest, robots, llms).
$MIME = [
    'css' => 'text/css', 'js' => 'text/javascript', 'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg', 'png' => 'image/png', 'ico' => 'image/x-icon',
    'svg' => 'image/svg+xml', 'json' => 'application/manifest+json',
    'woff2' => 'font/woff2',
    'webmanifest' => 'application/manifest+json', 'txt' => 'text/plain',
    'xml' => 'application/xml',
];
$isStatic = str_starts_with($path, '/assets/') ||
    in_array($path, ['/favicon.ico', '/favicon.svg', '/favicon-16x16.png', '/favicon-32x32.png',
        '/favicon-48x48.png', '/favicon-192x192.png', '/favicon-512x512.png',
        '/apple-touch-icon.png', '/site.webmanifest', '/robots.txt', '/llms.txt'], true);
if ($isStatic) {
    $file = $ROOT . $path;
    if (is_file($file)) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        header('Content-Type: ' . ($MIME[$ext] ?? 'application/octet-stream'));
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    }
    http_response_code(404);
    echo 'Not found';
    exit;
}

// 4. Lead form submissions are handled by the Cloudflare Pages Function
// at /api/contact (functions/api/contact.js) — the live site is static,
// so there is no PHP post handling here. The form posts with fetch.

// 5. Routes.
if ($path === '/') {
    render_home();
    exit;
}
if (isset($PAGES[$path])) {
    render_page($path, $PAGES[$path]);
    exit;
}

// 6. 404.
http_response_code(404);
$HEAD = [
    'title' => 'Page Not Found | ' . $SITE['brand'],
    'description' => 'The page you asked for is not here. Call ' . $SITE['phone'] . ' for 24/7 emergency water damage help in San Bruno, CA 94066.',
    // No canonical on a 404 (it must not canonicalise to the homepage) and
    // noindex: the 404 status already prevents indexing; the meta makes it explicit.
    'robots' => 'noindex, follow',
    'og_type' => 'website',
    'ld' => ld_json([ld_local_business()]),
];
$currentSlug = $path;
$show_map = false;
require $ROOT . '/includes/header.php';
?>
<section class="hero hero-short">
  <div class="container hero-content">
    <p class="eyebrow on-navy"><?= esc($HOME_META['eyebrow']) ?></p>
    <h1>Page Not Found</h1>
    <p class="hero-intro">The page you asked for is not here.</p>
    <div class="hero-ctas">
      <a class="btn btn-gold" href="<?= esc($SITE['phone_href']) ?>"><?= esc($SITE['phone']) ?></a>
    </div>
  </div>
</section>
<?php
require $ROOT . '/includes/footer.php';
exit;

// ---------------------------------------------------------------------------
function hero_buttons($formTarget = '#request-service') {
    global $SITE;
    return '<div class="hero-ctas">' .
        '<a class="btn btn-gold" href="' . esc($SITE['phone_href']) . '">' . esc($SITE['phone']) . '</a>' .
        '<a class="btn btn-ivory" href="' . esc($formTarget) . '">Request Emergency Help</a>' .
        '</div>';
}

// Batch-1 content update 2026-12-13: each rewritten page carries its own
// CTA line from the doc (e.g. "Flooded Right Now? Call (650) 822-6798").
// Standing rule: the button shows ONLY the phone number; the doc's
// surrounding words render as text around the buttons, verbatim.
function hero_buttons_cta($ctaLine, $formTarget = '#request-service') {
    global $SITE;
    if (!$ctaLine) return hero_buttons($formTarget);
    $pos = strpos($ctaLine, $SITE['phone']);
    if ($pos === false) return hero_buttons($formTarget);
    $lead = trim(substr($ctaLine, 0, $pos));
    $trail = trim(substr($ctaLine, $pos + strlen($SITE['phone'])));
    $out = '<div class="hero-ctas cta-line">';
    if ($lead !== '') $out .= '<span class="cta-lead">' . esc($lead) . '</span>';
    $out .= '<a class="btn btn-gold" href="' . esc($SITE['phone_href']) . '">' . esc($SITE['phone']) . '</a>';
    if ($trail !== '') $out .= '<span class="cta-trail">' . esc($trail) . '</span>';
    $out .= '<a class="btn btn-ivory" href="' . esc($formTarget) . '">Request Emergency Help</a>';
    return $out . '</div>';
}

// Quick-answer box right under the H1 (batch-1 doc, every rewritten page;
// light-polish pages that add one use the same component). $qa is a plain
// string or a ['text' => ..., 'links' => [...]] paragraph array.
function quick_answer_html($qa, $currentSlug = null) {
    if (!$qa) return '';
    return '<div class="quick-answer"><p>' . linkify_multi($qa, $currentSlug) . '</p></div>';
}

// Trust strip (batch-1 doc): same band component as the homepage, now
// per-page items from the doc.
function trust_band_html($items) {
    if (!$items) return '';
    $out = '<section class="trust-band"><div class="container"><ul>';
    foreach ($items as $t) {
        $out .= '<li><span class="check" aria-hidden="true">&#10003;</span>' . esc($t) . '</li>';
    }
    return $out . '</ul></div></section>';
}

function call_strip($servicePhrase = null) {
    global $SITE;
    $what = $servicePhrase ?: 'water damage';
    return '<section class="call-strip"><div class="container">' .
        '<p>Call ' . esc($SITE['phone']) . ' now for ' . esc($what) . ' San Bruno 94066 help. A crew is dispatched immediately.</p>' .
        '<a class="btn btn-navy" href="' . esc($SITE['phone_href']) . '">' . esc($SITE['phone']) . '</a>' .
        '</div></section>';
}

// Per-service call-strip line (user order 2026-11-16 ~18:23 PKT): each of
// the 14 service pages names its own service in the strip. Phrases are the
// plain service names from the user's order, verified against the service
// pages in data/pages.php (H1s) — nothing invented. Any other page gets
// null and keeps the generic "water damage" line.
function service_strip_phrase($slug) {
    static $map = [
        '/emergency-water-extraction' => 'emergency water extraction',
        '/structural-drying' => 'structural drying',
        '/burst-pipe-water-damage' => 'burst pipe water damage',
        '/sewage-backup-cleanup' => 'sewage backup cleanup',
        '/crawl-space-water-damage' => 'crawl space water damage',
        '/storm-flood-water-damage' => 'storm flood water damage',
        '/garage-in-law-unit-flooding' => 'garage and in-law unit flooding',
        '/roof-leak-ceiling-water-damage' => 'roof leak and ceiling water damage',
        '/slab-leak-hidden-leak-water-damage' => 'slab leak and hidden leak water damage',
        '/water-heater-appliance-leak' => 'water heater and appliance leak',
        '/mold-remediation' => 'mold remediation',
        '/condo-water-damage' => 'condo water damage',
        '/commercial-water-damage' => 'commercial water damage',
        '/hardwood-floor-water-damage' => 'hardwood floor water damage',
    ];
    return $map[$slug] ?? null;
}

function render_home() {
    // Batch-1 content update 2026-12-13 (doc section 3): homepage is
    // block-based like inner pages. Doc services section renders as
    // written; old service cards / process cards / area strip / cost /
    // choosing / business sections removed (user decision: no written
    // list above cards). HowTo schema removed per doc.
    global $ROOT, $SITE, $HOME_META, $HOME_QA, $HOME_TRUST, $HOME_CTA,
        $HOME_BLOCKS, $HOME_FINAL;
    $homeHero = page_img('/', 'hero');
    $homeOg = $homeHero ?: og_fallback_img();
    $HEAD = [
        'title' => $HOME_META['title'],
        'description' => $HOME_META['description'],
        'canonical' => site_url('/'),
        'og_type' => 'website',
        'og_image' => $homeOg ? site_url($homeOg['src']) : null,
        'hero_preload' => hero_preload_tag($homeHero),
        'ld' => ld_json([ld_local_business(), ld_website(), ld_webpage($homeHero ? site_url($homeHero['src']) : null), ld_breadcrumb_home(), ld_faq(page_faqs($HOME_BLOCKS))]),
    ];
    $currentSlug = '/';
    $formTarget = '#request-service';
    $show_map = true;
    require $ROOT . '/includes/header.php';
    // Group blocks into sections at each h2 for background rhythm.
    $sections = [];
    foreach ($HOME_BLOCKS as $b) {
        if (isset($b['h2']) || !$sections) $sections[] = [];
        $sections[count($sections) - 1][] = $b;
    }
    ?>
<section class="hero">
  <?php if ($homeHero): ?><div class="hero-media"><?= hero_img_tag($homeHero) ?></div><?php endif; ?>
  <div class="container hero-content">
    <p class="eyebrow on-navy"><?= esc($HOME_META['kicker'] ?? $HOME_META['eyebrow']) ?></p>
    <h1><?= esc($HOME_META['h1']) ?></h1>
    <?= quick_answer_html($HOME_QA, '/') ?>
    <p class="hero-intro"><?= linkify_multi($HOME_META['intro'], '/') ?></p>
    <?= hero_buttons_cta($HOME_CTA) ?>
  </div>
</section>
<?= trust_band_html($HOME_TRUST) ?>
<?php foreach ($sections as $si => $sectionBlocks):
    $isFaq = false;
    foreach ($sectionBlocks as $b) if (isset($b['faq'])) $isFaq = true;
    $sectionClass = $isFaq ? 'section section-cream' : ($si % 2 === 1 ? 'section section-cream' : 'section');
    $isHowItWorks = isset($sectionBlocks[0]['h2']) &&
        str_starts_with($sectionBlocks[0]['h2'], 'How does a water damage restoration job work');
    // Footer "View all services" links to /#services sitewide; the doc
    // services section is its target (batch-1 fix 2026-12-13).
    $isServices = isset($sectionBlocks[0]['h2']) &&
        $sectionBlocks[0]['h2'] === 'Water damage services in San Bruno';
?>
<section class="<?= $sectionClass ?>"<?= $isServices ? ' id="services"' : '' ?>><div class="container">
<?php if ($si === 0): ?>
<div class="split"><div class="content-block">
  <?= render_blocks($sectionBlocks, '/') ?>
</div><aside class="sticky-aside"><div class="brand-panel">
  <p class="panel-title">Emergency Water Damage?</p>
  <p>A crew is dispatched immediately.</p>
  <a class="btn btn-gold" href="<?= esc($SITE['phone_href']) ?>"><?= esc($SITE['phone']) ?></a>
</div><div class="aside-call">
  <p>Water damage restoration in San Bruno, CA starts the moment you pick up the phone.</p>
  <a class="btn btn-navy" href="#request-service">Request Emergency Help</a>
</div></aside></div>
<?php else: ?>
<div class="content-block">
  <?= render_blocks($sectionBlocks, '/', $isFaq ? 'faq-list faq-list-home' : 'faq-list') ?>
  <?php if ($isHowItWorks): $pimg = page_img('process-3', 'img'); if ($pimg): ?>
  <figure class="body-figure"><?= img_tag($pimg, 1200, 675, 'lazy', '(max-width: 640px) 350px, 1088px') ?></figure>
  <?php endif; endif; ?>
</div>
<?php endif; ?>
</div></section>
<?php endforeach; ?>
<?= call_strip() ?>
<section class="final-cta"><div class="container"><div class="final-cta-card">
  <h2><?= esc($HOME_FINAL['h2']) ?></h2>
  <p><?= linkify_multi($HOME_FINAL['para'], '/') ?></p>
  <?= hero_buttons_cta($HOME_FINAL['cta']) ?>
</div>
<div class="form-wrap">
  <?php require $ROOT . '/includes/lead-form.php'; ?>
</div></div></section>
<?php
    require $ROOT . '/includes/footer.php';
}

function render_page($slug, $page) {
    global $ROOT, $SITE, $HOME_META, $PAGES, $AREAS, $HOODS, $HOODS_INTRO, $HOODS_HUB_LINE, $NEARBY_INTRO, $STORM_INTRO, $STORM_BULLETS;
    $meta = page_meta($slug, $PAGES);
    $crumbs = [['label' => 'Home', 'href' => '/']];
    if (!empty($page['parent'])) $crumbs[] = $page['parent'];
    if ($page['type'] === 'service') {
        $crumbLabel = $page['summary']['nav'];
    } elseif ($page['type'] === 'area') {
        $crumbLabel = $page['area']['city'] . ', CA ' . $page['area']['zip'];
    } elseif ($page['type'] === 'guide') {
        $crumbLabel = $page['kind'] === 'cost' ? 'Water Damage Restoration Cost' : 'Belle Air Storm Flood Checklist';
    } elseif ($page['type'] === 'area-hub') {
        $crumbLabel = 'Service Areas';
    } else {
        $crumbLabel = $page['content']['crumb'] ?? $page['h1'];
    }
    $crumbs[] = ['label' => $crumbLabel];
    $pageHero = page_img($slug, 'hero');
    // OGIMAGE FIX, 2026-11-16 (crawler Pass A P2-1, qa/FINDINGS-OGIMAGE-FIX-2026-11-16.md):
    // 5 pages (about, contact, 3 guides) have no 'hero' but DO have a
    // 'detail' in-page photo; og:image must show the page's own photo, not
    // the storm-flood fallback. Pages with no photo at all (emergency,
    // sewage, mold — hero-less by design) still fall back to the
    // storm-flood default. $pageHero / schema $heroUrl stay unchanged
    // (honest: null when a page has no hero banner).
    $pageOg = $pageHero ?: page_img($slug, 'detail') ?: og_fallback_img();
    $heroUrl = $pageHero ? site_url($pageHero['src']) : null;
    // Social sharing falls back to the site-wide og image when a page has no
    // own hero (Cycle 3 P2-1); schema $heroUrl stays honest (null = no image).
    // Honest WebPage subtype where one applies (AboutPage / ContactPage).
    $wpType = $page['type'] === 'about' ? 'AboutPage'
            : ($page['type'] === 'contact' ? 'ContactPage' : 'WebPage');
    $graph = [ld_local_business(), ld_website(),
              ld_webpage_inner($slug, $meta['title'], $meta['description'],
                               $heroUrl, $wpType),
              ld_breadcrumb($crumbs, site_url($slug))];
    if ($page['type'] === 'service') {
        $graph[] = ld_service($page['summary']['h3'], 'San Bruno', $slug, $meta['description'], $heroUrl,
                              $page['content']['schema'] ?? null);
    }
    if ($page['type'] === 'area') {
        $graph[] = ld_service('Water Damage Restoration in ' . $page['area']['city'] . ', CA',
                              $page['area']['city'], $slug, $meta['description'], $heroUrl,
                              $page['content']['schema'] ?? null);
    }
    if ($page['type'] === 'area-hub') {
        $graph[] = ld_itemlist($slug);
    }
    if ($page['type'] === 'blog') {
        $graph[] = ld_blog($page, $slug);
    }
    if ($page['type'] === 'guide') {
        $graph[] = ld_article($page, $slug, $heroUrl);
    }
    $pageFaqs = !empty($page['content']['blocks']) ? page_faqs($page['content']['blocks']) : [];
    if ($pageFaqs) {
        $graph[] = ld_faq($pageFaqs, site_url($slug));
    }
    $HEAD = [
        'title' => $meta['title'],
        'description' => $meta['description'],
        'canonical' => site_url($slug),
        // Article pages share as og:type article; service/area/hub pages
        // stay website (no article type exists for them).
        'og_type' => in_array($page['type'], ['blog', 'guide'], true) ? 'article' : 'website',
        'og_image' => $pageOg ? site_url($pageOg['src']) : null,
        'hero_preload' => hero_preload_tag($pageHero),
        'ld' => ld_json($graph),
    ];
    $currentSlug = $slug;
    // Button 2 target, page-aware: service + contact pages carry the form on
    // the page; area / hub / guide pages have no form, so Button 2 goes to
    // the home form.
    $formTarget = in_array($page['type'], ['service', 'contact'], true) ? '#request-service' : '/#request-service';
    $show_map = !in_array($page['type'], ['area', 'area-hub'], true);
    require $ROOT . '/includes/header.php';
    ?>
<section class="hero hero-short">
  <?php if ($pageHero): ?><div class="hero-media"><?= hero_img_tag($pageHero) ?></div><?php endif; ?>
  <div class="container hero-content">
    <p class="eyebrow on-navy"><?= esc($page['content']['kicker'] ?? $page['content']['eyebrow'] ?? $HOME_META['eyebrow']) ?></p>
    <h1><?= esc($page['h1']) ?></h1>
    <?= quick_answer_html($page['content']['quick_answer'] ?? null, $slug) ?>
    <?= hero_buttons_cta($page['content']['cta'] ?? null, $formTarget) ?>
  </div>
</section>
<?= trust_band_html($page['content']['trust'] ?? null) ?>
<section class="section"><div class="container content-block">
  <?= crumbs_html($crumbs) ?>
  <?php foreach ($page['content']['intro'] ?? [] as $introPara): ?>
  <?= render_para_multi($introPara, $slug) ?>
  <?php endforeach; ?>
  <?php $blocks = $page['content']['blocks'];
        // Batch 1 item 10: service + area pages carry exactly one body
        // image (body-1) at the end of the first h2 section. No entry in
        // data/media.php yet => blocks unchanged, page renders as before.
        if (in_array($page['type'], ['service', 'area'], true)) {
            $blocks = blocks_with_body_img($blocks, $slug);
        }
        echo render_blocks(array_slice($blocks, 0, 1), $slug); ?>
  <?php $detail = page_img($slug, 'detail'); if ($detail): ?>
  <figure class="detail-figure"><?= img_tag($detail, 1200, 675) ?></figure>
  <?php endif; ?>
  <?= render_blocks(array_slice($blocks, 1), $slug) ?>
  <?php if (!empty($page['content']['closing_cta'])): ?>
  <p class="closing-cta-line"><?= linkify_multi($page['content']['closing_cta'], $slug) ?></p>
  <?php endif; ?>
  <?php if (in_array($page['type'], ['service', 'contact'], true)): ?>
  <div class="form-wrap">
    <?php require $ROOT . '/includes/lead-form.php'; ?>
  </div>
  <?php elseif (in_array($page['type'], ['area', 'area-hub', 'about'], true)): ?>
  <div class="closing-ctas">
    <?= hero_buttons($formTarget) ?>
  </div>
  <?php endif; ?>

<?= call_strip($page['type'] === 'service' ? service_strip_phrase($slug) : null) ?>
<?php
    require $ROOT . '/includes/footer.php';
}
