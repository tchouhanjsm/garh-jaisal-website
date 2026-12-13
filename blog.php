<?php
$activePage = 'blog';
$siteConfig = require __DIR__ . '/include/site-config.php';
$siteUrl = rtrim($siteConfig['site_url'], '/');
require_once __DIR__ . '/include/journal-locales.php';
$journalLocales = gj_journal_locales();
$guideLanguage = 'en';
$localeCopy = $journalLocales[$guideLanguage];
$languagePaths = gj_journal_archive_paths();
$pageTitle = 'Jaisalmer Travel Guides | Garh Jaisal Haveli';
$pageDescription = 'Explore practical Jaisalmer travel guides for the Fort, desert safaris, 2- and 3-day itineraries, honeymoon planning and arrival at Garh Jaisal Haveli.';
$canonical = $siteUrl . '/blog.php';
$editorialGuides = require __DIR__ . '/include/editorial-guides-data.php';
$editorialTopicTaxonomy = require __DIR__ . '/include/editorial-topic-taxonomy.php';
$archiveGuides = array_filter($editorialGuides, static function ($guide) {
    return is_array($guide) && ($guide['status'] ?? 'live') === 'live'
        && (($guide['language'] ?? 'en') === 'en' || ($guide['slug'] ?? '') === 'how-to-reach-jaisalmer-ja');
});
// Keep the Fort guide first so the archive has a single featured entry.
$featuredGuide = $archiveGuides['jaisalmer-fort-guide'] ?? null;
if (is_array($featuredGuide)) {
    unset($archiveGuides['jaisalmer-fort-guide']);
    $archiveGuides = ['jaisalmer-fort-guide' => $featuredGuide] + $archiveGuides;
}
$journalTopicAnchors = [];
$featuredImage = $featuredGuide['archive_image'] ?? 'img/v2/rooftop-dusk.jpg';
$featuredImageAlt = $featuredGuide['archive_image_alt'] ?? 'Jaisalmer Fort and sandstone rooftops at dusk, seen from the haveli terrace';
$featuredImageSizes = '(max-width: 900px) 100vw, 60vw';
foreach ($archiveGuides as $archiveSlug => $archiveGuide) {
    if (!is_array($archiveGuide)) continue;
    $archiveTopic = (string) ($archiveGuide['topic'] ?? 'trip-planning');
    if (!isset($editorialTopicTaxonomy[$archiveTopic])) $archiveTopic = 'trip-planning';
    if (!isset($journalTopicAnchors[$archiveTopic])) {
        $journalTopicAnchors[$archiveTopic] = (string) ($archiveGuide['slug'] ?? $archiveSlug);
    }
}

