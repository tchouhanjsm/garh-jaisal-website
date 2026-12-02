<?php
/**
 * Shared renderer for individual experience pages.
 * Set $experienceSlug before including this file.
 */

$siteConfig = require __DIR__ . '/site-config.php';
$experiences = require __DIR__ . '/experience-data.php';

$studioAllowDraftPreview = isset($studioAllowDraftPreview) && $studioAllowDraftPreview === true;
$experienceSlug = $experienceSlug ?? '';
$experience = $experiences[$experienceSlug] ?? null;
if (is_array($experience) && ($experience['status'] ?? 'live') !== 'live' && !$studioAllowDraftPreview) {
    $experience = null;
}

if (!$experience) {
    http_response_code(404);
    $experience = [
        'slug' => 'not-found',
        'status' => 'hidden',
        'title' => 'Experience not found | Garh Jaisal Haveli',
        'description' => 'The requested experience could not be found.',
        'h1' => 'Experience not found',
        'eyebrow' => 'Garh Jaisal Haveli',
        'hero_image' => 'img/v2/facade.jpg',
        'hero_width' => 1333,
        'hero_height' => 2000,
        'hero_alt' => 'Garh Jaisal Haveli inside Jaisalmer Fort',
        'hero_caption' => 'Confirm the details that depend on your travel date before making arrangements.',
        'summary' => 'The experience you requested is not available.',
        'at_a_glance' => [],
        'timeline_label' => 'Itinerary',
        'timeline_note' => '',
        'timeline' => [],
        'included' => [],
        'not_included' => [],
        'best_for' => '',
        'before_book' => '',
        'related' => [],
    ];
}

$experienceHeroAlt = trim((string) ($experience['hero_alt'] ?? ''));
if ($experienceHeroAlt === '') {
    throw new RuntimeException('Experience page requires a non-empty hero_alt: ' . (string) ($experience['slug'] ?? 'unknown'));
}
$experienceHeroCaption = trim((string) ($experience['hero_caption'] ?? ''));
if ($experienceHeroCaption === '') {
    if (!empty($studioAllowDraftPreview)) {
        $experienceHeroCaption = 'Draft preview image — add a reviewed caption before publishing.';
    } else {
        throw new RuntimeException('Experience page requires a non-empty hero_caption: ' . (string) ($experience['slug'] ?? 'unknown'));
    }
}
if (($experience['status'] ?? 'live') === 'live'
    && (strlen($experienceHeroCaption) < 20 || strlen($experienceHeroCaption) > 180)) {
    throw new RuntimeException('Experience page hero_caption must contain 20–180 characters: ' . (string) ($experience['slug'] ?? 'unknown'));
}

require_once __DIR__ . '/image-metadata.php';
$experienceHeroImageAttributes = gj_image_dimension_attributes($experience['hero_image'], '100vw');
$experienceHeroPreload = gj_image_responsive_preload_descriptor($experience['hero_image'], '100vw');

$activePage = 'packages';
$siteUrl = rtrim($siteConfig['site_url'], '/');
$experiencePath = '/' . ($experience['slug'] === 'not-found' ? 'pack' : $experience['slug']) . '.php';
$canonical = $siteUrl . $experiencePath;

$breadcrumbs = [
    ['name' => 'Home', 'url' => $siteUrl . '/'],
    ['name' => 'Experiences', 'url' => $siteUrl . '/pack.php'],
];
$parentSlug = $experience['parent'] ?? 'pack';
if ($parentSlug !== 'pack' && isset($experiences[$parentSlug]) && ($experiences[$parentSlug]['status'] ?? 'live') === 'live') {
    $breadcrumbs[] = [
        'name' => $experiences[$parentSlug]['h1'],
        'url' => $siteUrl . '/' . $parentSlug . '.php',
    ];
}
$breadcrumbs[] = ['name' => $experience['h1'], 'url' => $canonical];
$isIndexableExperience = ($experience['status'] ?? 'live') === 'live';
$experiencePhotoCollections = require __DIR__ . '/experience-photo-collections.php';
$experiencePhotoCollection = $experiencePhotoCollections[$experience['slug']] ?? [];
$experienceGallerySlides = !empty($experience['gallery'])
    ? $experience['gallery']
    : ($experiencePhotoCollection['slides'] ?? []);
