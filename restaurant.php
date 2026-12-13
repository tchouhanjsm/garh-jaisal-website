<?php
$activePage = 'dining';
$siteConfig = require __DIR__ . '/include/site-config.php';
$siteMediaSlots = require __DIR__ . '/include/site-media-slots.php';
$diningHero = gj_site_media_slot($siteMediaSlots, 'dining-hero', ['src' => 'img/rest2.jpg', 'alt' => "Rooftop dining area at Garh Jaisal's Kitchen in Jaisalmer"]);
require_once __DIR__ . '/include/schema.php';
$siteUrl = rtrim((string) ($siteConfig['site_url'] ?? ''), '/');
$hotelPhone = $siteConfig['hotel_phone'];
$hotelPhoneDisplay = $siteConfig['hotel_phone_display'];
$whatsappUrl = $siteConfig['whatsapp_url'];
$hotelEmail = $siteConfig['hotel_email'];

$restaurant = [
    'name' => "Garh Jaisal's Kitchen",
    'tagline' => 'Rajasthani food on the rooftop.',
    'address' => 'Fort Kotari Para, Inside Jaisalmer Fort, Jaisalmer, Rajasthan 345001',
];
$googleMapsUrl = 'https://maps.app.goo.gl/28gGJ6tX8xoanQ9D8';
$googleMapsEmbedUrl = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.6918725708306!2d70.9117074793457!3d26.913272400000007!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3947bd9e89a679cf%3A0xd196c3f044898c10!2sGarh%20Jaisal's%20Kitchen!5e0!3m2!1sen!2sin!4v1791990366078!5m2!1sen!2sin";
$instagramUrl = $siteConfig['hotel_social_profiles']['Instagram'] ?? 'https://www.instagram.com/garhjaisal/';

/* The dining pages share the owner-supplied menu and prices. */
$menuConfig = require __DIR__ . '/include/menu-data.php';
$menuConfig = is_array($menuConfig) ? $menuConfig : [];
$menu = isset($menuConfig['items']) && is_array($menuConfig['items']) ? $menuConfig['items'] : [];
$menuCategories = array_keys($menu);
$menuOwnerConfirmed = !empty($menuConfig['owner_confirmed']) && $menu !== [];
$restaurantGallerySections = require __DIR__ . '/include/gallery-data.php';
$restaurantPhotoSlides = $restaurantGallerySections['restaurant']['images'] ?? [];


$reservationPath = 'restaurant.php';
require __DIR__ . '/include/dining-reservation.php';

$pageUrl = $siteUrl . '/restaurant.php';
$heroImage = $siteUrl . '/' . ltrim($diningHero['src'], '/');

$pageTitle = "Restaurant Menu | Garh Jaisal's Kitchen, Jaisalmer";
$pageDescription = $menuOwnerConfirmed
    ? "Browse breakfast, Rajasthani dishes, drinks and prices at Garh Jaisal's Kitchen inside Jaisalmer Fort. Ask about dietary options or request a table."
    : "Visit Garh Jaisal's Kitchen inside Jaisalmer Fort for rooftop dining. Ask about the current menu, dietary options and table availability.";
$restaurantEntity = [
    '@type' => 'Restaurant',
    '@id' => $pageUrl . '#restaurant',
    'name' => $restaurant['name'],
    'url' => $pageUrl,
    'image' => [$heroImage],
    'servesCuisine' => 'Rajasthani',
    'telephone' => $hotelPhone,
    'address' => gj_schema_hotel($siteUrl, $siteConfig)['address'],
    'hasMap' => $googleMapsUrl,
    'parentOrganization' => ['@id' => $siteUrl . '/#hotel'],
    'acceptsReservations' => true,
    'openingHoursSpecification' => [
        '@type' => 'OpeningHoursSpecification',
        'description' => 'Kitchen hours',
        'opens' => $kitchenHours['opens'],
        'closes' => $kitchenHours['closes'],
    ],
];
if ($menuOwnerConfirmed) {
    $restaurantEntity['hasMenu'] = $pageUrl . '#menu';
}
$restaurantBreadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => $restaurant['name']],
];
?>
<!doctype html>
<html lang="en">
<?php
$faqItems = [
    ['question' => "Where is Garh Jaisal’s Kitchen?", 'answer' => "Garh Jaisal’s Kitchen is located at Fort Kotari Para, inside Jaisalmer Fort, Jaisalmer, Rajasthan 345001."],
    ['question' => "Where can I see the menu and prices?", 'answer' => $menuOwnerConfirmed
        ? "Open our menu to see breakfast, drinks, Rajasthani dishes and prices in Indian rupees. Select View all dishes to read the full menu at once."
        : "Contact the hotel for the current menu and prices."],
    ['question' => "How do I request a table?", 'answer' => "The kitchen is open {$kitchenHoursLabel}, with last orders at {$lastOrderLabel}. Online table requests are for dinner from {$dinnerRequestsFromLabel}. Use the email form or send a WhatsApp message. Your table is reserved once the hotel confirms your date and time. Availability can vary, especially for larger groups."],
    ['question' => "Can I ask about dietary requirements?", 'answer' => "Ask the hotel about current vegetarian, vegan, Jain and allergy options before confirming your meal."],
];
$page = [
    'title' => $pageTitle,
    'description' => $pageDescription,
    'path' => '/restaurant.php',
    'og_type' => 'website',
    'og_title' => $pageTitle,
    'og_description' => $pageDescription,
    'og_image' => '/' . ltrim($diningHero['src'], '/'),
    'og_image_alt' => $diningHero['alt'],
    'twitter_title' => $pageTitle,
    'twitter_description' => $pageDescription,
    'twitter_image' => '/' . ltrim($diningHero['src'], '/'),
    'css' => ['css/restaurant.css', 'css/roof-dining.css', 'css/map-preview.css'],
    'schema' => [
        [
            '@type' => 'WebPage',
            '@id' => $pageUrl . '#webpage',
            'url' => $pageUrl,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'isPartOf' => ['@id' => $siteUrl . '/#website'],
            'mainEntity' => ['@id' => $restaurantEntity['@id']],
            'primaryImageOfPage' => ['@id' => $pageUrl . '#primaryimage'],
            'breadcrumb' => ['@id' => $pageUrl . '#breadcrumb'],
        ],
        [
            '@type' => 'ImageObject',
            '@id' => $pageUrl . '#primaryimage',
            'url' => $heroImage,
        ],
        $restaurantEntity,
        gj_schema_breadcrumb_list($siteUrl, '/restaurant.php', $restaurantBreadcrumbs),
    ],
];
$page['schema'][] = gj_schema_faq($faqItems, $pageUrl);
require __DIR__ . '/include/page-head.php';
?>
<body class="restaurant-page">
<?php include __DIR__ . '/include/header-v2.php'; ?>

