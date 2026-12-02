<?php
$siteConfig = require __DIR__ . '/include/site-config.php';
$experiences = require __DIR__ . '/include/experience-data.php';
$activePage = 'packages';
$siteUrl = rtrim($siteConfig['site_url'], '/');
$analyticsIds = array_values(array_filter((array) ($siteConfig['analytics_ids'] ?? []), 'is_string'));
$canonical = $siteUrl . '/guided-jaisalmer-tour.php';
$items = array_keys(array_filter($experiences, static function ($item) {
    return ($item['status'] ?? 'live') === 'live' && ($item['category'] ?? '') === 'city' && ($item['duration_type'] ?? '') !== 'hub' && empty($item['enquiry_only']);
}));
usort($items, static function ($a, $b) use ($experiences) {
    return ($experiences[$a]['order'] ?? 999) <=> ($experiences[$b]['order'] ?? 999);
});
?>
<!doctype html>
<html lang="en">
<?php
require_once __DIR__ . '/include/schema.php';
$guidedHubHeroImage = 'img/j5.jpg';
$guidedHubHeroAlt = 'Carved sandstone balconies on a historic Jaisalmer haveli';
$guidedHubHeroCaption = trim((string) ($experiences['guided-jaisalmer-tour']['hero_caption'] ?? ''));
$guidedHubHeroImageObject = gj_schema_image_object(
    $siteUrl,
    $guidedHubHeroImage,
    $guidedHubHeroCaption,
    $guidedHubHeroAlt
);
$experienceHubMedia = [
    'source' => $guidedHubHeroImage,
    'alt' => $guidedHubHeroAlt,
    'caption' => $guidedHubHeroCaption,
];
$faqItems = [
    ['question' => "Which guided tour lengths are listed?", 'answer' => "The hub links to half-day and full-day Jaisalmer tour options, alongside the walk inside Jaisalmer Fort."],
    ['question' => "Can the guided route be adjusted?", 'answer' => "The route can be adjusted around your interests, opening hours and the time available on your travel date."],
    ['question' => "What should I confirm before booking?", 'answer' => "Ask the hotel to confirm the current price, route, guide availability and language, entry fees where applicable, and pickup arrangements."],
];
$page = [
    'title' => 'Guided Jaisalmer Tours from the Fort | Garh Jaisal Haveli',
    'description' => 'Compare half-day and full-day guided Jaisalmer tours from the Fort. Confirm guide availability, language, itinerary and current price.',
    'path' => '/guided-jaisalmer-tour.php',
    'og_title' => 'Guided Jaisalmer Tours from the Fort | Garh Jaisal Haveli',
    'og_description' => 'Compare half-day and full-day guided Jaisalmer tours from the Fort. Confirm guide availability, language, itinerary and current price.',
    'og_image' => '/' . ltrim($guidedHubHeroImage, '/'),
    'og_image_alt' => $guidedHubHeroAlt,
    'twitter_title' => 'Guided Jaisalmer Tours from the Fort | Garh Jaisal Haveli',
    'twitter_description' => 'Compare half-day and full-day guided Jaisalmer tours from the Fort. Confirm guide availability, language, itinerary and current price.',
    'twitter_image' => '/' . ltrim($guidedHubHeroImage, '/'),
    'css' => ['css/experiences.css'],
    'schema' => [
        [
            '@type' => 'WebPage',
            '@id' => $canonical . '#webpage',
            'url' => $canonical,
            'name' => 'Guided Jaisalmer Tours from the Fort | Garh Jaisal Haveli',
            'description' => 'Explore Jaisalmer with guided half-day and full-day routes from Garh Jaisal Haveli inside the Fort. Compare options and confirm guide availability, language, itinerary and current price for your dates.',
            'primaryImageOfPage' => $guidedHubHeroImageObject,
            'isPartOf' => ['@id' => $siteUrl . '/#website'],
            'about' => ['@id' => $siteUrl . '/#hotel'],
            'breadcrumb' => ['@id' => $canonical . '#breadcrumb'],
        ],
        [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteUrl . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Experiences', 'item' => $siteUrl . '/pack.php'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Guided Jaisalmer Tours', 'item' => $canonical],
            ],
        ],
    ],
];
$page['schema'][] = gj_schema_faq($faqItems, $canonical);
require __DIR__ . '/include/page-head.php';
?>
<body>
<?php include __DIR__ . '/include/header-v2.php'; ?>
<main id="main-content" tabindex="-1">
  <section class="experience-hero">
    <?php require __DIR__ . '/include/ui/experience-hub-media.php'; ?>
    <div class="site-shell experience-hero-content">
      <nav class="experience-breadcrumbs" aria-label="Breadcrumb">
        <a href="/">Home</a><span aria-hidden="true">/</span><a href="pack.php">Experiences</a><span aria-hidden="true">/</span><span aria-current="page">Guided Jaisalmer Tours</span>
      </nav>
      <p class="eyebrow">Jaisalmer tours</p>
      <h1>See Jaisalmer with a guide, at your pace.</h1>
      <p>Choose a focused Fort walk, a half-day exploration or a fuller day across Jaisalmer's heritage areas. Tell us what interests you and how much time you have; the route, guide language and current price are confirmed for your date.</p>
      <div class="actions experience-hero-actions">
        <a class="button button-primary" href="contact.php?topic=visit-planning">Plan my guided tour</a>
        <a class="button button-light" href="#guided-options">Compare tour options</a>
      </div>
    </div>
  </section>

  <section class="section" id="guided-options">
    <div class="site-shell">
      <div class="section-head">
        <div>
          <p class="eyebrow">Guided city experiences</p>
          <h2>Choose the pace that fits your stay.</h2>
        </div>
        <p>The route can be adjusted around your interests, opening hours and the time available on your travel date.</p>
      </div>

      <div class="experience-card-grid experience-card-grid--two">
        <?php foreach ($items as $slug): $item = $experiences[$slug]; ?>
          <article class="experience-card">
            <a href="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>.php">
              <img src="<?= htmlspecialchars($item['hero_image'], ENT_QUOTES, 'UTF-8') ?>" <?= gj_image_dimension_attributes($item['hero_image'], '(max-width: 760px) 100vw, 50vw') ?> alt="<?= htmlspecialchars($item['hero_alt'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" decoding="async">
              <div>
                <p class="experience-card-kicker"><?= htmlspecialchars($item['eyebrow'], ENT_QUOTES, 'UTF-8') ?></p>
                <h2><?= htmlspecialchars($item['h1'], ENT_QUOTES, 'UTF-8') ?></h2>
                <p><?= htmlspecialchars($item['summary'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php
                $experienceCardItem = $item;
                $experienceCardFactPriority = ['Duration', 'Overnight', 'Accommodation', 'Camel ride', 'Meals', 'Evening', 'Return', 'Focus', 'Best for', 'Guide languages'];
                $experienceCardFactLimit = 3;
                require __DIR__ . '/include/ui/experience-card-facts.php';
                unset($experienceCardItem, $experienceCardFactPriority, $experienceCardFactLimit);
                ?>
                <span class="experience-card-detail-cta">More details →</span>
              </div>
            </a>
            <div class="experience-card-plan-action">
              <?php
              $tripItem = ['id' => $slug, 'title' => $item['h1'], 'url' => $slug . '.php'];
              $tripButtonClass = 'button button-secondary';
              require __DIR__ . '/include/ui/trip-add-button.php';
              unset($tripItem, $tripButtonClass);
              ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php
  $experiencePhotoCollections = require __DIR__ . '/include/experience-photo-collections.php';
  $cityPhotoCollection = $experiencePhotoCollections['guided-jaisalmer-tour'] ?? [];
  ?>
  <?php if (count($cityPhotoCollection['slides'] ?? []) > 1): ?>
    <section class="section experience-photo-gallery" data-story-reveal aria-labelledby="city-photo-gallery-title">
      <div class="site-shell">
        <div class="section-head">
          <div><p class="eyebrow">City photo gallery</p><h2 id="city-photo-gallery-title"><?= htmlspecialchars((string) ($cityPhotoCollection['title'] ?? 'Jaisalmer heritage in pictures'), ENT_QUOTES, 'UTF-8') ?></h2></div>
          <p><?= htmlspecialchars((string) ($cityPhotoCollection['intro'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <?php
        $photoCarousel = [
            'label' => (string) ($cityPhotoCollection['title'] ?? 'Jaisalmer photo gallery'),
            'variant' => 'experience',
            'slides' => $cityPhotoCollection['slides'],
        ];
        require __DIR__ . '/include/ui/photo-carousel.php';
        unset($photoCarousel);
        ?>
      </div>
    </section>
  <?php endif; ?>

  <section class="section route-planner">
    <div class="site-shell">
      <div class="section-head">
        <div>
          <p class="eyebrow">A practical choice</p>
          <h2>Begin with the place you came to see.</h2>
        </div>
        <p>Starting from Garh Jaisal Haveli puts you inside the Fort's lanes already. Ask the hotel to confirm where your guide will meet you, how the route works on foot and whether transport is needed for any stops beyond the Fort.</p>
      </div>
      <div class="planner-grid planner-grid--two">
        <article><strong>Limited time</strong><p>The half-day tour covers the Fort’s Jain temples, a local temple, the heritage lanes and Patwon Ki Haveli.</p></article>
        <article><strong>More time to explore</strong><p>The full-day tour adds Nathmal Ki Haveli, Salim Singh Ki Haveli and a walk beside Gadisar Lake.</p></article>
      </div>
      <div class="actions guided-tour-planning-actions">
        <a class="button button-secondary" href="catalogue.php">Build your trip shortlist</a>
        <a class="text-link" href="car-tours.php#proposed-itineraries">Explore private car day-tour ideas →</a>
      </div>
    </div>
  </section>

  <?php require __DIR__ . '/include/ui/stay-booking-note.php'; ?>

  <section class="section experience-cta">
    <div class="site-shell experience-cta-inner">
      <p class="eyebrow">Plan your Jaisalmer stay</p>
      <h2>Give Jaisalmer the time it deserves.</h2>
      <p>Share your date, preferred language and interests. We will confirm guide availability, the route, current price and any applicable entry fees.</p>
      <div class="actions"><a class="button button-primary" href="contact.php">Contact us</a><a class="button button-secondary" href="desert-safari.php">Explore desert safaris</a></div>
    </div>
  </section>

  <section class="section site-faq guided-tours-faq" aria-labelledby="guided-tours-faq-title">
    <div class="site-shell">
      <div class="section-head">
        <div><p class="eyebrow">Common questions</p><h2 id="guided-tours-faq-title">Before choosing a guided tour.</h2></div>
        <p>Confirm the itinerary and current arrangements before finalising your plan.</p>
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
    'title' => 'Explore more of Jaisalmer',
    'intro' => 'Pair a guided walk with an arrival plan or a desert outing. Routes, guide availability and current prices should be confirmed.',
    'links' => [
        ['label' => 'Fort walk', 'href' => 'city-tour.php', 'description' => 'Review the Fort walk and its access considerations.'],
        ['label' => 'Half-day and full-day tours', 'href' => 'car-tours.php', 'description' => 'Compare existing guided and car-arrangement options.'],
        ['label' => 'Desert experiences', 'href' => 'desert-safari.php', 'description' => 'Plan a camel safari or overnight desert option.'],
    ],
];
require __DIR__ . '/include/ui/planning-path.php';
?>
</main>
<?php include __DIR__ . '/include/footer-v2.php'; ?>
<script src="<?= $htmlEscape($versionedAssetUrl('js/garh-v2.js')) ?>"></script>
</body>
</html>