$experienceGalleryTitle = (string) ($experience['gallery_title'] ?? $experiencePhotoCollection['title'] ?? 'Explore the experience');
$experienceGalleryIntro = (string) ($experience['gallery_intro'] ?? $experiencePhotoCollection['intro'] ?? 'Explore photos from the existing experience collection. Confirm the exact route and arrangements for your date.');

$enquiryOnly = !empty($experience['enquiry_only']);
$sampleRoutes = $experience['sample_routes'] ?? [];
$experienceContactUrl = 'contact.php';
$experienceContactLabel = 'Ask about availability';
$experienceBottomContactLabel = 'Contact us';
$isWhatsAppCityTour = in_array($experience['slug'] ?? '', ['half-day-jaisalmer-tour', 'full-day-jaisalmer-tour'], true);
if ($enquiryOnly) {
    $experienceContactUrl = (string) $experience['planning_url'];
    $experienceContactLabel = 'Plan your enquiry';
    $experienceBottomContactLabel = 'Plan your enquiry';
} elseif ($isWhatsAppCityTour) {
    $message = 'Hello, I would like to enquire about the ' . $experience['h1'] . '. '
        . 'Travel date: [add date]. Preferred guide language: [add language]. '
        . 'Please confirm the current price, route, guide availability, start time and any applicable entry fees.';
    $experienceContactUrl = rtrim($siteConfig['whatsapp_url'], '/') . '?text=' . rawurlencode($message);
    $experienceContactLabel = 'Ask on WhatsApp';
    $experienceBottomContactLabel = 'Ask on WhatsApp';
} elseif ($isIndexableExperience && ($experience['duration_type'] ?? 'hub') !== 'hub' && !empty($experience['slug'])) {
    $experienceContactUrl .= '?experience=' . rawurlencode((string) $experience['slug']);
}

require_once __DIR__ . '/schema.php';
$experienceHeroImageObject = gj_schema_image_object($siteUrl, $experience['hero_image'], $experienceHeroCaption, $experienceHeroAlt);

$schemaGraph = [
    [
        '@type' => 'WebPage',
        '@id' => $canonical . '#webpage',
        'url' => $canonical,
        'name' => $experience['title'],
        'description' => $experience['description'],
        'isPartOf' => ['@id' => $siteUrl . '/#website'],
        'about' => ['@id' => $siteUrl . '/#hotel'],
        'breadcrumb' => ['@id' => $canonical . '#breadcrumb'],
        'inLanguage' => 'en',
        'primaryImageOfPage' => $experienceHeroImageObject,
    ],
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [],
    ],
];

foreach ($breadcrumbs as $index => $crumb) {
    $schemaGraph[1]['itemListElement'][] = [
        '@type' => 'ListItem',
        'position' => $index + 1,
        'name' => $crumb['name'],
        'item' => $crumb['url'],
    ];
}
?>
<!doctype html>
<html lang="en">
<?php
$page = [
    'title' => $experience['title'],
    'description' => $experience['description'],
    'path' => $experiencePath,
    'robots' => $isIndexableExperience ? 'index,follow' : 'noindex,follow',
    'og_type' => 'website',
    'og_title' => $experience['title'],
    'og_description' => $experience['description'],
    'og_image' => '/' . ltrim($experience['hero_image'], '/'),
    'og_image_alt' => $experienceHeroAlt,
    'twitter_title' => $experience['title'],
    'twitter_description' => $experience['description'],
    'twitter_image' => '/' . ltrim($experience['hero_image'], '/'),
    'twitter_image_alt' => $experienceHeroAlt,
    'css' => ['css/experiences.css', 'css/thar-sunset-story.css'],
    'preload' => is_array($experienceHeroPreload) ? [$experienceHeroPreload] : [],
    'schema' => $schemaGraph,
];
require __DIR__ . '/page-head.php';
?>

<body>
<?php include __DIR__ . '/header-v2.php'; ?>

