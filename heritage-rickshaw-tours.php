<?php
$activePage = 'packages';
$siteConfig = require __DIR__ . '/include/site-config.php';
$siteUrl = rtrim($siteConfig['site_url'], '/');
$path = '/heritage-rickshaw-tours.php';
$canonical = $siteUrl . $path;
$rickshaw = require __DIR__ . '/include/heritage-rickshaw-data.php';
$stops = $rickshaw['stops'];
$routes = $rickshaw['routes'];
$hero = $stops['fort-gate'];
$exclusion = 'Monument entry tickets, where required, are paid separately.';
require_once __DIR__ . '/include/schema.php';
require_once __DIR__ . '/include/image-metadata.php';

$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Experiences', 'href' => '/pack.php'],
    ['label' => 'Heritage Rickshaw Tours'],
];
$routeItems = [];
foreach ($routes as $id => $route) {
    $tourUrl = $canonical . '#' . $id;
    $routeItems[] = [
        '@type' => 'ListItem',
        'position' => count($routeItems) + 1,
        'item' => [
            '@type' => 'TouristTrip',
            'name' => $route['name'],
            'url' => $tourUrl,
            'provider' => ['@id' => $siteUrl . '/#hotel'],
            'offers' => ['@type' => 'Offer', 'price' => $route['fare'], 'priceCurrency' => 'INR', 'url' => $tourUrl],
            'itinerary' => [
                '@type' => 'ItemList',
                'itemListElement' => array_map(static function ($stop, $index) use ($stops) {
                    return [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'item' => ['@type' => 'TouristAttraction', 'name' => $stops[$stop]['name']],
                    ];
                }, $route['stops'], array_keys($route['stops'])),
            ],
        ],
    ];
}
$page = [
    'title' => 'Jaisalmer Heritage Rickshaw Tours | Garh Jaisal Haveli',
    'description' => 'Compare three auto-rickshaw tours in Jaisalmer from ₹650. Visit Gadisar Lake, Patwon Ki Haveli, Vyas Chhatri or Bada Bagh, or ride until sunset.',
    'path' => $path,
    'og_image' => '/' . $hero['image'],
    'og_image_alt' => $hero['alt'],
    'css' => ['css/packages.css', 'css/heritage-rickshaw.css'],
    'schema' => [
        gj_schema_breadcrumb_list($siteUrl, $path, $breadcrumbs),
        ['@type' => 'ItemList', 'name' => 'Jaisalmer Heritage Rickshaw Tours', 'itemListElement' => $routeItems],
    ],
];

$whatsapp = (string) $siteConfig['whatsapp_url'];
$whatsappQuerySeparator = strpos($whatsapp, '?') === false ? '?' : '&';
?>
<!doctype html>
<html lang="en">
<?php require __DIR__ . '/include/page-head.php'; ?>
<body>
<?php require __DIR__ . '/include/header-v2.php'; ?>
<main id="main-content" class="heritage-rickshaw" tabindex="-1">
  <section class="package-hero">
    <div class="package-hero-media">
      <img src="<?= $htmlEscape($hero['image']) ?>" <?= gj_image_dimension_attributes($hero['image'], '100vw') ?> alt="<?= $htmlEscape($hero['alt']) ?>" fetchpriority="high" decoding="async">
      <div class="package-hero-overlay"></div>
    </div>
    <div class="site-shell package-hero-content">
      <?php require __DIR__ . '/include/ui/breadcrumb.php'; ?>
      <h1>Jaisalmer Heritage Rickshaw Tours</h1>
      <p>See the Golden City by auto-rickshaw. Choose a loop through town, a trip to the royal cenotaphs or a ride that ends after sunset.</p>
      <div class="actions"><a class="button button-primary" href="#rickshaw-routes">Compare routes and fares</a></div>
    </div>
  </section>

  <section class="section site-shell" id="rickshaw-routes" aria-labelledby="rickshaw-routes-title">
    <div class="section-head">
      <h2 id="rickshaw-routes-title">Choose your ride</h2>
      <p><?= $htmlEscape($exclusion) ?></p>
    </div>
    <div class="rickshaw-route-grid">
      <?php foreach ($routes as $id => $route):
          $message = 'Hello Garh Jaisal Haveli, I’d like to enquire about the ' . $route['name'] . ' rickshaw tour. My date is [date], for [number] guests. Could you confirm availability and the pickup point?';
          if ($id === 'golden-city-sunset') {
              $message .= ' My preferred drop-off is [location in Jaisalmer].';
          }
      ?>
        <article class="rickshaw-route" id="<?= $htmlEscape($id) ?>">
          <div class="rickshaw-route-facts">
            <strong>₹<?= number_format($route['fare']) ?></strong>
            <span><?= $htmlEscape($route['timing']) ?></span>
          </div>
          <h3><?= $htmlEscape($route['name']) ?></h3>
          <ol>
            <?php foreach ($route['stops'] as $stop): ?>
              <li><a href="#<?= $htmlEscape($stop) ?>"><?= $htmlEscape($stops[$stop]['name']) ?></a></li>
            <?php endforeach; ?>
          </ol>
          <?php if (isset($route['note'])): ?><p><?= $htmlEscape($route['note']) ?></p><?php endif; ?>
          <a class="button button-primary rickshaw-enquiry" href="<?= $htmlEscape($whatsapp . $whatsappQuerySeparator . 'text=' . rawurlencode($message)) ?>" aria-label="<?= $htmlEscape('Ask on WhatsApp about ' . $route['name']) ?>">Ask on WhatsApp</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section rickshaw-stops" aria-labelledby="rickshaw-stops-title">
    <div class="site-shell">
      <div class="section-head"><h2 id="rickshaw-stops-title">What you’ll see</h2></div>
      <div class="rickshaw-stop-grid">
        <?php foreach ($stops as $id => $stop): ?>
          <article class="rickshaw-stop" id="<?= $htmlEscape($id) ?>">
            <img src="<?= $htmlEscape($stop['image']) ?>" <?= gj_image_dimension_attributes($stop['image'], '(max-width: 560px) 100vw, (max-width: 900px) 50vw, 33vw') ?> alt="<?= $htmlEscape($stop['alt']) ?>" loading="lazy" decoding="async">
            <h3><?= $htmlEscape($stop['name']) ?></h3>
            <p><?= $htmlEscape($stop['description']) ?></p>
            <?php if (isset($stop['credit'])): ?>
              <p class="rickshaw-credit">Photo by <a href="<?= $htmlEscape($stop['credit'][1]) ?>"><?= $htmlEscape($stop['credit'][0]) ?></a> · Resized under <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a></p>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/include/footer-v2.php'; ?>
<script src="<?= $htmlEscape($versionedAssetUrl('js/garh-v2.js')) ?>" defer></script>
</body>
</html>
