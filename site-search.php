<?php
$activePage = 'search';
$siteConfig = require __DIR__ . '/include/site-config.php';
$searchLabel = 'Search Garh Jaisal Haveli';
$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$rawQuery = $_GET['q'] ?? '';
$query = is_string($rawQuery) && preg_match('/^.{0,100}/us', trim($rawQuery), $prefix) === 1
    ? $prefix[0]
    : '';
$normalize = static function (string $value): string {
    return trim((string) preg_replace('/[^\p{L}\p{M}\p{N}]+/u', ' ', $value));
};
$terms = array_unique(explode(' ', strtolower($normalize($query))));
$entries = [
    ['room.php', 'Heritage Rooms', 'Seven interiors, room photos and one Heritage Room category.', 'hotel stay accommodation king size floor occupancy bed book rates ジャイサルメールの客室 ジャイサルメールホテル 宿泊 部屋 ヘリテージルーム'],
    ['restaurant.php#menu', 'Rooftop menu', 'See dishes, prices and dietary notes at Garh Jaisal’s Kitchen.', 'dinner breakfast vegetarian vegan restaurant food'],
    ['restaurant.php#reserve', 'Request a table', 'Check rooftop service hours and ask about a table or candlelight dinner.', 'restaurant reservation dinner last seating'],
    ['direction.php', 'Getting Here', 'Fort Parking, the walk to the haveli and driver instructions.', 'arrival parking luggage steps baggage access directions stairs'],
    ['booking-policy.php#cancellation-policy', 'Booking terms and cancellations', 'Read the payment, refund and cancellation terms for your stay.', 'refund cancellation policy deposit rules checkout'],
    ['car-rental.php', 'Private transfers', 'Airport and station pickups, intercity cars and luggage details.', 'vehicle Delhi Jodhpur airport railway transport train car transfer'],
    ['pack.php', 'Experiences', 'Desert safaris, guided city tours and Rajasthan journeys.', 'camel tour activities itinerary day trip ジャイサルメール ツアー 市内観光'],
    ['about.php', 'The Haveli', 'The Chouhan family and the restored sandstone haveli.', 'history hosts heritage fort architecture'],
    ['gallery.php', 'Photo gallery', 'See the haveli, rooms, rooftop and desert.', 'pictures interior scenery photos'],
    ['blog.php', 'Journal', 'Local guides for exploring Jaisalmer and the Thar.', 'articles blog local tips travel'],
    ['contact.php', 'Contact the hotel', 'Phone, email, WhatsApp and the enquiry form.', 'help questions talk'],
];
foreach (require __DIR__ . '/include/rooms-data.php' as $room) {
    $slug = trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower($room['name'])), '-');
    $roomNameAliases = preg_replace('/([a-z])([A-Z])/', '$1 $2', $room['name']);
    $entries[] = ['room.php#room-' . $slug, $room['name'], 'Heritage Room interior · ' . $room['kicker'], $roomNameAliases . ' ' . implode(' ', $room['features'])];
}
$experienceSearchAliases = [
    'desert-safari' => 'ジャイサルメール デザートサファリ 砂漠サファリ キャメルサファリ ラクダ',
    'guided-jaisalmer-tour' => 'ジャイサルメール ガイド付きツアー 市内観光',
    'rajasthan-tours' => 'ラジャスタンツアー ラジャスタン周遊 ラジャスタン旅行 ラージャスターン ラジャスターン',
];
foreach (require __DIR__ . '/include/experience-data.php' as $slug => $experience) {
    if (($experience['status'] ?? 'live') === 'live' && is_file(__DIR__ . '/' . $slug . '.php')) {
        $entries[] = [$slug . '.php', $experience['menu_label'] ?? $experience['h1'], $experience['description'], $experienceSearchAliases[$slug] ?? ''];
    }
}
$guideSearchAliases = [
    'how-to-reach-jaisalmer-ja' => 'Japanese 日本語 アクセス 交通 ジャイサルメール空港 鉄道 列車 電車 駅 バス 駐車場',
];
foreach (require __DIR__ . '/include/editorial-guides-data.php' as $slug => $guide) {
    if (($guide['status'] ?? 'live') === 'live' && is_file(__DIR__ . '/' . $slug . '.php')) {
        $entries[] = [$slug . '.php', $guide['h1'], $guide['description'], $guideSearchAliases[$slug] ?? '', $guide['language'] ?? 'en'];
    }
}