<main id="main-content" class="thar-sunset-story thar-sunset-story--experience" tabindex="-1">
  <section class="experience-hero">
    <div class="experience-hero-media">
      <img
        src="<?= htmlspecialchars($experience['hero_image'], ENT_QUOTES, 'UTF-8') ?>"
        alt="<?= htmlspecialchars($experience['hero_alt'], ENT_QUOTES, 'UTF-8') ?>"
        <?= $experienceHeroImageAttributes ?>
        fetchpriority="high"
        decoding="async"
        aria-describedby="experience-hero-caption">
      <div class="experience-hero-overlay"></div>
    </div>

    <div class="site-shell experience-hero-content">
      <nav class="experience-breadcrumbs" aria-label="Breadcrumb">
        <?php foreach ($breadcrumbs as $index => $crumb): ?>
          <?php if ($index > 0): ?><span aria-hidden="true">/</span><?php endif; ?>
          <?php if ($index === count($breadcrumbs) - 1): ?>
            <span aria-current="page"><?= htmlspecialchars($crumb['name'], ENT_QUOTES, 'UTF-8') ?></span>
          <?php else: ?>
            <a href="<?= htmlspecialchars(str_replace($siteUrl . '/', '', $crumb['url']) ?: './', ENT_QUOTES, 'UTF-8') ?>">
              <?= htmlspecialchars($crumb['name'], ENT_QUOTES, 'UTF-8') ?>
            </a>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>

      <p class="eyebrow"><?= htmlspecialchars($experience['eyebrow'], ENT_QUOTES, 'UTF-8') ?></p>
      <h1><?= htmlspecialchars($experience['h1'], ENT_QUOTES, 'UTF-8') ?></h1>
      <p><?= htmlspecialchars($experience['summary'], ENT_QUOTES, 'UTF-8') ?></p>
      <div class="actions experience-hero-actions">
        <a class="button button-primary" href="<?= htmlspecialchars($experienceContactUrl, ENT_QUOTES, 'UTF-8') ?>" data-cta-id="enquiry-experience-hero" data-cta-location="experience-hero" <?= $isWhatsAppCityTour ? 'target="_blank" rel="noopener"' : '' ?>><?= htmlspecialchars($experienceContactLabel, ENT_QUOTES, 'UTF-8') ?></a>
<?php if ($isIndexableExperience && ($experience['duration_type'] ?? 'hub') !== 'hub'): ?>
        <?php
        $tripItem = ['id' => $experience['slug'], 'title' => $experience['h1'], 'url' => $experience['slug'] . '.php'];
        $tripButtonClass = 'button button-light';
        require __DIR__ . '/ui/trip-add-button.php';
        ?>
<?php endif; ?>
<?php if ($isIndexableExperience && ($experience['duration_type'] ?? 'hub') === 'hub'): ?>
        <a class="button button-light" href="catalogue.php">Build your trip shortlist</a>
