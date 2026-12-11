<?php
$siteConfig = require __DIR__ . '/include/site-config.php';
$experiences = require __DIR__ . '/include/experience-data.php';
$activePage = 'packages';
$siteUrl = rtrim($siteConfig['site_url'], '/');
$analyticsIds = array_values(array_filter((array) ($siteConfig['analytics_ids'] ?? []), 'is_string'));
$canonical = $siteUrl . '/guided-jaisalmer-tour.php';
$walk = $experiences['guided-jaisalmer-tour'];
?>
<!doctype html>
<html lang="en">
<?php
require_once __DIR__ . '/include/schema.php';
$guidedHubHeroImage = $walk['hero_image'];
$guidedHubHeroAlt = $walk['hero_alt'];
$guidedHubHeroCaption = trim((string) ($walk['hero_caption'] ?? ''));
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
    ['question' => 'When is the free guided walk?', 'answer' => 'It starts at 9 am every day and takes about 2.5 hours. The walk is offered in English only.'],
    ['question' => 'How do I join the walk?', 'answer' => 'Register in person at Garh Jaisal Haveli inside Jaisalmer Fort.'],
    ['question' => 'Does the walk include admission fees?', 'answer' => 'The guided walk is free. Any admission charges at the stops are separate.'],
];
$page = [
    'title' => $walk['title'],
    'description' => $walk['description'],
    'path' => '/guided-jaisalmer-tour.php',
    'og_title' => $walk['title'],
    'og_description' => $walk['description'],
    'og_image' => '/' . ltrim($guidedHubHeroImage, '/'),
    'og_image_alt' => $guidedHubHeroAlt,
    'twitter_title' => $walk['title'],
    'twitter_description' => $walk['description'],
    'twitter_image' => '/' . ltrim($guidedHubHeroImage, '/'),
    'css' => ['css/experiences.css'],
    'schema' => [
        [
            '@type' => 'WebPage',
            '@id' => $canonical . '#webpage',
            'url' => $canonical,
            'name' => $walk['title'],
            'description' => $walk['description'],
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
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Free Guided Walk', 'item' => $canonical],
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
        <a href="/">Home</a><span aria-hidden="true">/</span><a href="pack.php">Experiences</a><span aria-hidden="true">/</span><span aria-current="page">Free Guided Walk</span>
      </nav>
      <p class="eyebrow">From Garh Jaisal Haveli</p>
      <h1>Free guided walk in Jaisalmer</h1>
      <p>The free walk starts at 9 am every day and takes about 2.5 hours. The walk is offered in English only.</p>
      <div class="actions experience-hero-actions">
        <a class="button button-primary" href="#guided-registration">How to join</a>
        <a class="button button-light" href="#guided-options">See the route</a>
      </div>
    </div>
  </section>

  <section class="section" id="guided-options" aria-labelledby="guided-route-title">
    <div class="site-shell">
      <div class="section-head">
        <div>
          <h2 id="guided-route-title">Where the walk may take you</h2>
          <p>Allow about 2.5 hours. The route depends on opening hours and access. Any admission charges are separate.</p>
        </div>
      </div>
      <ol class="experience-route-stops">
        <li><strong>Meet at Garh Jaisal Haveli.</strong> Start the walk inside the Fort.</li>
        <li><strong>Explore the Fort lanes.</strong> Walk through the lived-in streets and learn how the Fort works today.</li>
        <li><strong>Visit the temple area.</strong> See the Jain temples and a local temple where visitor access allows.</li>
        <li><strong>Continue to Patwon Ki Haveli.</strong> Finish with the carved sandstone façades of the old city.</li>
      </ol>
      <div id="guided-registration" class="tour-confirmation conversion-checklist">
        <h3>Register at the hotel</h3>
        <p>Sign up in person at Garh Jaisal Haveli inside Jaisalmer Fort.</p>
        <a class="text-link" href="direction.php">Get directions to the haveli →</a>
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

  <div class="section">
    <div class="site-shell actions guided-tour-planning-actions">
      <a class="button button-secondary" href="pack.php">See all experiences</a>
      <a class="text-link" href="car-tours.php#proposed-itineraries">Explore private car day-tour ideas →</a>
    </div>
  </div>

  <section class="section site-faq guided-tours-faq" aria-labelledby="guided-tours-faq-title">
    <div class="site-shell">
      <div class="section-head">
        <div><p class="eyebrow">Common questions</p><h2 id="guided-tours-faq-title">About the free guided walk</h2></div>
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
    'intro' => 'Plan the rest of your stay around the morning walk.',
    'links' => [
        ['label' => 'Private Fort walk enquiry', 'href' => 'city-tour.php', 'description' => 'Ask about a separate private walk.'],
        ['label' => 'Private car outings', 'href' => 'car-tours.php', 'description' => 'Explore car arrangements and day-trip ideas.'],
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
