<?php
$siteConfig = require __DIR__ . '/include/site-config.php';
$experiences = require __DIR__ . '/include/experience-data.php';
$activePage = 'packages';
$siteUrl = rtrim($siteConfig['site_url'], '/');
$analyticsIds = array_values(array_filter((array) ($siteConfig['analytics_ids'] ?? []), 'is_string'));
$canonical = $siteUrl . '/desert-safari.php';
$items = array_keys(array_filter($experiences, static function ($item) {
    return ($item['status'] ?? 'live') === 'live' && ($item['category'] ?? '') === 'desert' && ($item['duration_type'] ?? '') !== 'hub';
}));
usort($items, static function ($a, $b) use ($experiences) {
    return ($experiences[$a]['order'] ?? 999) <=> ($experiences[$b]['order'] ?? 999);
});
?>
<!doctype html>
<html lang="en">
<?php
require_once __DIR__ . '/include/schema.php';
$desertSafariHero = $experiences['desert-safari'] ?? null;
if (!is_array($desertSafariHero)) {
    throw new RuntimeException('The Desert Safari hub requires a reviewed experience registry entry.');
}
$desertSafariHeroImage = trim((string) ($desertSafariHero['hero_image'] ?? ''));
$desertSafariHeroAlt = trim((string) ($desertSafariHero['hero_alt'] ?? ''));
$desertSafariHeroCaption = trim((string) ($desertSafariHero['hero_caption'] ?? ''));
$desertSafariHeroImageObject = gj_schema_image_object(
    $siteUrl,
    $desertSafariHeroImage,
    $desertSafariHeroCaption,
    $desertSafariHeroAlt
);
$experienceHubMedia = [
    'source' => $desertSafariHeroImage,
    'alt' => $desertSafariHeroAlt,
    'caption' => $desertSafariHeroCaption,
];
$desertDeparture = (require __DIR__ . '/include/guest-booking-facts.php')['desert_departures'];
$desertEnquiryIdeas = require __DIR__ . '/include/tour-enquiry-ideas.php';
$faqItems = [
    ['question' => "Which desert options are listed here?", 'answer' => "Compare the sunset camel safari, cultural evening, Sleep Under the Stars and Swiss Tent Safari. For a different pace or a camel-free outing, ask about a custom desert day."],
    ['question' => "What time do desert safaris depart?", 'answer' => "Scheduled safaris depart at {$desertDeparture}. Confirm your pickup point and timing for your travel date."],
    ['question' => "How do I choose between a same-evening trip and an overnight stay?", 'answer' => "Choose based on whether you want to return to Jaisalmer the same evening or sleep in the desert, then compare the overnight setup and confirmed inclusions."],
    ['question' => "How do I confirm the route and inclusions?", 'answer' => "Ask the hotel to confirm the current price, departure details, route, pickup arrangement, availability and exact inclusions for your date."],
];
$page = [
    'title' => 'Jaisalmer Desert Safari | Camel Safaris & Overnight Stays',
    'description' => 'Compare sunset camel safaris, cultural evenings and overnight stays from Jaisalmer Fort. Confirm timing, inclusions, price and availability.',
    'path' => '/desert-safari.php',
    'og_title' => 'Jaisalmer Desert Safari | Camel Safaris & Overnight Stays',
    'og_description' => 'Compare sunset camel safaris, cultural evenings and overnight stays from Jaisalmer Fort. Confirm timing, inclusions, price and availability.',
    'og_image' => '/' . ltrim($desertSafariHeroImage, '/'),
    'og_image_alt' => $desertSafariHeroAlt,
    'twitter_title' => 'Jaisalmer Desert Safari | Camel Safaris & Overnight Stays',
    'twitter_description' => 'Compare sunset camel safaris, cultural evenings and overnight stays from Jaisalmer Fort. Confirm timing, inclusions, price and availability.',
    'twitter_image' => '/' . ltrim($desertSafariHeroImage, '/'),
    'css' => ['css/experiences.css'],
    'schema' => [
        [
            '@type' => 'WebPage',
            '@id' => $canonical . '#webpage',
            'url' => $canonical,
            'name' => 'Desert Safari in Jaisalmer | Camel Safari & Overnight Experiences',
            'description' => 'Compare sunset camel safaris, cultural evenings and overnight desert stays planned from Garh Jaisal Haveli inside Jaisalmer Fort. Confirm availability, timing, inclusions and price for your dates.',
            'primaryImageOfPage' => $desertSafariHeroImageObject,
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
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Desert Safari', 'item' => $canonical],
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
  <section class="experience-hero desert-safari-hero">
    <?php require __DIR__ . '/include/ui/experience-hub-media.php'; ?>
    <div class="site-shell experience-hero-content">
      <nav class="experience-breadcrumbs" aria-label="Breadcrumb">
        <a href="/">Home</a><span aria-hidden="true">/</span><a href="pack.php">Experiences</a><span aria-hidden="true">/</span><span aria-current="page">Desert Safari</span>
      </nav>
      <p class="eyebrow">Jaisalmer desert safaris</p>
      <h1>Sunset on the dunes. A night in the Thar.</h1>
      <p>Ride out for sunset and dinner, or wake up in the desert beneath the open sky or in a Swiss tent.</p>
      <div class="actions experience-hero-actions">
        <a class="button button-primary" href="#desert-options">Compare safari options</a>
        <a class="button button-light" href="contact.php?topic=desert-safari">Request a safari quote</a>
      </div>
    </div>
  </section>

  <section class="section tour-comparison" id="desert-options" aria-labelledby="desert-options-title">
    <div class="site-shell">
      <div class="section-head">
        <div>
          <h2 id="desert-options-title">An evening out or a night away?</h2>
          <p>Scheduled departures at <?= htmlspecialchars($desertDeparture, ENT_QUOTES, 'UTF-8') ?>.</p>
        </div>
      </div>
      <div class="experience-card-grid">
        <?php
        $desertCardTitles = [
            'sunset-camel-safari' => 'Camel Ride, Sunset & Dinner',
            'cultural-safari' => 'Folk Music & Dinner at Camp',
            'sleep-under-the-stars' => 'Sleep Under the Stars',
            'swiss-tent-safari' => 'A Night in a Swiss Tent',
            'explore-the-desert' => 'A Desert Day Your Way',
        ];
        $tourCardDetailLabel = 'View itinerary →';
        foreach ($items as $tourCardSlug):
            $tourCard = $experiences[$tourCardSlug];
            $tourCard['menu_label'] = $desertCardTitles[$tourCardSlug] ?? $tourCard['menu_label'];
            if (isset($tourCard['comparison_image'], $tourCard['comparison_image_alt'])) {
                $tourCard['hero_image'] = $tourCard['comparison_image'];
                $tourCard['hero_alt'] = $tourCard['comparison_image_alt'];
            }
            require __DIR__ . '/include/ui/tour-comparison-card.php';
        endforeach; ?>
      </div>
      <details id="custom-desert-ideas" class="tour-confirmation tour-enquiry-options" open>
        <summary><strong>Private, camel-free and longer desert trips</strong></summary>
        <p>Choose a starting point for your enquiry. We’ll confirm the route, pickup, timing, inclusions and quote for your dates.</p>
        <ul>
          <?php foreach ($desertEnquiryIdeas as $slug => $idea): ?>
            <li><a href="custom-itinerary.php?idea=<?= rawurlencode($slug) ?>"><?= htmlspecialchars($idea['title'], ENT_QUOTES, 'UTF-8') ?></a></li>
          <?php endforeach; ?>
        </ul>
        <p>Ask before photographing people or entering private spaces. If you prefer a camel-free route, include that in your enquiry.</p>
      </details>
      <aside class="tour-confirmation conversion-checklist" aria-labelledby="desert-checklist-title">
        <h3 id="desert-checklist-title">Before you book</h3>
        <p>Share your date, group size and preferred safari. We’ll confirm pickup, timing, inclusions and whether the quote is per person or for the group.</p>
        <a class="text-link" href="contact.php?topic=desert-safari">Confirm my safari details →</a>
      </aside>
    </div>
  </section>

  <?php
  $experiencePhotoCollections = require __DIR__ . '/include/experience-photo-collections.php';
  $desertPhotoCollection = $experiencePhotoCollections['desert-safari'] ?? [];
  ?>
  <?php if (count($desertPhotoCollection['slides'] ?? []) > 1): ?>
    <section class="section experience-photo-gallery" data-story-reveal aria-labelledby="desert-photo-gallery-title">
      <div class="site-shell">
        <div class="section-head">
          <div><p class="eyebrow">Desert photo gallery</p><h2 id="desert-photo-gallery-title"><?= htmlspecialchars((string) ($desertPhotoCollection['title'] ?? 'Desert experiences in pictures'), ENT_QUOTES, 'UTF-8') ?></h2></div>
          <p><?= htmlspecialchars((string) ($desertPhotoCollection['intro'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <?php
        $photoCarousel = [
            'label' => (string) ($desertPhotoCollection['title'] ?? 'Desert photo gallery'),
            'variant' => 'experience',
            'slides' => $desertPhotoCollection['slides'],
        ];
        require __DIR__ . '/include/ui/photo-carousel.php';
        unset($photoCarousel);
        ?>
      </div>
    </section>
  <?php endif; ?>

<?php require __DIR__ . '/include/ui/stay-booking-note.php'; ?>

  <section class="section site-faq desert-faq" aria-labelledby="desert-faq-title">
    <div class="site-shell">
      <div class="section-head">
        <div><p class="eyebrow">Common questions</p><h2 id="desert-faq-title">Questions about choosing a desert safari.</h2></div>
        <p>Seasonal timing and package details should be confirmed for your date.</p>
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
<section class="section experience-cta">
    <div class="site-shell experience-cta-inner">
      <p class="eyebrow">Plan from the Fort</p>
      <h2>Make the Fort your base, then head for the dunes.</h2>
      <div class="actions"><a class="button button-primary" href="contact.php">Contact us</a><a class="button button-secondary" href="guided-jaisalmer-tour.php">Explore guided city tours</a></div>
    </div>
  </section>

<?php
$planningPath = [
    'title' => 'Combine desert time with a Fort stay',
    'intro' => 'Compare the desert experience with room options and a guided visit, then confirm timing and inclusions for your date.',
    'links' => [
        ['label' => 'Overnight desert stays', 'href' => 'camping.php', 'description' => 'Review the tent-stay option and ask about availability.'],
        ['label' => 'Stay inside Jaisalmer Fort', 'href' => 'room.php', 'description' => 'Compare heritage rooms for the nights around your trip.'],
        ['label' => 'Guided city tours', 'href' => 'guided-jaisalmer-tour.php', 'description' => 'Plan a Fort and city visit around the desert outing.'],
    ],
];
require __DIR__ . '/include/ui/planning-path.php';
?>
</main>
<?php include __DIR__ . '/include/footer-v2.php'; ?>
<script src="<?= $htmlEscape($versionedAssetUrl('js/garh-v2.js')) ?>"></script>
</body>
</html>
