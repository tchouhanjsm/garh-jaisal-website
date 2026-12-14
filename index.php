<?php
$activePage = 'home';
$siteConfig = require __DIR__ . '/include/site-config.php';
$bookingUrl = $siteConfig['booking_url'];
$rooms = require __DIR__ . '/include/rooms-data.php';
require_once __DIR__ . '/include/image-metadata.php';
$siteMediaSlots = require __DIR__ . '/include/site-media-slots.php';
$homeHeroFallback = ['src' => 'img/optimized/v2/fort-from-roof.webp', 'alt' => 'Jaisalmer Fort seen from the rooftop at Garh Jaisal Haveli'];
$homeHeroMobile = gj_site_media_slot($siteMediaSlots, 'home-hero-mobile', $homeHeroFallback);
$homeHeroDesktop = gj_site_media_slot($siteMediaSlots, 'home-hero-desktop', $homeHeroFallback);
$desktopHeroAttributes = gj_image_dimension_attributes($homeHeroDesktop['src'], '100vw');
if (strpos($desktopHeroAttributes, 'srcset=') === false) {
    $desktopHeroAttributes .= ' srcset="' . htmlspecialchars($homeHeroDesktop['src'], ENT_QUOTES, 'UTF-8') . '"';
}
$homeRooftopFeature = gj_site_media_slot($siteMediaSlots, 'home-rooftop-feature', ['src' => 'img/roofslide.webp', 'alt' => 'Rooftop table at dusk overlooking the lights of Jaisalmer']);
$homeDesertFeature = gj_site_media_slot($siteMediaSlots, 'home-desert-safari-feature', ['src' => 'img/desert7.jpg', 'alt' => 'Camel safari at sunset in the Thar Desert near Jaisalmer']);
$homeCityFeature = gj_site_media_slot($siteMediaSlots, 'home-city-discovery-feature', ['src' => 'img/jcity.jpg', 'alt' => 'Jaisalmer city seen from the fort']);

?>
<!doctype html>
<html lang="en">
<?php
$schemaSiteUrl = rtrim((string) $siteConfig['site_url'], '/');
$schemaPageUrl = $schemaSiteUrl . '/';
$buildHeroPreload = static function ($source, $media) {
    $descriptor = gj_image_responsive_preload_descriptor($source, '100vw');
    if (!is_array($descriptor)) {
        return null;
    }
    if ($media !== null) {
        $descriptor['media'] = $media;
    }
    return $descriptor;
};
$page = [
    'title' => 'Heritage Hotel Inside Jaisalmer Fort | Garh Jaisal Haveli',
    'description' => 'Book a Heritage Room at Garh Jaisal Haveli inside Jaisalmer Fort. Explore the rooftop restaurant, guided city walks and Thar Desert safaris.',
    'path' => '/',
    'preload' => array_values(array_filter($homeHeroMobile['src'] === $homeHeroDesktop['src']
        ? [$buildHeroPreload($homeHeroMobile['src'], null)]
        : [
            $buildHeroPreload($homeHeroMobile['src'], '(max-width: 767px)'),
            $buildHeroPreload($homeHeroDesktop['src'], '(min-width: 768px)'),
        ])),
    'og_title' => 'Heritage Hotel Inside Jaisalmer Fort | Garh Jaisal Haveli',
    'og_description' => 'Book a Heritage Room at Garh Jaisal Haveli inside Jaisalmer Fort. Explore the rooftop restaurant, guided city walks and Thar Desert safaris.',
    'og_image' => '/' . ltrim($homeHeroMobile['src'], '/'),
    'og_image_alt' => $homeHeroMobile['alt'],
    'twitter_title' => 'Heritage Hotel Inside Jaisalmer Fort | Garh Jaisal Haveli',
    'twitter_description' => 'Book a Heritage Room at Garh Jaisal Haveli inside Jaisalmer Fort. Explore the rooftop restaurant, guided city walks and Thar Desert safaris.',
    'twitter_image' => '/' . ltrim($homeHeroMobile['src'], '/'),
    'css' => ['css/thar-sunset-story.css', 'css/home-premium-story.css'],
    'schema' => [
        [
            '@type' => 'WebPage',
            '@id' => $schemaPageUrl . '#webpage',
            'url' => $schemaPageUrl,
            'name' => 'Heritage Hotel Inside Jaisalmer Fort | Garh Jaisal Haveli',
            'isPartOf' => ['@id' => $schemaSiteUrl . '/#website'],
            'mainEntity' => ['@id' => $schemaSiteUrl . '/#hotel'],
        ],
    ],
];
require __DIR__ . '/include/page-head.php';
?>
<body>
<?php include __DIR__ . '/include/header-v2.php'; ?>

