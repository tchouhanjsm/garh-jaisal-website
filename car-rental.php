<?php
$activePage = 'transfers';
$siteConfig = require __DIR__ . '/include/site-config.php';
$whatsappUrl = rtrim($siteConfig['whatsapp_url'], '/');
$carWhatsAppUrl = $whatsappUrl . '?text=' . rawurlencode(
    'Hello, I would like a quote for a private car or transfer. Package: [car with hotels or vehicle only]. '
    . 'Pickup date and location: [add details]. Drop-off date and location: [add details]. '
    . 'Places or route: [add stops]. Travellers: [add number]. Luggage: [add details]. '
    . 'Please confirm availability, what the quote includes and the total price.'
);
?>
<!doctype html>
<html lang="en">
<?php
$siteUrl = rtrim($siteConfig['site_url'], '/');
$canonical = $siteUrl . '/car-rental.php';
require_once __DIR__ . '/include/schema.php';
$airportSedanFare = 1100;
$transferRoutes = require __DIR__ . '/include/transfer-routes.php';
$routeIdeas = [
    'Jaipur → Jodhpur → Jaisalmer',
    'Jaipur → Udaipur → Jodhpur',
    'Agra → Jaipur → Jodhpur → Jaisalmer',
];
$title = 'Private Airport Transfers & Intercity Cars | Garh Jaisal';
$description = 'Request private airport and railway pickups, intercity transfers or a Delhi Airport return car. Share your route, passenger count and luggage for a quote.';
$faqItems = [
    ['question' => 'Can I start and finish at Delhi Airport?', 'answer' => 'Yes. You can request pickup at Delhi Airport and return to the airport after travelling in Rajasthan. Share both dates, your stops and any flight timing you already know so we can confirm the arrangements.'],
    ['question' => 'What is the difference between the two options?', 'answer' => 'Request a quote for a car with hotels if you want us to consider accommodation as part of the plan. Choose vehicle only if you are arranging your own stays. We will confirm the route, vehicle, availability, inclusions and total price for your dates.'],
    ['question' => 'Can a car enter the Fort lanes to reach the haveli?', 'answer' => 'Cars cannot enter the narrow Fort lanes. For hotel arrival, use Fort Parking and follow the Directions page for the final walk.'],
];
$page = [
    'title' => $title,
    'description' => $description,
    'path' => '/car-rental.php',
    'og_title' => $title,
    'og_description' => $description,
    'og_image' => '/img/desert10.jpg',
    'og_image_alt' => 'A jeep crossing open sand on a desert route near Jaisalmer',
    'twitter_title' => $title,
    'twitter_description' => $description,
    'twitter_image' => '/img/desert10.jpg',
    'css' => ['css/packages.css', 'css/tour.css', 'css/car-rental.css'],
    'schema' => [
        [
            '@type' => 'WebPage',
            '@id' => $canonical . '#webpage',
            'url' => $canonical,
            'name' => $title,
            'isPartOf' => ['@id' => $siteUrl . '/#website'],
            'about' => ['@id' => $siteUrl . '/#hotel'],
            'breadcrumb' => ['@id' => $canonical . '#breadcrumb'],
        ],
        [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteUrl . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Delhi Airport transfers and Rajasthan tours', 'item' => $canonical],
            ],
        ],
    ],
];
$page['schema'][] = gj_schema_faq($faqItems, $canonical);
require __DIR__ . '/include/page-head.php';
?>

<body>
<?php include __DIR__ . '/include/header-v2.php'; ?>

