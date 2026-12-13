<?php
require_once __DIR__ . '/journal-locales.php';
require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/image-metadata.php';

$activePage = 'blog';
$isLocalizedJournal = true;
$siteConfig = require __DIR__ . '/site-config.php';
$siteUrl = rtrim($siteConfig['site_url'], '/');
$journalLocales = gj_journal_locales();
$languagePaths = gj_journal_archive_paths();
$localeCopy = $journalLocales[$guideLanguage];
$path = '/' . $languagePaths[$guideLanguage];
$guides = require __DIR__ . '/editorial-guides-data.php';
$topicLabels = $localeCopy['topic_labels'];
$byTopic = [];
foreach ($guides as $slug => $guide) {
    if (($guide['language'] ?? 'en') !== $guideLanguage || ($guide['status'] ?? 'live') !== 'live') continue;
    $byTopic[$guide['topic'] ?? 'trip-planning'][$slug] = $guide;
}
$breadcrumbs = [
    ['label' => $localeCopy['home'], 'href' => '/'],
    ['label' => $localeCopy['journal']],
];
$page = [
    'title' => $localeCopy['archive_title'] . ' | Garh Jaisal Haveli',
    'description' => $localeCopy['archive_description'],
    'path' => $path,
    'og_image' => '/img/v2/rooftop-dusk.jpg',
    'og_image_alt' => $localeCopy['archive_title'],
    'language_alternates' => gj_journal_language_alternates($languagePaths, $siteUrl),
    'css' => ['css/article.css', 'css/thar-sunset-story.css'],
    'schema' => [
        ['@type' => 'CollectionPage', 'url' => $siteUrl . $path, 'name' => $localeCopy['archive_title'], 'inLanguage' => $guideLanguage],
        gj_schema_breadcrumb_list($siteUrl, $path, $breadcrumbs),
    ],
];
?>
<!doctype html>
<html lang="<?= htmlspecialchars($guideLanguage, ENT_QUOTES, 'UTF-8') ?>">
<?php require __DIR__ . '/page-head.php'; ?>
<body>
<?php require __DIR__ . '/header-v2.php'; ?>
<main class="article-page thar-sunset-story thar-sunset-story--journal journal-archive localized-journal" id="main-content" tabindex="-1">
  <header class="article-hero">
    <div class="site-shell article-hero-inner">
      <?php require __DIR__ . '/ui/breadcrumb.php'; ?>
      <h1><?= $htmlEscape($localeCopy['archive_title']) ?></h1>
      <p class="lede"><?= $htmlEscape($localeCopy['archive_description']) ?></p>
      <?php require __DIR__ . '/ui/journal-language-links.php'; ?>
    </div>
  </header>
  <div class="site-shell">
    <nav class="journal-topic-index" aria-label="<?= $htmlEscape($localeCopy['contents']) ?>">
      <?php foreach ($topicLabels as $topic => $topicLabel): ?>
        <?php if (!empty($byTopic[$topic])): ?>
          <a href="#<?= $htmlEscape($topic) ?>"><?= $htmlEscape($topicLabel) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <?php foreach ($topicLabels as $topic => $topicLabel): ?>
      <?php if (empty($byTopic[$topic])) continue; ?>
      <section id="<?= $htmlEscape($topic) ?>" class="localized-journal-topic" aria-labelledby="topic-<?= $htmlEscape($topic) ?>">
        <h2 id="topic-<?= $htmlEscape($topic) ?>"><?= $htmlEscape($topicLabel) ?></h2>
        <div class="blog-grid">
          <?php foreach ($byTopic[$topic] as $slug => $guide): ?>
            <article class="blog-card">
              <a href="<?= $htmlEscape($slug . '.php') ?>">
                <div class="blog-card-image">
                  <img src="<?= $htmlEscape($guide['hero_image']) ?>" <?= gj_image_dimension_attributes($guide['hero_image'], '(max-width: 760px) 100vw, 33vw') ?> alt="<?= $htmlEscape($guide['hero_alt']) ?>" loading="lazy" decoding="async">
                </div>
                <div class="blog-card-body">
                  <h3><?= $htmlEscape($guide['h1']) ?></h3>
                  <p><?= $htmlEscape($guide['description']) ?></p>
                  <span class="text-link"><?= $htmlEscape($localeCopy['read']) ?> <span aria-hidden="true">→</span></span>
                </div>
              </a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
</main>
<?php require __DIR__ . '/footer-v2.php'; ?>
<script src="<?= $htmlEscape($versionedAssetUrl('js/garh-v2.js')) ?>"></script>
</body>
</html>