?>
<!doctype html>
<html lang="en">
<?php
require_once __DIR__ . '/include/schema.php';
require_once __DIR__ . '/include/image-metadata.php';
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Blog'],
];
$breadcrumbSchema = gj_schema_breadcrumb_list($siteUrl, '/blog.php', $breadcrumbs);
$featuredPreload = $featuredGuide ? gj_image_responsive_preload_descriptor($featuredImage, $featuredImageSizes) : null;
$page = [
    'title' => $pageTitle,
    'description' => $pageDescription,
    'path' => '/blog.php',
    'language_alternates' => gj_journal_language_alternates($languagePaths, $siteUrl),
    'preload' => $featuredPreload ? [$featuredPreload] : [],
    'og_type' => 'website',
    'og_title' => $pageTitle,
    'og_description' => $pageDescription,
    'og_image' => '/' . ltrim($featuredImage, '/'),
    'og_image_alt' => $featuredImageAlt,
    'twitter_title' => $pageTitle,
    'twitter_description' => $pageDescription,
    'twitter_image' => '/' . ltrim($featuredImage, '/'),
    'css' => ['css/article.css', 'css/thar-sunset-story.css'],
    'schema' => [
        [
            '@type' => 'WebPage',
            '@id' => $canonical . '#webpage',
            'url' => $canonical,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'isPartOf' => ['@id' => $siteUrl . '/#website'],
            'about' => ['@id' => $siteUrl . '/#hotel'],
            'breadcrumb' => ['@id' => $canonical . '#breadcrumb'],
        ],
        $breadcrumbSchema,
    ],
];
require __DIR__ . '/include/page-head.php';
?>
<body>
<?php include __DIR__ . '/include/header-v2.php'; ?>
<main class="article-page thar-sunset-story thar-sunset-story--journal journal-archive" id="main-content" tabindex="-1">
  <section class="article-hero">
    <div class="site-shell article-hero-inner">
      <?php require __DIR__ . '/include/ui/breadcrumb.php'; ?>
      <p class="eyebrow">The Garh Jaisal Journal</p>
      <h1>Plan your time in Jaisalmer.</h1>
      <p class="lede">Start with arrival, explore the living Fort or choose a night in the desert.</p>
      <?php require __DIR__ . '/include/ui/journal-language-links.php'; ?>
    </div>
  </section>
  <section class="section journal-browse" aria-labelledby="journal-browse-title">
    <div class="site-shell">
      <h2 id="journal-browse-title" class="sr-only">Browse travel guides</h2>
      <nav class="journal-topic-index" aria-label="Browse guide topics">
        <?php foreach ($editorialTopicTaxonomy as $topicSlug => $topicLabel): ?>
          <?php if (isset($journalTopicAnchors[$topicSlug])): ?>
            <a href="#<?= htmlspecialchars($topicSlug, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($topicLabel, ENT_QUOTES, 'UTF-8') ?></a>
          <?php endif; ?>
        <?php endforeach; ?>
        <a href="#beyond-jaisalmer">Plan beyond Jaisalmer</a>
      </nav>
      <form class="journal-search" role="search" aria-label="Search Jaisalmer travel guides" data-journal-search-form hidden>
        <div class="journal-search-fields">
          <div class="journal-search-field">
            <label for="journal-guide-query">Search guides</label>
            <input id="journal-guide-query" name="q" type="search" data-journal-search-input autocomplete="off" spellcheck="false" placeholder="Try “honeymoon”, “havelis” or “desert”">
          </div>
          <div class="journal-search-field">
            <label for="journal-topic-filter">Filter by topic</label>
            <select id="journal-topic-filter" name="topic" data-journal-topic-filter>
              <option value="all">All topics</option>
              <?php foreach ($editorialTopicTaxonomy as $topicSlug => $topicLabel): ?>
                <?php if (isset($journalTopicAnchors[$topicSlug])): ?>
                  <option value="<?= htmlspecialchars($topicSlug, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($topicLabel, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endif; ?>
              <?php endforeach; ?>
            </select>
          </div>
          <button class="journal-search-clear" type="button" data-journal-clear hidden>Clear filters</button>
        </div>
        <p class="journal-search-results" data-journal-results role="status" aria-live="polite" aria-atomic="true" hidden></p>
      </form>
      <div class="journal-search-empty" data-journal-empty hidden>
        <h3>No guides match those filters.</h3>
        <p>Try a broader search or choose a different topic.</p>
      </div>
      <div class="blog-grid" aria-label="Jaisalmer travel guides" data-journal-grid>
        <?php
        $defaultArchiveTitles = [
            'jaisalmer-fort-guide' => 'Jaisalmer Fort Guide',
            'desert-safari-guide' => 'How to Choose a Jaisalmer Desert Safari',
            'jaisalmer-2-day-itinerary' => 'Jaisalmer 2-Day Itinerary',
            'jaisalmer-3-day-itinerary' => 'Jaisalmer in 3 Days: Fort, Heritage & Desert',
            'jaisalmer-honeymoon-guide' => 'Jaisalmer Honeymoon Guide',
            'best-time-to-visit-jaisalmer' => 'Best Time to Visit Jaisalmer',
            'how-to-reach-jaisalmer' => 'How to Reach Jaisalmer',
            'jaisalmer-desert-safari-packing-list' => 'Jaisalmer Desert Safari Packing List',
            'jaisalmer-havelis-guide' => 'Jaisalmer Havelis: Sandstone Architecture',
            'jaisalmer-food-guide' => 'A Food Lover’s Guide to Jaisalmer',
            'jaisalmer-beyond-the-fort-guide' => 'Beyond Jaisalmer Fort',
            'jaisalmer-markets-and-crafts-guide' => 'Jaisalmer Markets and Crafts',
        ];
        $defaultArchiveImages = [
            'jaisalmer-fort-guide' => $featuredImage,
            'desert-safari-guide' => 'img/desert3.jpg',
            'jaisalmer-2-day-itinerary' => 'img/1.webp',
            'jaisalmer-3-day-itinerary' => 'img/s4.jpg',
            'jaisalmer-honeymoon-guide' => 'img/big6.jpg',
            'best-time-to-visit-jaisalmer' => 'img/6.webp',
            'how-to-reach-jaisalmer' => 'img/jcity.jpg',
            'jaisalmer-desert-safari-packing-list' => 'img/desert10.jpg',
            'jaisalmer-havelis-guide' => 'img/j5.jpg',
            'jaisalmer-food-guide' => 'img/Desert_Camp/camp_dinner.jpeg',
            'jaisalmer-beyond-the-fort-guide' => 'img/j8.jpg',
            'jaisalmer-markets-and-crafts-guide' => 'img/j9.jpg',
        ];
        $defaultArchiveImageAlts = [
            'jaisalmer-fort-guide' => $featuredImageAlt,
            'desert-safari-guide' => 'Camel riders travelling over dunes near Jaisalmer',
            'jaisalmer-2-day-itinerary' => 'Panoramic view across Jaisalmer’s sandstone city',
            'jaisalmer-3-day-itinerary' => 'Jaisalmer’s old city illuminated after dark',
            'jaisalmer-honeymoon-guide' => 'Rooftop dining terrace at a sandstone heritage hotel',
            'best-time-to-visit-jaisalmer' => 'Rooftop seating with views over Jaisalmer',
            'how-to-reach-jaisalmer' => 'View over Jaisalmer’s historic city from the fort edge',
            'jaisalmer-desert-safari-packing-list' => 'Jeep crossing open sand on a desert route',
            'jaisalmer-havelis-guide' => 'Intricate sandstone balconies on a Jaisalmer haveli',
            'jaisalmer-food-guide' => 'A meal spread served at a desert camp near Jaisalmer',
            'jaisalmer-beyond-the-fort-guide' => 'Heritage buildings beside the water near Jaisalmer',
            'jaisalmer-markets-and-crafts-guide' => 'Colourful traditional puppets at a Jaisalmer market',
        ];
        foreach ($archiveGuides as $guide):
            $slug = (string) ($guide['slug'] ?? '');
            $isFeatured = $slug === 'jaisalmer-fort-guide';
            $cardTitle = (string) ($guide['archive_title'] ?? $defaultArchiveTitles[$slug] ?? $guide['h1'] ?? $guide['title'] ?? 'Jaisalmer travel guide');
            $cardDescription = (string) ($guide['archive_description'] ?? $guide['description'] ?? '');
            $cardCategory = (string) ($guide['archive_category'] ?? $guide['eyebrow'] ?? 'Travel guide');
            $cardImage = (string) ($guide['archive_image'] ?? $defaultArchiveImages[$slug] ?? $guide['hero_image'] ?? '');
            $cardImageAlt = (string) ($guide['archive_image_alt'] ?? $defaultArchiveImageAlts[$slug] ?? $guide['hero_alt'] ?? '');
            if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug)) continue;
        ?>
          <?php
          $cardIsJapanese = ($guide['language'] ?? '') === 'ja';
          $cardTopic = (string) ($guide['topic'] ?? 'trip-planning');
          if (!isset($editorialTopicTaxonomy[$cardTopic])) $cardTopic = 'trip-planning';
          $topicAnchor = (($journalTopicAnchors[$cardTopic] ?? '') === $slug) ? $cardTopic : '';
          ?>
          <article class="blog-card<?= $isFeatured ? ' blog-card--featured' : '' ?>"<?= $topicAnchor !== '' ? ' id="' . htmlspecialchars($topicAnchor, ENT_QUOTES, 'UTF-8') . '"' : '' ?><?= $cardIsJapanese ? ' lang="ja"' : '' ?> data-journal-card data-journal-topic="<?= htmlspecialchars($cardTopic, ENT_QUOTES, 'UTF-8') ?>">
            <a href="<?= htmlspecialchars($slug . '.php', ENT_QUOTES, 'UTF-8') ?>">
              <?php if ($cardImage !== ''): ?>
                <?php $cardImageSizes = $isFeatured ? $featuredImageSizes : '(max-width: 760px) 100vw, (max-width: 900px) 50vw, 33vw'; ?>
                <div class="blog-card-image"><img src="<?= htmlspecialchars($cardImage, ENT_QUOTES, 'UTF-8') ?>" <?= gj_image_dimension_attributes($cardImage, $cardImageSizes) ?> alt="<?= htmlspecialchars($cardImageAlt, ENT_QUOTES, 'UTF-8') ?>" <?= $isFeatured ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"' ?> decoding="async"></div>
              <?php endif; ?>
              <div class="blog-card-body">
                <p class="blog-card-meta"><?= htmlspecialchars($cardCategory, ENT_QUOTES, 'UTF-8') ?></p>
                <h2><?= htmlspecialchars($cardTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                <p><?= htmlspecialchars($cardDescription, ENT_QUOTES, 'UTF-8') ?></p>
                <span class="text-link"><?= $cardIsJapanese ? '日本語で読む →' : 'Read the guide →' ?></span>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
        <article class="blog-card" data-journal-card data-journal-topic="fort-and-heritage"><a href="book-rooms-in-jaisalmer.php">
          <div class="blog-card-body"><p class="blog-card-meta">Staying inside the Fort</p><h2>Staying inside Jaisalmer Fort</h2><p>The last part of the journey is on foot, and a room, a rooftop meal and a desert night can fit together into one stay.</p><span class="text-link">Read the stay guide →</span></div>
        </a></article>
      </div>
    </div>
  </section>
  <section class="section" id="beyond-jaisalmer" aria-labelledby="beyond-jaisalmer-title">
    <div class="site-shell">
      <div class="section-head"><div><h2 id="beyond-jaisalmer-title">Plan beyond Jaisalmer</h2></div></div>
      <div class="article-next-grid">
        <article class="article-next-card">
          <h3>Arriving in India</h3>
          <p>Check visa and arrival instructions on the Government of India portals before travel. The e-Arrival Card records arrival information. Visa authorization is a separate process.</p>
          <p><a href="first-trip-to-india-guide.php">Read the first-trip India guide</a></p>
          <p><a href="https://indianvisaonline.gov.in/">India Visa Online</a> · <a href="https://indianvisaonline.gov.in/earrival/">Official e-Arrival Card</a></p>
        </article>
        <article class="article-next-card">
          <h3>Staying connected</h3>
          <p>Compare roaming, a physical SIM and eSIM for your trip. Check your exact device and ask the carrier about unlocking, activation, documents and coverage before buying.</p>
          <p><a href="india-esim-guide.php">Read the India eSIM guide →</a></p>
        </article>
        <article class="article-next-card">
          <h3>Rajasthan and the Golden Triangle</h3>
          <p>Compare Delhi, Agra and Jaipur with a longer Rajasthan trip. Plan time for each city and verify current opening days and travel connections.</p>
          <p><a href="rajasthan-travel-guide.php">Where to go in Rajasthan</a> · <a href="golden-triangle-jaisalmer-guide.php">Golden Triangle itinerary</a></p>
          <p><a href="rajasthan-tours.php">Plan a Rajasthan journey</a> · <a href="car-rental.php#car-travel-quote">Request a transfer quote</a></p>
        </article>
      </div>
    </div>
  </section>
  <?php
$ctaBand = [
    'section_class' => 'section article-footer-cta',
    'inner_class' => 'site-shell article-cta-inner',
    'eyebrow' => 'Plan from the Fort',
    'title' => 'Stay inside Jaisalmer Fort.',
    'text' => 'Explore rooms, arrival information and desert experiences before you book.',
    'actions_class' => 'actions',
    'primary' => [
        'label' => 'View rooms',
        'href' => 'room.php',
        'class' => 'button button-primary',
    ],
    'secondary' => [
        'label' => 'Explore experiences',
        'href' => 'pack.php',
        'class' => 'button button-secondary',
    ],
];
require __DIR__ . '/include/ui/cta-band.php';
?>
</main>
<?php include __DIR__ . '/include/footer-v2.php'; ?>
<script src="<?= $htmlEscape($versionedAssetUrl('js/garh-v2.js')) ?>"></script>
</body>
</html>
