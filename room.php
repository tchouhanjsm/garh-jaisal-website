<?php
$activePage = 'rooms';
$siteConfig = require __DIR__ . '/include/site-config.php';
$bookingUrl = $siteConfig['booking_url'];
$rooms = require __DIR__ . '/include/rooms-data.php';
$heritageRoom = (require __DIR__ . '/include/guest-booking-facts.php')['heritage_room'];
$roomPhotoDetails = require __DIR__ . '/include/room-photo-details.php';

$roomsByFloor = [];
foreach ($rooms as $room) {
  $roomsByFloor[$room['kicker']][] = $room;
}
$roomCount = count($rooms);
$floorCount = count($roomsByFloor);
$roomFloorNames = array_map('strtolower', array_keys($roomsByFloor));
$roomFloorSummary = $roomFloorNames ? ucfirst(implode(' and ', $roomFloorNames)) : 'See individual room details';

?>
<!doctype html>
<html lang="en">
<?php
$schemaSiteUrl = rtrim((string) $siteConfig['site_url'], '/');
$schemaPageUrl = $schemaSiteUrl . '/room.php';
require_once __DIR__ . '/include/schema.php';
$hotelRoomNodes = gj_schema_hotel_rooms($rooms, $schemaSiteUrl, $schemaPageUrl, $heritageRoom);
$hotelRoomReferences = array_map(static function ($roomNode) {
    return ['@id' => $roomNode['@id']];
}, $hotelRoomNodes);
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Rooms'],
];
$breadcrumbSchema = gj_schema_breadcrumb_list($schemaSiteUrl, '/room.php', $breadcrumbs);
$faqItems = [
    ['question' => "Where is Garh Jaisal Haveli?", 'answer' => "Garh Jaisal Haveli is inside Jaisalmer Fort. Vehicles cannot enter the fort lanes, so plan for a final walk from Fort Parking."],
    ['question' => "How do I check current room rates and availability?", 'answer' => "Review the published seasonal rates on this page and use Check availability for your travel dates."],
    ['question' => "Are all rooms on the same floor?", 'answer' => "No. The rooms are located on the ground and first floors of the haveli."],
    ['question' => "What bed and occupancy do Heritage Rooms offer?", 'answer' => "Heritage Rooms have a king-size bed and a maximum of {$heritageRoom['max_guests']} guests in total, including children. Ask about a separate bed for one of those guests in a tagged room."],
    ['question' => "Where can I find arrival instructions?", 'answer' => "The Directions page explains how to reach the fort and the final walk to the haveli."],
];
require_once __DIR__ . '/include/image-metadata.php';
$siteMediaSlots = require __DIR__ . '/include/site-media-slots.php';
$roomHeroImage = gj_site_media_slot($siteMediaSlots, 'rooms-hero', ['src' => 'img/optimized/v2/sitting-room.webp', 'alt' => 'Sitting room with carved wood at Garh Jaisal Haveli']);
$roomHeroPreload = gj_image_responsive_preload_descriptor($roomHeroImage['src'], '100vw');

$page = [
    'title' => 'Rooms at Garh Jaisal Haveli | Jaisalmer Fort',
    'description' => 'Explore the seven Heritage Room interiors at Garh Jaisal Haveli inside Jaisalmer Fort. Review each room\'s features and check availability for your dates.',
    'path' => '/room.php',
    'preload' => is_array($roomHeroPreload) ? [$roomHeroPreload] : [],
    'og_title' => 'Rooms at Garh Jaisal Haveli | Jaisalmer Fort',
    'og_description' => 'Explore the seven Heritage Room interiors at Garh Jaisal Haveli inside Jaisalmer Fort. Review each room\'s features and check availability for your dates.',
    'og_image' => '/' . ltrim($roomHeroImage['src'], '/'),
    'og_image_alt' => $roomHeroImage['alt'],
    'twitter_title' => 'Rooms at Garh Jaisal Haveli | Jaisalmer Fort',
    'twitter_description' => 'Explore the seven Heritage Room interiors at Garh Jaisal Haveli inside Jaisalmer Fort. Review each room\'s features and check availability for your dates.',
    'twitter_image' => '/' . ltrim($roomHeroImage['src'], '/'),
    'css' => ['css/thar-sunset-story.css', 'css/room-rates.css'],
    'schema' => [
        [
            '@type' => 'WebPage',
            '@id' => $schemaPageUrl . '#webpage',
            'url' => $schemaPageUrl,
            'name' => 'Rooms at Garh Jaisal Haveli | Jaisalmer Fort',
            'isPartOf' => ['@id' => $schemaSiteUrl . '/#website'],
            'about' => ['@id' => $schemaSiteUrl . '/#hotel'],
            'breadcrumb' => ['@id' => $schemaPageUrl . '#breadcrumb'],
            'mainEntity' => $hotelRoomReferences,
        ],
        $breadcrumbSchema,
        ...$hotelRoomNodes,
    ],
];
$page['schema'][] = gj_schema_faq($faqItems, $schemaPageUrl);
require __DIR__ . '/include/page-head.php';
?>

