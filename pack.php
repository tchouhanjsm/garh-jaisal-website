<?php
$siteConfig = require __DIR__ . '/include/site-config.php';
$experiences = require __DIR__ . '/include/experience-data.php';
$activePage = 'packages';
$siteUrl = rtrim($siteConfig['site_url'], '/');
$analyticsIds = array_values(array_filter((array) ($siteConfig['analytics_ids'] ?? []), 'is_string'));
$canonical = $siteUrl . '/pack.php';
$tanotWhatsAppUrl = rtrim((string) $siteConfig['whatsapp_url'], '/') . '?text=' . rawurlencode(
    'Hello, I would like to ask about a trip from Jaisalmer to Tanot Mata Temple. '
    . 'Travel date: [date]. Travellers: [number]. Pickup: [location]. '
    . 'Please confirm availability, visitor access, pickup and whether the quote is per person or for the group.'
);
$visibleExperiences = array_filter($experiences, static function ($item) {
    return ($item['status'] ?? 'live') === 'live' && (($item['duration_type'] ?? '') !== 'hub' || ($item['slug'] ?? '') === 'guided-jaisalmer-tour');
});
$desertItems = array_keys(array_filter($visibleExperiences, static function ($item) {
    return ($item['category'] ?? '') === 'desert';
}));
$guideItems = array_keys(array_filter($visibleExperiences, static function ($item) {
    return ($item['category'] ?? '') === 'city';
}));
$sortExperienceSlugs = static function (&$slugs) use ($visibleExperiences) {
    usort($slugs, static function ($a, $b) use ($visibleExperiences) {
        return ($visibleExperiences[$a]['order'] ?? 999) <=> ($visibleExperiences[$b]['order'] ?? 999);
    });
};
$sortExperienceSlugs($desertItems);
$sortExperienceSlugs($guideItems);

