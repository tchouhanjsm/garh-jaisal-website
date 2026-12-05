<?php
$activePage = 'search';
$siteConfig = require __DIR__ . '/include/site-config.php';
$searchLabel = 'Search Garh Jaisal Haveli';
$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
require_once __DIR__ . '/include/site-search-results.php';

if (($_GET['format'] ?? '') === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
    header('Referrer-Policy: no-referrer');
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        echo '{"results":[]}';
        exit;
    }
    $results = [];
    foreach (gj_search_results(gj_search_query($_POST['q'] ?? ''), 6) as $href => $result) {
        $results[] = ['href' => $href, 'title' => $result['title'],
            'description' => $result['description'], 'language' => $result['language']];
    }
    echo json_encode(['results' => $results], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

$query = gj_search_query($_GET['q'] ?? '');
$matches = gj_search_results($query);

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