$matches = [];
if ($terms !== ['']) {
    $termPatterns = [];
    foreach ($terms as $term) {
        $escapedTerm = preg_quote($term, '/');
        // Japanese words can be written without spaces between them.
        $termPatterns[] = preg_match('/[\p{Han}\p{Hiragana}\p{Katakana}]/u', $term)
            ? '/' . $escapedTerm . '/iu'
            : '/(?<![\p{L}\p{M}\p{N}])' . $escapedTerm . '(?![\p{L}\p{M}\p{N}])/iu';
    }
    foreach ($entries as $entry) {
        [$href, $title, $description, $keywords] = $entry;
        $titleText = $normalize($title);
        $keywordsText = $normalize($keywords);
        $descriptionText = $normalize($description);
        $score = 0;
        foreach ($termPatterns as $pattern) {
            if (preg_match($pattern, $titleText)) {
                $score += 5;
            } elseif (preg_match($pattern, $keywordsText)) {
                $score += 3;
            } elseif (preg_match($pattern, $descriptionText)) {
                $score++;
            } else {
                continue 2;
            }
        }
        $matches[$href] = ['title' => $title, 'description' => $description, 'score' => $score, 'language' => $entry[4] ?? 'en'];
    }
    uasort($matches, static function (array $left, array $right): int {
        return $right['score'] <=> $left['score'];
    });
    $matches = array_slice($matches, 0, 7, true);
}

$page = [
    'title' => $searchLabel,
    'description' => 'Find rooms, dining, tours, arrival information and Jaisalmer guides.',
    'path' => '/site-search.php',
    'robots' => 'noindex,follow',
    'analytics' => false,
    'omit_referrer' => true,
    'css' => ['css/site-search.css'],
];
?>
<!doctype html>
<html lang="en">
<?php require __DIR__ . '/include/page-head.php'; ?>
<body>
<?php require __DIR__ . '/include/header-v2.php'; ?>
<main class="section site-search" id="main-content" tabindex="-1">
  <div class="site-shell site-search-inner">
    <h1><?= $escape($searchLabel) ?></h1>
    <form class="site-search-form" action="site-search.php" role="search">
      <label for="site-query">What are you looking for?</label>
      <div class="site-search-fields">
        <input type="search" name="q" id="site-query" value="<?= $escape($query) ?>" maxlength="100" required>
        <button type="submit" class="button button-primary">Search</button>
      </div>
    </form>
    <?php if ($matches): ?>
      <h2>Results</h2>
      <ul class="site-search-results">
      <?php foreach ($matches as $href => $result): ?>
        <li lang="<?= $escape($result['language']) ?>"><a href="<?= $escape($href) ?>" hreflang="<?= $escape($result['language']) ?>"><?= $escape($result['title']) ?></a><p><?= $escape($result['description']) ?></p></li>
      <?php endforeach; ?>
      </ul>
    <?php elseif ($query !== ''): ?>
      <p>No results for “<?= $escape($query) ?>”. Try a broader term, such as “rooms” or “camel”.</p>
    <?php endif; ?>
    <?php if (!$matches): ?>
      <nav class="site-search-suggestions" aria-label="Popular pages">
        <a href="room.php">Rooms</a>
        <a href="restaurant.php#menu">Rooftop menu</a>
        <a href="pack.php">Experiences</a>
        <a href="direction.php">Getting here</a>
      </nav>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/include/footer-v2.php'; ?>
<script src="<?= $htmlEscape($versionedAssetUrl('js/garh-v2.js')) ?>"></script>
</body>
</html>