<main id="main-content" class="thar-sunset-story thar-sunset-story--home" tabindex="-1">
<section class="hero">
  <div class="hero-media">
    <picture class="hero-picture">
      <source
        media="(min-width: 768px)"
        <?= $desktopHeroAttributes ?>>
      <img
        src="<?= htmlspecialchars($homeHeroMobile['src'], ENT_QUOTES, 'UTF-8') ?>"
        <?= gj_image_dimension_attributes($homeHeroMobile['src'], '100vw') ?>
        alt=""
        aria-hidden="true"
        fetchpriority="high"
        decoding="async">
    </picture>
  </div>

  <div class="site-shell hero-content">
    <p class="eyebrow">Heritage stay · Inside Jaisalmer Fort</p>

    <h1>Wake up inside Jaisalmer Fort.</h1>

    <p>
      Stay in one of seven individually styled heritage rooms, dine above the rooftops and explore Jaisalmer with local guides.
    </p>

    <div class="actions">
      <a class="button button-primary" href="room.php#room-rates">View room rates</a>
      <a
        class="button button-light home-availability-link"
        href="<?= htmlspecialchars($bookingUrl, ENT_QUOTES, 'UTF-8') ?>"
        target="_blank"
        rel="noopener"
        data-cta-id="booking-home-hero"
        data-cta-location="home-hero">
        Check availability
      </a>
    </div>
    <p class="home-checkout-link"><a href="booking-policy.php">Payment and booking terms</a></p>
    <?php
    $guestReviewPlacement = 'home';
    require __DIR__ . '/include/ui/guest-review.php';
    ?>

    <?php
    $atAGlance = [
        'class' => 'at-a-glance home-hero-facts',
        'items' => [
            ['label' => 'Stay', 'value' => count($rooms) . ' heritage rooms'],
            ['label' => 'Dine', 'value' => 'Rooftop dining'],
            ['label' => 'Explore', 'value' => 'City & desert tours'],
        ],
    ];
    require __DIR__ . '/include/ui/at-a-glance.php';
    ?>
  </div>
</section>

  <section class="section home-rooms" id="rooms-preview" data-story-reveal aria-labelledby="rooms-preview-title">
    <?php
    $featuredRooms = array_slice($rooms, 0, 3);
    ?>
    <div class="site-shell">
      <div class="section-head">
        <div><p class="eyebrow">Stay</p><h2 id="rooms-preview-title">Seven rooms, one Heritage Room category.</h2></div>
        <div class="home-room-section-intro">
          <p>Each room has a king-size bed for up to two guests. Preferred rooms are subject to availability.</p>

        </div>
      </div>
      <?php require __DIR__ . '/include/ui/stay-offer.php'; ?>
      <div class="cards home-room-cards">
        <?php foreach ($featuredRooms as $room): ?>
          <?php $roomAnchor = 'room-' . trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower($room['name'])), '-'); ?>
          <?php $roomDetailsUrl = 'room.php#' . $roomAnchor; ?>
          <article class="card home-room-card">
            <div class="card-image">
              <a class="home-room-card-image-link" href="<?= htmlspecialchars($roomDetailsUrl, ENT_QUOTES, 'UTF-8') ?>">
                <img src="<?= htmlspecialchars($room['image'], ENT_QUOTES, 'UTF-8') ?>" <?= gj_image_dimension_attributes($room['image'], '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw') ?> alt="<?= htmlspecialchars($room['alt'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" decoding="async">
              </a>
            </div>
            <div class="card-body">
              <div class="card-kicker"><?= htmlspecialchars($room['kicker'], ENT_QUOTES, 'UTF-8') ?></div>
              <h3><?= htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p><?= htmlspecialchars($room['description'], ENT_QUOTES, 'UTF-8') ?></p>
              <a class="text-link home-room-detail-link" href="<?= htmlspecialchars($roomDetailsUrl, ENT_QUOTES, 'UTF-8') ?>">View room details →</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <div class="actions"><a class="button button-light" href="room.php">See all seven rooms</a></div>
    </div>
  </section>

