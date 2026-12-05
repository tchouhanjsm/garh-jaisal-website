<?php
/**
 * Shared page head contract.
 *
 * Required:
 *   $page['title']       Page title.
 *   $page['description'] Meta description.
 *   $page['path']        Site-relative path; '/' for the homepage.
 *
 * Optional:
 *   robots, og_type, og_image, og_image_alt, og_title, og_description, twitter_card,
 *   twitter_title, twitter_description, twitter_image, twitter_image_alt, css, schema, preload.
 *
 * The helper emits the complete <head> element. Extra CSS follows
 * css/garh-v2.css. Site-wide Hotel/WebSite JSON-LD nodes are followed by the
 * current page's schema nodes. Analytics IDs come only from site-config.php.
 */
if (!isset($siteConfig) || !is_array($siteConfig)) {
    $siteConfig = require __DIR__ . '/site-config.php';
}

if (!isset($page) || !is_array($page)) {
    throw new InvalidArgumentException('The page head requires a $page configuration array.');
}

foreach (['title', 'description', 'path'] as $requiredKey) {
    if (!isset($page[$requiredKey]) || !is_string($page[$requiredKey]) || trim($page[$requiredKey]) === '') {
        throw new InvalidArgumentException('Missing required page head value: ' . $requiredKey);
    }
}

$siteUrl = rtrim((string) ($siteConfig['site_url'] ?? ''), '/');
if (strncmp($siteUrl, 'https://', 8) !== 0) {
    throw new InvalidArgumentException('The canonical site_url must use HTTPS.');
}

$pagePath = $page['path'];
if (
    $pagePath !== '/'
    && (
        $pagePath[0] !== '/'
        || strncmp($pagePath, '//', 2) === 0
        || strpos($pagePath, '?') !== false
        || strpos($pagePath, '#') !== false
        || strpos($pagePath, chr(92)) !== false
    )
) {
    throw new InvalidArgumentException('The page path must be site-relative and must not contain a query or fragment.');
}

$canonical = $siteUrl . ($pagePath === '/' ? '/' : $pagePath);
$pageTitle = $page['title'];
$pageDescription = $page['description'];
$siteUrlParts = parse_url($siteUrl);
$isProductionOrigin = is_array($siteUrlParts)
    && strtolower((string) ($siteUrlParts['scheme'] ?? '')) === 'https'
    && strtolower((string) ($siteUrlParts['host'] ?? '')) === 'www.hotelgarhjaisal.com'
    && !isset($siteUrlParts['port'])
    && !isset($siteUrlParts['user'])
    && !isset($siteUrlParts['pass'])
    && (($siteUrlParts['path'] ?? '') === '');
// A preview can inherit production canonical settings. Only the actual production
// request may opt into indexing. Proxy-supplied host headers do not override this.
$requestHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$isProductionRequest = in_array($requestHost, ['www.hotelgarhjaisal.com', 'www.hotelgarhjaisal.com:443'], true);
$omitReferrer = !empty($page['omit_referrer']);
$robots = $isProductionOrigin && $isProductionRequest
    ? ($page['robots'] ?? 'index,follow')
    : 'noindex,follow';
$ogType = $page['og_type'] ?? 'website';
$ogTitle = $page['og_title'] ?? $pageTitle;
$ogDescription = $page['og_description'] ?? $pageDescription;
$twitterCard = $page['twitter_card'] ?? 'summary_large_image';
$twitterTitle = $page['twitter_title'] ?? $pageTitle;
$twitterDescription = $page['twitter_description'] ?? $pageDescription;
$ogImageSource = $page['og_image'] ?? '/img/v2/facade.jpg';
$ogImageAlt = $page['og_image_alt'] ?? (
    ltrim((string) $ogImageSource, '/') === 'img/v2/facade.jpg'
        ? 'Carved facade of Garh Jaisal Haveli inside Jaisalmer Fort'
        : null
);
$twitterImageSource = $page['twitter_image'] ?? $ogImageSource;
$twitterImageAlt = $page['twitter_image_alt'] ?? ($twitterImageSource === $ogImageSource ? $ogImageAlt : null);
require_once __DIR__ . '/image-metadata.php';
$ogImageMetadata = gj_local_image_metadata($ogImageSource);

$htmlEscape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