<?php endif; ?>
      </div>
      <p class="conversion-note experience-enquiry-note">An enquiry is not a confirmed booking. We will confirm current availability, route, timings and inclusions for your date before you decide.</p>
    </div>
  </section>

  <p id="experience-hero-caption" class="experience-hero-caption"><?= htmlspecialchars($experienceHeroCaption, ENT_QUOTES, 'UTF-8') ?></p>

  <nav class="experience-section-nav" aria-label="Experience page sections">
    <div class="site-shell experience-section-nav-inner">
      <a href="#experience-overview">At a glance</a>
      <a href="#experience-itinerary"><?= $sampleRoutes ? 'Sample itineraries' : ($enquiryOnly ? 'Ideas' : 'Itinerary') ?></a>
      <?php if (count($experienceGallerySlides) > 1): ?>
        <a href="#experience-photo-gallery">Photo gallery</a>
      <?php endif; ?>
      <a href="#experience-details"><?= $enquiryOnly ? 'What to discuss' : "What's included" ?></a>
      <?php if (!empty($experience['faq'])): ?>
        <a href="#experience-faq">Questions</a>
      <?php endif; ?>
    </div>
  </nav>

  <section class="section experience-overview" data-story-reveal id="experience-overview" aria-labelledby="experience-overview-title">
    <div class="site-shell">
      <div class="section-head">
        <div>
          <p class="eyebrow">At a glance</p>
          <h2 id="experience-overview-title">Know what to expect.</h2>
        </div>
        <p><?= htmlspecialchars($experience['best_for'], ENT_QUOTES, 'UTF-8') ?></p>
      </div>

      <div class="glance-grid">
        <?php foreach ($experience['at_a_glance'] as $label => $value): ?>
          <div class="glance-item">
            <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
            <strong><?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?></strong>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section experience-itinerary" data-story-reveal id="experience-itinerary" aria-labelledby="experience-itinerary-title">
    <div class="site-shell">
      <div class="section-head">
        <div>
          <p class="eyebrow"><?= htmlspecialchars($experience['timeline_label'], ENT_QUOTES, 'UTF-8') ?></p>
          <h2 id="experience-itinerary-title"><?= $sampleRoutes ? 'Compare sample routes.' : ($enquiryOnly ? 'Shape your journey.' : 'Follow the experience.') ?></h2>
        </div>
        <p><?= htmlspecialchars($experience['timeline_note'], ENT_QUOTES, 'UTF-8') ?></p>
      </div>

      <?php if ($sampleRoutes): ?>
        <div class="sample-route-list">
          <?php foreach ($sampleRoutes as $routeKey => $route): ?>
            <article class="sample-route">
              <div class="sample-route-head">
                <div>
                  <p class="eyebrow">Sample itinerary · <?= (int) $route['duration'] ?> days</p>
                  <h3><?= htmlspecialchars($route['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                  <p class="sample-route-stops"><?= htmlspecialchars($route['route'], ENT_QUOTES, 'UTF-8') ?></p>
                  <p><?= htmlspecialchars($route['text'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <a class="button button-primary"
                   href="custom-itinerary.php?mode=rajasthan&amp;idea=<?= rawurlencode($routeKey) ?>#custom-itinerary-form"
                   data-cta-id="quote-<?= htmlspecialchars($routeKey, ENT_QUOTES, 'UTF-8') ?>"
                   data-cta-location="rajasthan-sample-routes">Request a quote<span class="sr-only"> for <?= htmlspecialchars($route['title'], ENT_QUOTES, 'UTF-8') ?></span></a>
              </div>
              <details class="sample-route-details">
                <summary>See the day-by-day itinerary<span class="sr-only"> for <?= htmlspecialchars($route['title'], ENT_QUOTES, 'UTF-8') ?></span></summary>
                <ol class="sample-route-days">
                  <?php foreach ($route['days'] as $day): ?>
                    <li>
                      <span class="sample-route-day"><?= htmlspecialchars($day['days'], ENT_QUOTES, 'UTF-8') ?></span>
                      <div>
                        <h4><?= htmlspecialchars($day['stop'], ENT_QUOTES, 'UTF-8') ?></h4>
                        <?php if (!empty($day['drive'])): ?>
                          <p class="sample-route-drive"><?= htmlspecialchars($day['drive'], ENT_QUOTES, 'UTF-8') ?> driving</p>
                        <?php endif; ?>
                        <p><?= htmlspecialchars($day['text'], ENT_QUOTES, 'UTF-8') ?></p>
                      </div>
                    </li>
                  <?php endforeach; ?>
                </ol>
                <p class="sample-route-source"><a href="<?= htmlspecialchars($route['source_url'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($route['source_label'], ENT_QUOTES, 'UTF-8') ?></a></p>
              </details>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <ol class="experience-timeline">
          <?php foreach ($experience['timeline'] as $item): ?>
            <li>
              <span class="timeline-step"><?= htmlspecialchars($item['step'], ENT_QUOTES, 'UTF-8') ?></span>
              <div>
                <h3><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($item['text'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </div>
  </section>

  <?php if (count($experienceGallerySlides) > 1): ?>
    <section class="section experience-photo-gallery" data-story-reveal id="experience-photo-gallery" aria-labelledby="experience-photo-gallery-title">
      <div class="site-shell">
        <div class="section-head">
          <div><p class="eyebrow">Photo gallery</p><h2 id="experience-photo-gallery-title"><?= htmlspecialchars($experienceGalleryTitle, ENT_QUOTES, 'UTF-8') ?></h2></div>
          <p><?= htmlspecialchars($experienceGalleryIntro, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="experience-photo-grid" data-experience-gallery>
          <?php
          $photoCarousel = [
              'label' => $experienceGalleryTitle,
              'variant' => 'experience',
              'slides' => $experienceGallerySlides,
          ];
          require __DIR__ . '/ui/photo-carousel.php';
          unset($photoCarousel);
          ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($experience['facilities'])): ?>
    <section class="section experience-facilities" data-story-reveal aria-labelledby="experience-facilities-title">
      <div class="site-shell">
        <div class="section-head">
          <div><p class="eyebrow">Comforts included</p><h2 id="experience-facilities-title">Facilities in every Swiss tent</h2></div>
          <p>Each tent is equipped with the everyday comforts you need for an overnight stay in the desert.</p>
        </div>
        <ul class="experience-facility-grid">
          <?php foreach ($experience['facilities'] as $facility): ?>
            <li><span class="experience-facility-check" aria-hidden="true">✓</span><span><?= htmlspecialchars($facility, ENT_QUOTES, 'UTF-8') ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  <?php endif; ?>

  <section class="section experience-details" data-story-reveal id="experience-details" aria-labelledby="experience-details-title">
    <div class="site-shell experience-details-grid">
      <div class="experience-detail-card">
        <p class="eyebrow"><?= $enquiryOnly ? 'Your quote' : 'Included' ?></p>
        <h2 id="experience-details-title"><?= $enquiryOnly ? 'What to discuss' : "What's included" ?></h2>
        <ul>
          <?php foreach ($experience['included'] as $item): ?>
            <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="experience-detail-card">
        <p class="eyebrow">Before you book</p>
        <h2>Good to know</h2>
        <p><?= htmlspecialchars($experience['before_book'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php if (!empty($experience['not_included'])): ?>
          <h3>Not included</h3>
          <ul>
            <?php foreach ($experience['not_included'] as $item): ?>
              <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php if (($experience['status'] ?? 'live') === 'live'): ?>
    <?php require __DIR__ . '/ui/experience-conversion-checkpoint.php'; ?>
  <?php endif; ?>

  <?php if (!empty($experience['faq'])): ?>
    <section class="section experience-faq" data-story-reveal id="experience-faq" aria-label="Questions about this experience">
      <div class="site-shell">
        <?php
        $sectionHead = [
            'eyebrow' => 'Questions',
            'h2' => 'Questions about this experience.',
            'intro' => 'Practical answers to help you choose.',
        ];
        require __DIR__ . '/ui/section-head.php';

        $faq = [
            'items' => $experience['faq'],
            'list_class' => 'faq-list',
            'item_class' => 'faq-item',
            'answer_wrapper_class' => 'faq-answer',
        ];
        require __DIR__ . '/ui/faq.php';
        ?>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($experience['related'])): ?>
    <section class="section related-experiences" data-story-reveal>
      <div class="site-shell">
        <div class="section-head">
          <div>
            <p class="eyebrow">Related experiences</p>
            <h2>Compare other ways to explore.</h2>
          </div>
          <a class="text-link" href="pack.php">See all packages →</a>
        </div>

        <div class="related-grid">
          <?php foreach ($experience['related'] as $relatedSlug): ?>
            <?php if (!isset($experiences[$relatedSlug]) || ($experiences[$relatedSlug]['status'] ?? 'live') !== 'live') { continue; } ?>
            <?php $related = $experiences[$relatedSlug]; ?>
            <article class="related-card">
              <a href="<?= htmlspecialchars($related['slug'], ENT_QUOTES, 'UTF-8') ?>.php">
                <span class="related-card-image">
                  <img src="<?= htmlspecialchars($related['hero_image'], ENT_QUOTES, 'UTF-8') ?>" <?= gj_image_dimension_attributes($related['hero_image'], '(max-width: 760px) 100vw, (max-width: 900px) 50vw, 33vw') ?> alt="<?= htmlspecialchars($related['hero_alt'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" decoding="async">
                </span>
                <span class="related-card-body">
                  <span class="related-card-kicker"><?= htmlspecialchars($related['eyebrow'], ENT_QUOTES, 'UTF-8') ?></span>
                  <strong><?= htmlspecialchars($related['h1'], ENT_QUOTES, 'UTF-8') ?></strong>
                  <span>View experience →</span>
                </span>
              </a>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="section experience-cta" data-story-reveal>
    <div class="site-shell experience-cta-inner">
      <p class="eyebrow">Plan your experience</p>
      <h2>Build the day around what you want to discover.</h2>
      <p>Share your dates, group size and interests for a tailored quote.</p>
      <div class="actions">
        <a class="button button-primary" href="<?= htmlspecialchars($experienceContactUrl, ENT_QUOTES, 'UTF-8') ?>" data-cta-id="enquiry-experience-bottom" data-cta-location="experience-detail-checkpoint" <?= $isWhatsAppCityTour ? 'target="_blank" rel="noopener"' : '' ?>><?= htmlspecialchars($experienceBottomContactLabel, ENT_QUOTES, 'UTF-8') ?></a>
        <a class="button button-secondary" href="room.php">View rooms</a>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/footer-v2.php'; ?>
<script src="<?= htmlspecialchars($versionedAssetUrl('js/garh-v2.js'), ENT_QUOTES, 'UTF-8') ?>"></script>
</body>
</html>