<main id="main-content" class="car-rental-page" tabindex="-1">
  <nav class="section" aria-label="Related transport options"><div class="site-shell actions">
    <a class="text-link" href="car-tours.php">← Car &amp; City Tours</a>
    <a class="text-link" href="heritage-rickshaw-tours.php">Jaisalmer rickshaw sightseeing →</a>
  </div></nav>
  <section class="page-hero tour-detail-hero car-service-hero">
    <div class="site-shell page-hero-inner">
      <p class="eyebrow">Private car service</p>
      <h1>Private airport transfers and intercity cars</h1>
      <p>Arrange a private car from Jaisalmer Airport, between Rajasthan cities, or for a full trip starting and ending at Delhi Airport.</p>
      <p class="car-airport-rate"><strong>₹<?= number_format($airportSedanFare) ?></strong> · Jaisalmer Airport pickup or drop-off by sedan</p>
      <div class="actions">
        <a class="button button-primary" href="#car-travel-quote">Request a transfer quote</a>
        <a class="button button-outline" href="#transfer-routes">Compare routes</a>
      </div>
    </div>
  </section>

  <section class="section transfer-planner" id="transfer-routes" aria-labelledby="transfer-routes-title">
    <div class="site-shell">
      <div class="section-head">
        <div><h2 id="transfer-routes-title">Choose a transfer</h2><p>Pick your direction and city for an approximate one-way road distance and drive time.</p></div>
      </div>
      <div class="transfer-estimate" data-transfer-estimate hidden>
        <label>Direction
          <select data-transfer-direction>
            <option value="from">From Jaisalmer</option>
            <option value="to">To Jaisalmer</option>
          </select>
        </label>
        <label>City
          <select data-transfer-city>
            <?php foreach ($transferRoutes as $route): ?>
              <option value="<?= $htmlEscape($route['city']) ?>" data-km="<?= (int) $route['km'] ?>" data-time="<?= $htmlEscape($route['time']) ?>" data-sedan="<?= number_format($route['sedan']) ?>" data-suv="<?= number_format($route['suv']) ?>"><?= $htmlEscape($route['city']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <p data-transfer-result role="status"></p>
        <a class="button button-primary" href="#car-travel-quote" data-transfer-quote>Request this route</a>
      </div>
      <p class="transfer-note">Planning estimates between cities. Allow extra time for pickup location, traffic and stops.</p>
      <div class="transfer-table-wrap">
        <table class="transfer-table">
          <caption>One-way distances and fares per vehicle, in either direction</caption>
          <thead><tr><th scope="col">Route</th><th scope="col">Road distance &amp; time</th><th scope="col">Price</th></tr></thead>
          <tbody>
            <tr><th scope="row">Jaisalmer Airport pickup or drop-off</th><td>Confirm pickup and drop-off points</td><td><strong>₹<?= number_format($airportSedanFare) ?> per sedan</strong></td></tr>
            <tr><th scope="row">Jaisalmer railway station pickup or drop-off</th><td>Confirm pickup and drop-off points</td><td>Quote on request</td></tr>
            <?php foreach ($transferRoutes as $route): ?>
              <tr><th scope="row">Jaisalmer ↔ <?= $htmlEscape($route['city']) ?></th><td>About <?= (int) $route['km'] ?> km · <?= $htmlEscape($route['time']) ?></td><td class="transfer-fares"><span>Sedan <strong>₹<?= number_format($route['sedan']) ?></strong></span><span>SUV <strong>₹<?= number_format($route['suv']) ?></strong></span></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="transfer-note">Ask about group vehicles, availability and what the fare includes before booking.</p>
      <p class="transfer-note"><a href="https://www.tourism.rajasthan.gov.in/suggested-itineraries.html">Rajasthan Tourism route ideas</a> · <a href="https://www.jaisalmeradventures.com/rajasthan-tour-packages/">Regional road estimates</a></p>
    </div>
  </section>

  <section id="vehicles" class="section transfer-vehicles" aria-labelledby="transfer-vehicles-title">
    <div class="site-shell">
      <div class="section-head">
        <div>
          <h2 id="transfer-vehicles-title">Choose a vehicle</h2>
          <p>Photos show example models. Share your passenger count and luggage so we can confirm a suitable vehicle.</p>
        </div>
      </div>
      <div class="transfer-vehicle-grid">
        <article class="car-offer transfer-vehicle">
          <img src="img/transport/toyota-etios.webp" <?= gj_image_dimension_attributes('img/transport/toyota-etios.webp', '(max-width: 760px) 100vw, 33vw') ?> alt="Toyota Etios sedan" loading="lazy" decoding="async">
          <div class="transfer-vehicle-copy">
            <h3>Sedan</h3>
            <p><strong>Toyota Etios or similar.</strong> For airport pickups and private transfers with light luggage.</p>
            <a class="text-link" href="#car-travel-quote" data-car-vehicle="Sedan">Request a sedan →</a>
          </div>
        </article>
        <article class="car-offer transfer-vehicle">
          <img src="img/transport/toyota-innova-crysta.webp" <?= gj_image_dimension_attributes('img/transport/toyota-innova-crysta.webp', '(max-width: 760px) 100vw, 33vw') ?> alt="Toyota Innova Crysta" loading="lazy" decoding="async">
          <div class="transfer-vehicle-copy">
            <h3>SUV</h3>
            <p><strong>Toyota Innova or similar.</strong> For travellers who want more luggage room on longer drives.</p>
            <a class="text-link" href="#car-travel-quote" data-car-vehicle="SUV">Request an SUV →</a>
          </div>
        </article>
        <article class="car-offer transfer-vehicle">
          <img src="img/transport/force-traveller.webp" <?= gj_image_dimension_attributes('img/transport/force-traveller.webp', '(max-width: 760px) 100vw, 33vw') ?> alt="Force Tempo Traveller minibus" loading="lazy" decoding="async">
          <div class="transfer-vehicle-copy">
            <h3>Minivan, Tempo Traveller or Urbania</h3>
            <p>For groups. Seats, luggage space and model depend on availability.</p>
            <a class="text-link" href="#car-travel-quote" data-car-vehicle="Minivan, Tempo Traveller or Urbania">Request a group vehicle →</a>
          </div>
        </article>
      </div>
      <details class="transfer-photo-credits">
        <summary>Vehicle photo credits</summary>
        <ul>
          <li><a href="https://commons.wikimedia.org/wiki/File:Toyota_Etios_top_left_front.jpg">Toyota Etios</a> by Lingeswaran Marimuthukumar, edited by Mr.choppers. <a href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a>.</li>
          <li><a href="https://commons.wikimedia.org/wiki/File:Toyota_Innova_Crysta_2.4_Z_front_right.jpg">Toyota Innova Crysta</a> by Premnath Kudva. <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a>.</li>
          <li><a href="https://commons.wikimedia.org/wiki/File:Force_Traveller_Luxury.jpg">Force Traveller Luxury</a> by वंपायर, edited by Mr.choppers. <a href="https://creativecommons.org/licenses/by-sa/2.0/">CC BY-SA 2.0</a>.</li>
        </ul>
        <p>Photos resized for the web.</p>
      </details>
    </div>
  </section>

  <section class="section car-offers" aria-labelledby="car-service-types-title">
    <div class="site-shell">
      <div class="section-head">
        <h2 id="car-service-types-title">Private tours from Delhi Airport</h2>
      </div>
      <div class="car-offer-grid">
        <article class="car-offer car-offer-package">
          <h3>Car with hotel stays</h3>
          <p>Ask for one quote covering accommodation and car travel. Share the cities you want to visit, how long you have and any preferences for your stays.</p>
          <a class="button button-primary" href="#car-travel-quote" data-car-kind="Car with hotels">Enquire about hotels and a car</a>
        </article>
        <article class="car-offer">
          <h3>Vehicle only</h3>
          <p>Arrange your own hotels and ask us about a car for the route. Tell us which vehicle you prefer for your pickup, intercity journey or full Rajasthan tour.</p>
          <a class="button button-secondary" href="#car-travel-quote" data-car-kind="Vehicle only">Enquire about a vehicle</a>
        </article>
      </div>
      <div class="car-route-ideas">
        <h3>Return routes from Delhi Airport</h3>
        <ul>
          <?php foreach ($routeIdeas as $routeIdea): ?>
            <li>
              <span data-car-route-label>Delhi Airport → <?= $htmlEscape($routeIdea) ?> → Delhi Airport</span>
              <a class="text-link" href="#car-travel-quote" data-car-route="<?= $htmlEscape($routeIdea) ?>" hidden>Delhi Airport → <?= $htmlEscape($routeIdea) ?> → Delhi Airport</a>
            </li>
          <?php endforeach; ?>
        </ul>
        <p>These are sample city combinations. Share your own stops and dates or <a href="rajasthan-tours.php#experience-itinerary">compare sample itineraries and drive times</a>.</p>
      </div>
    </div>
  </section>

  <section id="car-travel-quote" class="section car-quote" aria-labelledby="car-quote-title">
    <div class="site-shell car-quote-grid">
      <div>
        <h2 id="car-quote-title">Ask for a quote</h2>
        <p>Review and send your draft in WhatsApp. Wait for us to confirm the route, pickup point, availability, inclusions and price before making plans.</p>
        <p>For a pickup from Jaisalmer airport or railway station, share your arrival time. If you are staying at the haveli, use Fort Parking as your drop-off and <a href="direction.php#arrival-overview-title">check the final walking route</a>.</p>
        <p>Arranging a trip for clients? <a href="contact.php?topic=travel-trade">Send a travel trade enquiry</a>.</p>
        <a class="text-link" href="<?= htmlspecialchars($carWhatsAppUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Request a car quote on WhatsApp</a>
      </div>
      <form class="car-quote-form" data-car-quote-form data-whatsapp-url="<?= htmlspecialchars($whatsappUrl, ENT_QUOTES, 'UTF-8') ?>" hidden>
        <label class="car-quote-wide">What would you like?
          <select name="kind" required>
            <option value="">Choose an option</option>
            <option>Car with hotels</option>
            <option>Vehicle only</option>
          </select>
        </label>
        <label>Pickup location <input name="pickup" type="text" maxlength="120" required placeholder="e.g. Delhi Airport"></label>
        <label>Pickup date <input name="pickupDate" type="date" required></label>
        <label>Drop-off location <input name="dropoff" type="text" maxlength="120" required placeholder="e.g. Delhi Airport"></label>
        <label>Drop-off date (if different) <input name="dropoffDate" type="date"></label>
        <label>Passengers <input name="passengers" type="number" min="1" step="1" inputmode="numeric" required></label>
        <label>Luggage (optional) <input name="luggage" type="text" maxlength="120" placeholder="e.g. 2 suitcases"></label>
        <label>Pickup time (optional, India time) <input name="pickupTime" type="time"></label>
        <label>Vehicle preference (optional)
          <select name="vehicle">
            <option value="">Help me choose</option>
            <option>Sedan</option>
            <option>SUV</option>
            <option>Minivan, Tempo Traveller or Urbania</option>
          </select>
        </label>
        <label class="car-quote-wide">Sample route (optional)
          <select name="route">
            <option value="">I'll enter my own stops</option>
            <?php foreach ($routeIdeas as $routeIdea): ?>
              <option><?= $htmlEscape($routeIdea) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="car-quote-wide">Stops or other details (optional) <textarea name="stops" rows="3" maxlength="350" placeholder="Cities, flight times or accommodation preferences"></textarea></label>
        <button class="button button-primary car-quote-wide" type="submit">Continue to WhatsApp</button>
      </form>
    </div>
  </section>

  <section class="section site-faq car-rental-faq" aria-labelledby="car-rental-faq-title">
    <div class="site-shell">
      <div class="section-head">
        <div><p class="eyebrow">Common questions</p><h2 id="car-rental-faq-title">Before arranging a car.</h2></div>
        <p>Tell us if you prefer a driver who can communicate in Hindi and English, or if you have a specific pickup requirement.</p>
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
</main>

<?php include __DIR__ . '/include/footer-v2.php'; ?>
<script src="<?= $htmlEscape($versionedAssetUrl('js/garh-v2.js')) ?>"></script>
<script src="<?= $htmlEscape($versionedAssetUrl('js/car-rental.js')) ?>" defer></script>
</body>
</html>