<body>

<?php include __DIR__ . '/include/header-v2.php'; ?>

<main class="rooms-page thar-sunset-story thar-sunset-story--rooms" id="main-content" tabindex="-1">

  <!-- =====================================================
       PAGE HERO
       ===================================================== -->

  <section class="page-hero page-hero--photo rooms-hero" aria-labelledby="rooms-page-title">
    <div class="page-hero-media" aria-hidden="true">
      <img src="<?= htmlspecialchars($roomHeroImage['src'], ENT_QUOTES, 'UTF-8') ?>" <?= gj_image_dimension_attributes($roomHeroImage['src'], '100vw') ?> alt="" aria-hidden="true" fetchpriority="high" decoding="async">
    </div>
    <div class="site-shell rooms-hero-grid">
      <div class="rooms-hero-copy">
        <?php require __DIR__ . '/include/ui/breadcrumb.php'; ?>
        <p class="eyebrow">Stay inside Jaisalmer Fort</p>
        <h1 id="rooms-page-title">Find your room inside Jaisalmer Fort.</h1>
        <p class="rooms-hero-lede">
          In the standard setup, each Heritage Room has a king-size bed and sleeps up to <?= (int) $heritageRoom['max_guests'] ?> guests.
        </p>
        <div class="rooms-hero-actions">
          <a class="button button-primary" href="<?= htmlspecialchars($bookingUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" data-cta-id="booking-rooms-hero" data-cta-location="rooms-hero">Check availability</a>
          <a class="button button-light" href="#room-rates">View room rates</a>
        </div>
        <p class="rooms-hero-note">Inside Jaisalmer Fort · Ground and first-floor rooms</p>
        <p class="rooms-hero-guide">
          <a href="<?= htmlspecialchars($siteConfig['hotel_tripadvisor_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Read guest reviews on Tripadvisor <span aria-hidden="true">↗</span></a>
          <span aria-hidden="true"> · </span>
          <a href="book-rooms-in-jaisalmer.php">How direct booking works <span aria-hidden="true">→</span></a>
          <span aria-hidden="true"> · </span>
          <a href="booking-policy.php#cancellation-policy">Cancellation policy</a>
        </p>
      </div>

      <aside class="rooms-hero-summary" aria-label="Stay at a glance">
        <p class="eyebrow">Stay at a glance</p>
        <?php
        $atAGlance = [
            'class' => 'at-a-glance at-a-glance--stacked',
            'items' => [
                ['label' => 'Booking category', 'value' => 'Heritage Room'],
                ['label' => 'Floor layout', 'value' => $roomFloorSummary],
                ['label' => 'Room facilities', 'value' => 'Vary by room'],
                ['label' => 'Bed and occupancy', 'value' => $heritageRoom['bed'] . ' · Up to ' . $heritageRoom['max_guests'] . ' guests'],
            ],
        ];
        require __DIR__ . '/include/ui/at-a-glance.php';
        ?>
      </aside>
    </div>
  </section>


  <!-- =====================================================
       INTRO
       ===================================================== -->

  <section class="section room-rates" id="room-rates" aria-labelledby="room-rates-title">
    <div class="site-shell">
      <div class="section-head">
        <div>
          <h2 id="room-rates-title">Heritage Room rates</h2>
          <p>One rate for all seven interiors. Prices are in INR per room, per night, including taxes.</p>
        </div>
        <a class="text-link" href="#room-directory">Explore the rooms <span aria-hidden="true">→</span></a>
      </div>
      <div class="room-rate-grid">
        <?php foreach ($heritageRoom['rate_periods'] as $period): ?>
          <div class="room-rate-card">
            <h3><?= htmlspecialchars($period['label'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars($period['dates'], ENT_QUOTES, 'UTF-8') ?></p>
            <dl class="room-rate-lines">
              <div>
                <dt>With breakfast (CPAI)</dt>
                <dd>₹<?= number_format($period['with_breakfast']) ?></dd>
              </div>
              <div>
                <dt>Room only (EPAI)</dt>
                <dd>₹<?= number_format($period['room_only']) ?></dd>
              </div>
            </dl>
          </div>
        <?php endforeach; ?>
      </div>
      <p>New Year rates replace regular rates from 21 December 2026 through 4 January 2027, inclusive.</p>
      <div class="room-rate-extra">
        <div>
          <h3>Extra-bed charges (CPAI)</h3>
          <p>Per bed, per night. For separate sleeping arrangements, request an extra bed in a room with the <strong>Extra bed on request</strong> tag. The limit is <?= (int) $heritageRoom['max_guests'] ?> guests in total, including children.</p>
        </div>
        <dl class="room-rate-lines">
          <div>
            <dt>With a CPAI room booking</dt>
            <dd>₹<?= number_format($heritageRoom['extra_bed_rates']['with_breakfast']) ?></dd>
          </div>
          <div>
            <dt>With an EPAI room booking</dt>
            <dd>₹<?= number_format($heritageRoom['extra_bed_rates']['room_only']) ?></dd>
          </div>
        </dl>
      </div>
      <div class="room-rate-actions">
        <a class="button button-primary" href="<?= htmlspecialchars($bookingUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" data-cta-id="booking-rooms-rates" data-cta-location="rooms-rate-section">Check availability</a>
        <a class="text-link" href="contact.php?topic=stay">Ask about an extra bed <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </section>

  <section id="room-directory" class="rooms-directory" aria-labelledby="room-directory-title">
    <div class="site-shell rooms-directory-head">
      <div>
        <p class="eyebrow">Explore the rooms</p>
        <h2 id="room-directory-title">Seven individually styled interiors.</h2>
        <p>Book a Heritage Room and let us know if you have a preferred interior. We’ll confirm what can be arranged for your dates.</p>
      </div>
    </div>

  <nav class="rooms-floor-nav" aria-label="Browse rooms by floor">
    <div class="site-shell rooms-floor-nav-inner">
      <span class="rooms-floor-nav-label">Browse by floor</span>
      <div class="rooms-floor-nav-links">
        <?php foreach ($roomsByFloor as $floorKicker => $floorRooms): ?>
          <?php $floorId = 'rooms-' . trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower($floorKicker)), '-'); ?>
          <a href="#<?= htmlspecialchars($floorId, ENT_QUOTES, 'UTF-8') ?>" aria-label="Browse <?= htmlspecialchars($floorKicker, ENT_QUOTES, 'UTF-8') ?>, <?= count($floorRooms) ?> rooms">
            <span><?= htmlspecialchars(ucwords($floorKicker), ENT_QUOTES, 'UTF-8') ?></span>
            <small><?= count($floorRooms) ?> rooms</small>
          </a>
        <?php endforeach; ?>
      </div>
      <a class="rooms-floor-nav-book" href="<?= htmlspecialchars($bookingUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" data-cta-id="booking-rooms-floor-nav" data-cta-location="room-floor-navigation">Check availability</a>
    </div>
  </nav>


  <?php $floorIndex = 0; ?>
  <?php foreach ($roomsByFloor as $floorKicker => $floorRooms): ?>
  <?php
    $floorClass = 'section rooms-floor';
    if ($floorIndex % 2 === 1) {
      $floorClass .= ' rooms-floor-alt';
    }
    $floorIndex++;
  ?>
  <?php $floorId = 'rooms-' . trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower($floorKicker)), '-'); ?>
  <section id="<?= htmlspecialchars($floorId, ENT_QUOTES, 'UTF-8') ?>" class="<?= htmlspecialchars($floorClass, ENT_QUOTES, 'UTF-8') ?>" data-story-reveal>
    <div class="site-shell">

      <div class="room-floor-heading">
        <p class="eyebrow"><?= htmlspecialchars($floorKicker, ENT_QUOTES, 'UTF-8') ?></p>
        <h2><?= htmlspecialchars(ucwords($floorKicker) . ' Rooms', ENT_QUOTES, 'UTF-8') ?></h2>
      </div>

      <div class="room-grid">

        <?php foreach ($floorRooms as $room): ?>
        <?php
          $roomSlug = trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower($room['name'])), '-');
          $roomId = 'room-' . $roomSlug;
          $roomPhotoSlides = array_merge([[
              'src' => $room['image'],
              'alt' => $room['alt'],
              'caption' => $room['name'],
          ]], $roomPhotoDetails[$roomSlug] ?? []);
        ?>
        <article class="room-card" id="<?= htmlspecialchars($roomId, ENT_QUOTES, 'UTF-8') ?>">

          <div class="room-card-media">
            <?php
            $photoCarousel = [
                'label' => $room['name'] . ' photos',
                'variant' => 'room',
                'slides' => $roomPhotoSlides,
            ];
            require __DIR__ . '/include/ui/photo-carousel.php';
            unset($photoCarousel);
            ?>
          </div>

          <div class="room-card-body">

            <p class="room-kicker"><?= htmlspecialchars($room['kicker'], ENT_QUOTES, 'UTF-8') ?></p>

            <h3><?= htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8') ?></h3>

            <p class="room-description">
              <?= htmlspecialchars($room['description'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <ul class="room-features">
              <?php foreach ($room['features'] as $feature): ?>
              <li><?= htmlspecialchars($feature, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
            <?php if (!empty($room['extra_bed_on_request'])): ?>
              <p class="room-extra-bed">Extra bed on request</p>
            <?php endif; ?>

            <a
              class="text-link room-enquiry-link"
              aria-label="Share a room preference for <?= htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8') ?>"
              href="contact.php?room=<?= htmlspecialchars($roomSlug, ENT_QUOTES, 'UTF-8') ?>"
              data-cta-id="enquiry-room-card"
              data-cta-location="room-card"
            >Share a room preference →</a>

          </div>
        </article>
        <?php unset($roomPhotoSlides); ?>
        <?php endforeach; ?>

      </div>
    </div>
  </section>
  <?php endforeach; ?>
  </section><!-- /.rooms-directory -->

  <section class="section rooms-info" data-story-reveal>
    <div class="site-shell">

      <div class="rooms-info-box">

        <div>
          <p class="eyebrow">Before you book</p>

          <h2>A few things to know.</h2>
        </div>

        <div class="rooms-info-copy">

          <p>
            Garh Jaisal Haveli is inside Jaisalmer Fort. Arrive by car at Fort Parking,
            then walk the final stretch to the haveli.
          </p>

          <p>
            Room facilities vary by room. Check the current availability
            and rate when selecting your room.
          </p>

          <a class="text-link" href="direction.php">
            Plan your arrival →
          </a>

        </div>

      </div>

    </div>
  </section>



  <?php
  $guestDecisionContext = 'stay';
  $guestDecisionPrimaryHref = 'contact.php?topic=stay';
  $guestDecisionPrimaryLabel = 'Ask about room details';
  $guestDecisionSecondaryHref = $bookingUrl;
  $guestDecisionSecondaryLabel = 'Check live rates';
  $guestDecisionSecondaryExternal = true;
  require __DIR__ . '/include/ui/guest-decision-panel.php';
  unset($guestDecisionContext, $guestDecisionPrimaryHref, $guestDecisionPrimaryLabel, $guestDecisionSecondaryHref, $guestDecisionSecondaryLabel, $guestDecisionSecondaryExternal);
  ?>

  <?php
  $ctaBand = [
      'section_class' => 'section rooms-cta',
      'inner_class' => 'site-shell rooms-cta-inner',
      'eyebrow' => 'Keep planning',
      'title' => 'Understand the stay before you choose.',
      'text' => 'Read the practical guide to staying inside Jaisalmer Fort, including the final approach and the details to plan before arrival.',
      'actions_class' => 'actions',
      'primary' => [
          'label' => 'Read our guide to staying inside Jaisalmer Fort',
          'href' => 'book-rooms-in-jaisalmer.php',
          'class' => 'button button-primary rooms-cta-guide-link',
      ],
  ];
  require __DIR__ . '/include/ui/cta-band.php';
  unset($ctaBand);
  ?>

  <section class="section site-faq room-faq" data-story-reveal aria-labelledby="room-faq-title">
    <div class="site-shell">
      <div class="section-head">
        <div><p class="eyebrow">Common questions</p><h2 id="room-faq-title">Questions before you choose a room.</h2></div>
        <p>A few practical details can help you choose a room and plan your arrival.</p>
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
    'title' => 'Build the rest of your stay',
    'intro' => 'Once you have shortlisted a room, plan dining and local experiences around your dates and interests.',
    'links' => [
        ['label' => 'Rooftop dining', 'href' => 'roof.php', 'description' => 'Explore rooftop dining and ask about current hours and menu.'],
        ['label' => 'Tailor-made holidays', 'href' => 'pack.php', 'description' => 'Combine your Fort stay with desert, guided tours and other experiences by enquiry.'],
        ['label' => 'Arrival guide', 'href' => 'direction.php', 'description' => 'Plan the final walk into Jaisalmer Fort.'],
    ],
];
require __DIR__ . '/include/ui/planning-path.php';
?>
</main>

<?php include __DIR__ . '/include/footer-v2.php'; ?>

<script src="<?= $htmlEscape($versionedAssetUrl('js/garh-v2.js')) ?>"></script>

</body>
</html>