// Archives preserve timestamps, so use the file contents to version cached assets.
$versionedAssetUrl = static function (string $path): string {
    if (!preg_match('#^(?:css|js)/[a-zA-Z0-9_./-]+\.(?:css|js)$#D', $path)
        || in_array('..', explode('/', $path), true)) {
        return $path;
    }

    $file = dirname(__DIR__) . '/' . $path;
    $hash = is_readable($file) && is_file($file) ? hash_file('sha256', $file) : false;
    return $hash === false ? $path : $path . '?v=' . substr($hash, 0, 12);
};

$absoluteAssetUrl = static function ($value) use ($siteUrl) {
    $value = (string) $value;
    if (preg_match('#^https://#i', $value)) {
        return $value;
    }
    return $siteUrl . '/' . ltrim($value, '/');
};

$preloadAssetUrl = static function ($value) {
    $value = (string) $value;
    if (preg_match('#^https://#i', $value)) {
        return $value;
    }
    return '/' . ltrim($value, '/');
};

$extraStylesheets = $page['css'] ?? [];
if (!is_array($extraStylesheets)) {
    throw new InvalidArgumentException('The page css value must be an array of stylesheet paths.');
}

$preloads = $page['preload'] ?? [];
if (!is_array($preloads)) {
    throw new InvalidArgumentException('The page preload value must be an array of preload descriptors.');
}

require_once __DIR__ . '/schema.php';
$pageSchema = $page['schema'] ?? [];
if (!is_array($pageSchema)) {
    throw new InvalidArgumentException('The page schema value must be an array of JSON-LD nodes.');
}
foreach ($pageSchema as $schemaNode) {
    if (!is_array($schemaNode)) {
        throw new InvalidArgumentException('Each page schema entry must be an array.');
    }
}
$schemaNodes = array_merge(
    [
        gj_schema_hotel($siteUrl, $siteConfig),
        gj_schema_website($siteUrl),
    ],
    $pageSchema
);
$schemaJson = json_encode(
    [
        '@context' => 'https://schema.org',
        '@graph' => $schemaNodes,
    ],
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT
);
if ($schemaJson === false) {
    throw new RuntimeException('Unable to encode the page JSON-LD: ' . json_last_error_msg());
}

$analyticsIds = ($page['analytics'] ?? true) ? ($siteConfig['analytics_ids'] ?? []) : [];
if (!is_array($analyticsIds)) {
    $analyticsIds = [];
}
$analyticsIds = array_values(array_unique(array_filter(
    $analyticsIds,
    static function ($id) {
        return is_string($id) && $id !== '';
    }
)));
?>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $htmlEscape($pageTitle) ?></title>
  <meta name="description" content="<?= $htmlEscape($pageDescription) ?>">
  <meta name="robots" content="<?= $htmlEscape($robots) ?>">
<?php if ($omitReferrer): ?>
  <meta name="referrer" content="no-referrer">
<?php endif; ?>
  <link rel="canonical" href="<?= $htmlEscape($canonical) ?>">
<?php foreach (($page['language_alternates'] ?? []) as $language => $alternate): ?>
  <link rel="alternate" hreflang="<?= $htmlEscape($language) ?>" href="<?= $htmlEscape($alternate) ?>">
<?php endforeach; ?>

  <meta property="og:type" content="<?= $htmlEscape($ogType) ?>">
  <meta property="og:title" content="<?= $htmlEscape($ogTitle) ?>">
  <meta property="og:description" content="<?= $htmlEscape($ogDescription) ?>">
  <meta property="og:url" content="<?= $htmlEscape($canonical) ?>">
  <meta property="og:image" content="<?= $htmlEscape($absoluteAssetUrl($ogImageSource)) ?>">
<?php if (is_array($ogImageMetadata)): ?>
  <meta property="og:image:width" content="<?= $htmlEscape($ogImageMetadata['width']) ?>">
  <meta property="og:image:height" content="<?= $htmlEscape($ogImageMetadata['height']) ?>">
<?php if ($ogImageMetadata['mime'] !== ''): ?>
  <meta property="og:image:type" content="<?= $htmlEscape($ogImageMetadata['mime']) ?>">
<?php endif; ?>
<?php endif; ?>
<?php if (is_string($ogImageAlt) && $ogImageAlt !== ''): ?>
  <meta property="og:image:alt" content="<?= $htmlEscape($ogImageAlt) ?>">
