<?php
$siteConfig = require __DIR__ . '/include/site-config.php';
$experiences = require __DIR__ . '/include/experience-data.php';
$activePage = 'packages';
$siteUrl = rtrim($siteConfig['site_url'], '/');
$analyticsIds = array_values(array_filter((array) ($siteConfig['analytics_ids'] ?? []), 'is_string'));
$canonical = $siteUrl . '/guided-jaisalmer-tour.php';
$walk = $experiences['guided-jaisalmer-tour'];
$walkStops = [
    ['Garh Jaisal Haveli', 'Meet your guide at the hotel inside Jaisalmer Fort. The walk leaves at 9 am every morning.'],
    ['Jain temples', 'Visit the Jain temple complex inside the Fort and look for the carved sandstone details. Temple entry follows opening hours and visitor rules.'],
    ['Fort lanes', 'Follow the narrow lanes past sandstone homes and balconies to see how Jaisalmer’s living Fort fits together.'],
    ['Old-city streets', 'Head down from the Fort and walk through the local streets below the ramparts.'],
    ['Historic havelis', 'See the carved façades of Jaisalmer’s historic homes, including Patwon Ki Haveli.'],
    ['Fort Square or Fort Gate', 'Walk back toward the Fort. Your guide ends the tour at Fort Square or the Fort Gate.'],
];
?>
<!doctype html>
<html lang="en">
<?php
require_once __DIR__ . '/include/schema.php';
require_once __DIR__ . '/include/image-metadata.php';
$guidedHubHeroImage = $walk['hero_image'];
$guidedHubPreload = gj_image_responsive_preload_descriptor($guidedHubHeroImage, '100vw');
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
    'preload' => $guidedHubPreload ? [$guidedHubPreload] : [],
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
  <section class="experience-hero guided-walk-hero">
    <?php require __DIR__ . '/include/ui/experience-hub-media.php'; ?>
    <div class="site-shell experience-hero-content">
      <nav class="experience-breadcrumbs" aria-label="Breadcrumb">
        <a href="/">Home</a><span aria-hidden="true">/</span><a href="pack.php">Experiences</a><span aria-hidden="true">/</span><span aria-current="page">Free Guided Walk</span>
      </nav>
      <p class="eyebrow">The Heritage Walk</p>
      <h1>Free guided walk in Jaisalmer</h1>
      <p>Starts at Garh Jaisal Haveli at 9 am every day. About 2.5 hours on foot, in English only.</p>
      <div class="actions experience-hero-actions">
        <a class="button button-primary" href="#guided-options">See the route</a>
        <a class="button button-light" href="#guided-registration">How to join</a>
      </div>
    </div>
  </section>

  <section class="section" id="guided-options" aria-labelledby="guided-route-title">
    <div class="site-shell">
      <div class="section-head">
        <div>
          <h2 id="guided-route-title">Follow the Heritage Walk</h2>
          <p>From the hotel through the Fort and old city, then back to the Fort. Any admission fees are separate.</p>
        </div>
      </div>
      <ol class="heritage-trail" role="list">
        <?php foreach ($walkStops as $index => [$stop, $description]): ?>
          <li>
            <span class="trail-stop" aria-hidden="true"><?= $index + 1 ?></span>
            <div>
              <?php if ($index === 0): ?><p class="trail-milestone">Start · 9 am</p><?php endif; ?>
              <?php if ($index === count($walkStops) - 1): ?><p class="trail-milestone">Finish · About 2½ hours from the start</p><?php endif; ?>
              <h3><?= $htmlEscape($stop) ?></h3>
              <p><?= $htmlEscape($description) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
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