<section class="section section-feature home-rooftop" id="rooftop-dining" aria-labelledby="rooftop-dining-title">
  <div class="site-shell wide-feature">
    <div class="copy">
      <p class="eyebrow eyebrow-light">The Haveli</p>
      <h2 id="rooftop-dining-title">A Chouhan family haveli above the city.</h2>
      <p>The Chouhan family runs this restored sandstone home. Upstairs, Garh Jaisal’s Kitchen overlooks the Golden City and welcomes dinner enquiries.</p>
      <div class="actions" id="property-gallery">
        <a class="button button-primary" href="restaurant.php#menu">View the rooftop menu</a>
        <a class="button button-light" href="about.php">Read the haveli’s story</a>
        <a class="button button-light" href="gallery.php">Photo gallery</a>
      </div>
    </div>
    <div class="media">
      <img src="<?= htmlspecialchars($homeRooftopFeature['src'], ENT_QUOTES, 'UTF-8') ?>"
        <?= gj_image_dimension_attributes($homeRooftopFeature['src'], '(max-width: 760px) 100vw, 50vw') ?>
        alt="<?= htmlspecialchars($homeRooftopFeature['alt'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" decoding="async">
    </div>
  </div>
</section>

<section class="section home-experiences" id="desert-experiences" aria-labelledby="desert-experiences-title">
  <div class="site-shell">
    <div class="section-head">
      <div><p class="eyebrow">Beyond our doors</p><h2 id="desert-experiences-title">From the Fort to the Thar.</h2></div>
      <a class="text-link" href="pack.php">Explore all experiences →</a>
    </div>
    <div class="cards home-experience-pair">
      <article class="card">
        <div class="card-image"><img src="<?= htmlspecialchars($homeDesertFeature['src'], ENT_QUOTES, 'UTF-8') ?>"
          <?= gj_image_dimension_attributes($homeDesertFeature['src'], '(max-width: 760px) 100vw, 50vw') ?>
          alt="<?= htmlspecialchars($homeDesertFeature['alt'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" decoding="async"></div>
        <div class="card-body">
          <h3>Sunset camel safari</h3><p>Watch the light change over the dunes and return to Jaisalmer that evening.</p>
          <a class="text-link" href="sunset-camel-safari.php">See the safari itinerary →</a>
        </div>
      </article>
      <article class="card" id="city-discovery">
        <div class="card-image"><img src="<?= htmlspecialchars($homeCityFeature['src'], ENT_QUOTES, 'UTF-8') ?>"
          <?= gj_image_dimension_attributes($homeCityFeature['src'], '(max-width: 760px) 100vw, 50vw') ?>
          alt="<?= htmlspecialchars($homeCityFeature['alt'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" decoding="async"></div>
        <div class="card-body">
          <h3>Free guided walk</h3><p>Join an English-speaking guide at 9 am. The walk takes about 2.5 hours. Register at the hotel.</p>
          <a class="text-link" href="guided-jaisalmer-tour.php">See the guided walk →</a>
        </div>
      </article>
    </div>
    <aside class="home-transfer-feature" aria-labelledby="home-transfer-title">
      <div>
        <h3 id="home-transfer-title">Private transfers</h3>
        <p>Airport &amp; station pickups · Private cars across Rajasthan</p>
      </div>
      <a class="button button-secondary" href="car-rental.php#car-travel-quote">Request a transfer quote</a>
    </aside>
    <nav class="actions home-journey-links" id="start-planning" aria-label="Explore and plan your visit">
      <a class="text-link" href="blog.php">Read the Jaisalmer Journal →</a>
      <a class="text-link" href="rajasthan-tours.php">Explore Rajasthan journeys →</a>
      <a class="text-link" href="site-search.php">Search the site →</a>
    </nav>
  </div>
</section>

<section class="section final-cta home-arrival" id="arrival-guide" aria-labelledby="arrival-guide-title">
  <div class="site-shell final-cta-inner">
    <p class="eyebrow">Getting here</p>
    <h2 id="arrival-guide-title">Arriving inside the Fort.</h2>
    <p id="planning-confidence">Vehicles stop at Fort Parking. From there, it is a steep uphill walk on uneven cobbles, with no stairs on this approach.</p>
    <div class="actions">
      <a class="button button-primary" href="<?= htmlspecialchars($bookingUrl, ENT_QUOTES, 'UTF-8') ?>"
         target="_blank" rel="noopener" data-cta-id="booking-home-final" data-cta-location="home-final-cta">Check availability</a>
      <a class="button final-contact-button" href="direction.php">View directions</a>
    </div>
    <a class="text-link final-cta-guide-link" href="book-rooms-in-jaisalmer.php">Read our direct booking guide →</a>
  </div>
</section>
</main>

<?php include __DIR__ . '/include/footer-v2.php'; ?>
<script src="<?= $htmlEscape($versionedAssetUrl('js/garh-v2.js')) ?>"></script>
</body>
</html>