<?php endif; ?>

  <meta name="twitter:card" content="<?= $htmlEscape($twitterCard) ?>">
  <meta name="twitter:title" content="<?= $htmlEscape($twitterTitle) ?>">
  <meta name="twitter:description" content="<?= $htmlEscape($twitterDescription) ?>">
  <meta name="twitter:image" content="<?= $htmlEscape($absoluteAssetUrl($twitterImageSource)) ?>">
<?php if (is_string($twitterImageAlt) && trim($twitterImageAlt) !== ''): ?>
  <meta name="twitter:image:alt" content="<?= $htmlEscape(trim($twitterImageAlt)) ?>">
<?php endif; ?>

  <link rel="icon" type="image/png" href="img/jaisalmerlogo.png">
  <link rel="stylesheet" href="<?= $htmlEscape($versionedAssetUrl('css/garh-v2.css')) ?>">
<?php foreach ($extraStylesheets as $stylesheet): ?>
  <link rel="stylesheet" href="<?= $htmlEscape($versionedAssetUrl($stylesheet)) ?>">
<?php endforeach; ?>
  <!-- Shared type, spacing and component normalization intentionally follows page CSS. -->
  <link rel="stylesheet" href="<?= $htmlEscape($versionedAssetUrl('css/tokens.css')) ?>">
  <link rel="stylesheet" href="<?= $htmlEscape($versionedAssetUrl('css/conversion-system.css')) ?>">
  <link rel="stylesheet" href="<?= $htmlEscape($versionedAssetUrl('css/fort-at-dusk.css')) ?>">
  <link rel="stylesheet" href="<?= $htmlEscape($versionedAssetUrl('css/quick-enquiry.css')) ?>">
  <!-- User motion preferences override page-specific animation and transition rules. -->
  <link rel="stylesheet" href="<?= $htmlEscape($versionedAssetUrl('css/accessibility.css')) ?>">
<?php foreach ($preloads as $preload): ?>
<?php if (is_array($preload) && isset($preload['href']) && is_string($preload['href']) && $preload['href'] !== ''): ?>
  <link rel="preload" as="image" href="<?= $htmlEscape($preloadAssetUrl($preload['href'])) ?>"<?php if (isset($preload['media']) && is_string($preload['media']) && preg_match('/^\((?:min|max)-width:\s*[1-9][0-9]*px\)$/D', trim($preload['media']))): ?> media="<?= $htmlEscape(trim($preload['media'])) ?>"<?php endif; ?><?php if (($preload['fetchpriority'] ?? '') === 'high'): ?> fetchpriority="high"<?php endif; ?><?php if (!empty($preload['imagesrcset'])): ?> imagesrcset="<?= $htmlEscape(preg_replace('~(^|,\\s*)/~', '$1', $preload['imagesrcset'])) ?>"<?php endif; ?><?php if (!empty($preload['imagesizes'])): ?> imagesizes="<?= $htmlEscape($preload['imagesizes']) ?>"<?php endif; ?>>
<?php endif; ?>
<?php endforeach; ?>
<?php if ($analyticsIds): ?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?= $htmlEscape(rawurlencode($analyticsIds[0])) ?>"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    window.gjAnalyticsConfig = {
      destinations: <?php echo json_encode($analyticsIds, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
      bookingUrl: <?php echo json_encode((string) ($siteConfig['booking_url'] ?? ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>
    };
    (() => {
      const campaignFields = {
        utm_source: 'campaign_source',
        utm_medium: 'campaign_medium',
        utm_campaign: 'campaign_name',
        utm_content: 'campaign_content'
      };
      const query = new URLSearchParams(window.location.search);
      const settings = {
        page_location: <?= json_encode($canonical, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        page_referrer: document.referrer ? new URL(document.referrer).origin : ''
      };
      for (const [queryKey, campaignKey] of Object.entries(campaignFields)) {
        const value = query.get(queryKey);
        if (value && /^[A-Za-z0-9._-]{1,80}$/.test(value)) settings[campaignKey] = value;
      }

      gtag('js', new Date());
      for (const id of window.gjAnalyticsConfig.destinations) {
        gtag('config', id, settings);
      }
    })();
  </script>
<?php endif; ?>
  <script type="application/ld+json"><?= $schemaJson ?></script>
</head>