?>
<!doctype html>
<html lang="en">
<?php
require_once __DIR__ . '/include/schema.php';
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Experiences'],
];
$breadcrumbSchema = gj_schema_breadcrumb_list($siteUrl, '/pack.php', $breadcrumbs);
$faqItems = [
    ['question' => "How should I choose an experience?", 'answer' => "Start with how much time you have and whether you want to return to Jaisalmer the same evening or stay overnight."],
    ['question' => "How do I confirm current prices and availability?", 'answer' => "Contact the hotel for the current price, availability, route, pickup arrangement, guide availability and exact inclusions for your travel date."],
    ['question' => "Can I combine a city tour with a desert safari?", 'answer' => "Yes, you can request a tailor-made quote combining a Fort stay, guided sightseeing and a desert safari. The hotel must confirm dates, timing, availability and inclusions before booking."],
    ['question' => "Can I request a private car for a Rajasthan holiday?", 'answer' => "Yes. Ask about car-only travel or a car with hotel stays arranged. Share your route, pickup, drop-off, dates and group size for a tailored quote."],
];
$pageTitle = 'Jaisalmer Tours & Desert Safaris | Garh Jaisal Haveli';
$pageDescription = 'Compare Jaisalmer guided tours, desert safaris and tailor-made Fort stays. Enquire about holiday combinations, private cars or Tanot Mata Temple trips.';
$socialDescription = 'Compare guided tours, desert safaris and tailor-made Jaisalmer holidays; ask about private cars and Tanot Mata Temple trips.';
$page = [
    'title' => $pageTitle,
    'description' => $pageDescription,
    'path' => '/pack.php',
    'og_title' => $pageTitle,
    'og_description' => $socialDescription,
    'og_image' => '/img/desert11.jpg',
    'og_image_alt' => 'A camel rider travelling across sand dunes in the Thar Desert',
    'twitter_title' => $pageTitle,
    'twitter_description' => $socialDescription,
    'twitter_image' => '/img/desert11.jpg',
    'css' => ['css/packages.css', 'css/experiences.css', 'css/thar-sunset-story.css'],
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
$page['schema'][] = gj_schema_faq($faqItems, $canonical);
require __DIR__ . '/include/page-head.php';
?>

<body>
<?php include __DIR__ . '/include/header-v2.php'; ?>

<main id="main-content" class="thar-sunset-story thar-sunset-story--experiences" tabindex="-1">
  <section class="package-hero">
    <div class="package-hero-media">
      <img
        src="img/desert11.jpg"
        alt="A camel rider travelling across sand dunes in the Thar Desert"
        <?= gj_image_dimension_attributes('img/desert11.jpg', '100vw') ?>
        fetchpriority="high"
       decoding="async">
      <div class="package-hero-overlay"></div>
    </div>

    <div class="site-shell package-hero-content">
      <?php require __DIR__ . '/include/ui/breadcrumb.php'; ?>
      <h1>Jaisalmer tours and desert safaris.</h1>
      <p>
        Choose a desert safari, guided city tour or private Rajasthan journey.
      </p>
      <div class="actions">
        <a class="button button-primary" href="#experience-categories">Compare tours</a>
        <a class="button button-light" href="#tanot-trip">Tanot Temple trip</a>
      </div>
    </div>
  </section>

  <section class="section experience-map-section tour-comparison" id="experience-categories" aria-labelledby="experience-categories-title">
    <div class="site-shell">
      <h2 id="experience-categories-title">Compare popular tours</h2>
      <p><a class="text-link" href="#stay-safari-packages">See Fort stay and safari packages →</a></p>
      <nav class="package-category-grid" aria-label="Tour categories">
        <a class="package-category-link" href="#desert-options">Desert safaris</a>
        <a class="package-category-link" href="#city-options">City and day tours</a>
        <a class="package-category-link" href="rajasthan-tours.php">Rajasthan journeys</a>
        <a class="package-category-link" href="car-rental.php">Private transfers</a>
        <a class="package-category-link" href="blog.php">Travel journal</a>
      </nav>

      <section class="tour-comparison-group" id="desert-options" aria-labelledby="desert-options-title">
        <div class="section-head">
          <h2 id="desert-options-title">Desert safaris</h2>
          <div class="tour-comparison-links">
            <a class="text-link" href="desert-safari.php">Desert timings and pickup details →</a>
            <a class="text-link" href="desert-safari.php#custom-desert-ideas">Private and longer safaris →</a>
          </div>
        </div>
        <div class="experience-card-grid">
          <?php foreach ($desertItems as $tourCardSlug):
              $tourCard = $visibleExperiences[$tourCardSlug];
              require __DIR__ . '/include/ui/tour-comparison-card.php';
          endforeach; ?>
        </div>
      </section>

      <section class="tour-comparison-group" id="city-options" aria-labelledby="city-options-title">
        <div class="section-head">
          <h2 id="city-options-title">City and regional tours</h2>
          <div class="actions">
            <a class="text-link" href="heritage-rickshaw-tours.php">Heritage rickshaw tours →</a>
            <a class="text-link" href="car-tours.php">More Car &amp; City Tours →</a>
          </div>
        </div>
        <div class="experience-card-grid">
          <?php foreach ($guideItems as $tourCardSlug):
              $tourCard = $visibleExperiences[$tourCardSlug];
              require __DIR__ . '/include/ui/tour-comparison-card.php';
          endforeach; ?>
        </div>
      </section>
    </div>
  </section>

  <section class="section packages-planning" id="stay-safari-packages" aria-labelledby="stay-safari-title">
    <div class="site-shell">
      <div class="section-head">
        <div><h2 id="stay-safari-title">Stay in the Fort and explore the desert</h2><p>Choose how to split your nights. We confirm availability, transport, meals and the total package price for your dates.</p></div>
      </div>
      <div class="stay-safari-grid">
        <?php foreach (require __DIR__ . '/include/stay-safari-packages.php' as $slug => $package): ?>
          <article class="package-note">
            <p class="eyebrow"><?= $htmlEscape($package['duration']) ?></p>
            <h3><?= $htmlEscape($package['title']) ?></h3>
            <p><?= $htmlEscape($package['nights']) ?></p>
            <details><summary>Trip outline</summary><p><?= $htmlEscape($package['plan']) ?></p></details>
            <a class="text-link" href="custom-itinerary.php?idea=<?= rawurlencode($slug) ?>" data-cta-id="stay-safari-<?= $htmlEscape($slug) ?>" data-cta-location="stay-safari-packages">Request a package quote <span class="sr-only">for <?= $htmlEscape($package['title']) ?></span></a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section tours-day-trip" id="tanot-trip" aria-labelledby="tanot-trip-title">
    <div class="site-shell">
      <div class="tours-day-trip-inner">
        <div>
          <p class="eyebrow">From Jaisalmer</p>
          <h2 id="tanot-trip-title">A trip to Tanot Mata Temple</h2>
          <p>Ask about a private car to the temple and back. Share your date, pickup location and group size so we can confirm the route, current visitor access and a quote.</p>
        </div>
        <div class="actions">
          <a class="button button-primary" href="<?= htmlspecialchars($tanotWhatsAppUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Enquire about Tanot on WhatsApp</a>
          <a class="text-link" href="car-rental.php">Compare car services</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section packages-planning" id="plan-by-time" data-story-reveal>
    <div class="site-shell">
      <section class="package-note holiday-ideas" id="holiday-ideas" aria-labelledby="holiday-ideas-title">
        <h2 id="holiday-ideas-title">Tailor-made holiday ideas</h2>
        <p>Choose a starting point for your personalised quote. These are enquiry ideas, not fixed packages or guaranteed inclusions.</p>
        <ul class="holiday-ideas-grid">
          <li><a data-cta-id="holiday-golden-city" data-cta-location="packages-holiday-ideas" href="custom-itinerary.php?idea=golden-city"><strong>Golden City Escape</strong><span>Heritage stay, guided city tour and sunset safari.</span></a></li>
          <li><a data-cta-id="holiday-fort-desert" data-cta-location="packages-holiday-ideas" href="custom-itinerary.php?idea=fort-desert"><strong>Fort to Desert</strong><span>Fort stay and an overnight desert experience.</span></a></li>
          <li><a data-cta-id="holiday-romantic" data-cta-location="packages-holiday-ideas" href="custom-itinerary.php?idea=romantic"><strong>Romantic Jaisalmer</strong><span>Ask about private experiences and rooftop dining.</span></a></li>
          <li><a data-cta-id="holiday-family" data-cta-location="packages-holiday-ideas" href="custom-itinerary.php?idea=family"><strong>Family Desert Holiday</strong><span>A flexible pace and suitable desert activities.</span></a></li>
          <li><a data-cta-id="holiday-festive" data-cta-location="packages-holiday-ideas" href="custom-itinerary.php?idea=festive"><strong>Festive Jaisalmer</strong><span>Ask about Diwali, Christmas or New Year arrangements.</span></a></li>
          <li><a data-cta-id="holiday-rajasthan" data-cta-location="packages-holiday-ideas" href="custom-itinerary.php?mode=rajasthan&amp;idea=western-rajasthan"><strong>Rajasthan Heritage Journey</strong><span>Custom multi-city car and hotel enquiry.</span></a></li>
        </ul>
        <p><a href="custom-itinerary.php">Prefer something different? Build your own itinerary.</a></p>
      </section>
    </div>
  </section>



  <section class="section package-guide-section" id="planning-guides" data-story-reveal aria-labelledby="planning-guides-title">
    <div class="site-shell">
      <div class="section-head">
        <div>
          <p class="eyebrow">Plan before you enquire</p>
          <h2 id="planning-guides-title">Use a guide to shape your Jaisalmer visit.</h2>
        </div>
        <p>Explore the Fort, desert and short-stay itineraries.</p>
      </div>

      <div class="experience-card-grid package-guide-grid">
        <article class="experience-card">
          <a href="jaisalmer-fort-guide.php">
            <img src="img/j7.jpg" <?= gj_image_dimension_attributes('img/j7.jpg', '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw') ?> alt="Jaisalmer Fort rising above a public courtyard" loading="lazy" decoding="async">
            <div>
              <p class="experience-card-kicker">Fort &amp; arrival</p>
              <h3>Explore Jaisalmer Fort</h3>
              <p>Understand the living Fort, the final walk from Fort Parking, and ways to combine heritage sightseeing with your stay.</p>
              <span>Read the Fort guide →</span>
            </div>
          </a>
        </article>
        <article class="experience-card">
          <a href="desert-safari-guide.php">
            <img src="img/desert3.jpg" <?= gj_image_dimension_attributes('img/desert3.jpg', '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw') ?> alt="Camel riders travelling over the dunes near Jaisalmer" loading="lazy" decoding="async">
            <div>
              <p class="experience-card-kicker">Desert choices</p>
              <h3>Compare desert experiences</h3>
              <p>Compare same-evening and overnight options, then confirm the route and package inclusions for your travel date.</p>
              <span>Compare desert options →</span>
            </div>
          </a>
        </article>
        <article class="experience-card">
          <a href="jaisalmer-2-day-itinerary.php">
            <img src="img/1.webp" <?= gj_image_dimension_attributes('img/1.webp', '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw') ?> alt="Panoramic view across Jaisalmer&#x27;s sandstone city" loading="lazy" decoding="async">
            <div>
              <p class="experience-card-kicker">Short-stay planning</p>
              <h3>Plan two days in Jaisalmer</h3>
              <p>Use a flexible outline for Fort time, guided sightseeing, rooftop dining and a desert experience.</p>
              <span>Read the 2-day itinerary →</span>
            </div>
          </a>
        </article>
      </div>

      <aside class="package-guide-service" aria-labelledby="package-guide-service-title">
        <div class="package-guide-service-copy">
          <p class="eyebrow">Need a vehicle?</p>
          <h3 id="package-guide-service-title">Plan a Rajasthan route from Delhi Airport.</h3>
          <p>Choose a private car or a car with hotel stays arranged along the way.</p>
        </div>
        <div class="actions">
          <a class="button button-primary" href="car-rental.php">Explore car arrangements</a>
        </div>
      </aside>
    </div>
  </section>

  <section class="section site-faq packages-faq" data-story-reveal aria-labelledby="packages-faq-title">
    <div class="site-shell">
      <div class="section-head">
        <div><p class="eyebrow">Common questions</p><h2 id="packages-faq-title">Questions about Jaisalmer experiences.</h2></div>
        <p>Use these answers as a starting point; confirm the arrangements for your own travel dates.</p>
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
<section class="section packages-cta planning-path" data-story-reveal>
    <div class="site-shell">
      <div class="packages-cta-inner">
        <p class="eyebrow">Need help choosing?</p>
        <h2>Tell us how much time you have in Jaisalmer.</h2>
        <p>Tell us your dates, group size and preferred tour. We’ll confirm what is available and whether the quote is per person or for the group.</p>
        <nav class="actions" aria-label="Related planning pages">
          <a class="button button-primary" href="contact.php?topic=visit-planning">Request a tour quote</a>
          <a class="button button-secondary" href="custom-itinerary.php?mode=rajasthan">Request a Rajasthan itinerary</a>
          <a class="button button-secondary" href="direction.php">Plan your arrival</a>
        </nav>
      </div>
    </div>
  </section>

</main>

<?php include __DIR__ . '/include/footer-v2.php'; ?>
<script src="<?= $htmlEscape($versionedAssetUrl('js/garh-v2.js')) ?>"></script>
</body>
</html>