<main id="main-content" tabindex="-1">
  <section class="restaurant-hero">
    <div class="site-shell restaurant-hero-grid">
      <div class="restaurant-hero-copy">
        <p class="eyebrow">Rooftop dining · Jaisalmer Fort</p>
        <h1>Garh Jaisal’s Kitchen</h1>
        <p>Rajasthani cooking above the sandstone rooftops of Jaisalmer Fort.</p>
        <p class="restaurant-hours">Kitchen open <?= e($kitchenHoursLabel) ?> · Last order <?= e($lastOrderLabel) ?></p>
        <div class="actions">
          <a class="button button-primary" href="#menu"><?= $menuOwnerConfirmed ? 'View menu' : 'Ask about the menu' ?></a>
          <a class="button button-light" href="#reserve" data-cta-id="enquiry-restaurant-table" data-cta-location="restaurant-hero">Request a table</a>
        </div>
        <p class="restaurant-rooftop-link">The hotel will confirm availability before reserving your table.</p>
        <p class="restaurant-rooftop-link"><a href="roof.php">Explore rooftop dining</a> · <a href="<?= e($waLink) ?>" target="_blank" rel="noopener" data-cta-id="whatsapp-restaurant-hero" data-cta-location="restaurant-hero">WhatsApp</a></p>
      </div>

      <div class="restaurant-hero-media">
        <img
          src="<?= e($diningHero['src']) ?>"
          <?= gj_image_dimension_attributes($diningHero['src'], '(max-width: 760px) 100vw, 45vw') ?>
          alt="<?= e($diningHero['alt']) ?>"
          fetchpriority="high"
        >
      </div>
    </div>

  </section>

  <div class="roof-dining" data-roof-dining data-default-panel="<?= $sent || $errors !== [] ? 'reserve' : 'menu' ?>">
    <nav class="site-shell roof-dining-tabs" aria-label="Dining options">
      <a id="restaurant-menu-tab" href="#menu">Menu</a>
      <a id="restaurant-reserve-tab" href="#reserve">Request a table</a>
    </nav>
    <?php require __DIR__ . '/include/ui/dining-menu.php'; ?>
    <?php require __DIR__ . '/include/ui/dining-reservation.php'; ?>
  </div>

  <section class="section restaurant-moments" aria-labelledby="restaurant-moments-title">
    <div class="site-shell">
      <h2 id="restaurant-moments-title">From breakfast to candlelight</h2>
      <ul class="restaurant-moments-grid" role="list">
        <li>
          <h3>Breakfast Above the Golden City</h3>
          <p>Take your time over breakfast while the city wakes below.</p>
          <?php if ($menuOwnerConfirmed): ?><a class="text-link" href="#breakfast">Browse breakfast</a><?php endif; ?>
        </li>
        <li>
          <h3>Sunset at Garh Jaisal</h3>
          <p>Order a refreshment and bring your camera for the last light over the Fort.</p>
          <?php if ($menuOwnerConfirmed): ?><a class="text-link" href="#drinks-light-bites">Browse drinks and light bites</a><?php endif; ?>
        </li>
        <li>
          <h3>Dinner Under the Stars</h3>
          <p>Request a candlelit rooftop table for an evening overlooking Jaisalmer.</p>
          <a class="text-link" href="#reserve">Request a rooftop table</a>
        </li>
      </ul>
    </div>
  </section>

  <section class="section restaurant-intro">
    <div class="site-shell section-head">
      <h2>On the rooftop</h2>
      <a class="text-link" href="contact.php?topic=dining">Send a dining enquiry →</a>
    </div>
    <div class="site-shell restaurant-gallery-social">
      <div class="restaurant-gallery" aria-label="Restaurant and rooftop photo gallery">
        <?php
        $photoCarousel = [
            'label' => "Garh Jaisal's Kitchen restaurant and rooftop",
            'variant' => 'restaurant',
            'slides' => $restaurantPhotoSlides,
        ];
        require __DIR__ . '/include/ui/photo-carousel.php';
        unset($photoCarousel);
        ?>
      </div>
      <aside class="restaurant-instagram-panel" aria-labelledby="restaurant-instagram-title">
        <p class="eyebrow">Follow along</p>
        <p class="restaurant-instagram-wordmark" aria-hidden="true">Instagram</p>
        <h2 id="restaurant-instagram-title">More moments from the rooftop.</h2>
        <p>See new restaurant photos and reels on the Garh Jaisal Haveli Instagram profile.</p>
        <a class="button button-primary" href="<?= e($instagramUrl) ?>" target="_blank" rel="noopener">Follow @garhjaisal <span aria-hidden="true">↗</span></a>
      </aside>
    </div>
  </section>

  <section class="section restaurant-find-us" aria-labelledby="restaurant-find-us-title">
    <div class="site-shell">
      <div class="section-head">
        <div>
          <p class="eyebrow">Find us</p>
          <h2 id="restaurant-find-us-title">Find Garh Jaisal's Kitchen.</h2>
        </div>
        <p>Open the verified Google Maps destination or scan the QR code to get directions to the restaurant.</p>
      </div>
      <div class="restaurant-find-grid">
        <?php
        $mapPreview = [
            'class' => 'restaurant-map-frame',
            'title' => 'Explore Garh Jaisal’s Kitchen on the map.',
            'description' => 'Load the interactive map only when you need it. The verified location link and QR code remain available beside the preview.',
            'embed_url' => $googleMapsEmbedUrl,
            'frame_title' => 'Google Maps location of Garh Jaisal’s Kitchen inside Jaisalmer Fort',
        ];
        require __DIR__ . '/include/ui/map-preview.php';
        ?>
        <aside class="restaurant-map-qr-card">
          <img
            src="img/restaurant-maps-qr.svg"
            alt="QR code to open Google Maps directions to Garh Jaisal's Kitchen"
            width="370"
            height="370"
            loading="lazy"
            decoding="async"
          >
          <h3>Scan for directions</h3>
          <p>Use your phone camera to open the restaurant's Google Maps destination.</p>
          <a class="text-link" href="<?= e($googleMapsUrl) ?>" target="_blank" rel="noopener">Open directions in Google Maps ↗</a>
        </aside>
      </div>
    </div>
  </section>

  <section class="section site-faq restaurant-faq" aria-labelledby="restaurant-faq-title">
    <div class="site-shell">
      <div class="section-head">
        <div><p class="eyebrow">Common questions</p><h2 id="restaurant-faq-title">Before you request a table.</h2></div>
        <p>The team can confirm current menu details, dietary options and table availability.</p>
      </div>
      <?php
      $faq = [
          'items' => $faqItems,
          'item_class' => 'faq-item',
          'answer_wrapper_class' => 'faq-answer',
      ];
      require __DIR__ . '/include/ui/faq.php';
      ?>
    </div>
  </section>

<?php
$planningPath = [
    'title' => 'Make dining part of your stay',
    'intro' => 'Review rooftop dining details, compare rooms and contact the hotel to confirm current menu, hours and table options.',
    'links' => [
        ['label' => 'Rooftop dining', 'href' => 'roof.php', 'description' => 'Explore the rooftop setting and dinner information.'],
        ['label' => 'Compare rooms', 'href' => 'room.php', 'description' => 'Check room details and current rates for your dates.'],
        ['label' => 'Contact the hotel', 'href' => 'contact.php?topic=dining', 'description' => 'Ask about menu, hours or table availability.'],
    ],
];
require __DIR__ . '/include/ui/planning-path.php';
?>
</main>

<?php include __DIR__ . '/include/footer-v2.php'; ?>
<script src="<?= $htmlEscape($versionedAssetUrl('js/roof-dining.js')) ?>" defer></script>
<script src="<?= $htmlEscape($versionedAssetUrl('js/restaurant.js')) ?>" defer></script>
<script src="<?= $htmlEscape($versionedAssetUrl('js/garh-v2.js')) ?>"></script>
<script src="<?= $htmlEscape($versionedAssetUrl('js/map-preview.js')) ?>" defer></script>
</body>
</html>
