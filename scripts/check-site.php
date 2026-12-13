<?php
/**
 * Local + CI checks for the plain-PHP website.
 *
 * Usage:
 *   php scripts/check-site.php
 *   php scripts/check-site.php --strict-images
 *
 * Errors fail the build. Warnings are reported separately and do not fail it.
 */
$root = dirname(__DIR__);
$strictImages = in_array('--strict-images', $argv, true);
$errors = [];
$warnings = [];

$readFile = static function ($path) {
    $content = file_get_contents($path);
    return is_string($content) ? $content : '';
};

$legacyRedirects = [
    'half-day-jaisalmer-tour.php' => 'guided-jaisalmer-tour.php',
    'full-day-jaisalmer-tour.php' => 'guided-jaisalmer-tour.php',
];
foreach ($legacyRedirects as $name => $target) {
    $path = $root . '/' . $name;
    $expected = "<?php\nheader('Location: " . $target . "', true, 301);\nexit;";
    if (!is_file($path) || trim($readFile($path)) !== $expected || !is_file($root . '/' . $target)) {
        $errors[] = $name . ': expected a permanent redirect to ' . $target;
    }
}
$nonPages = array_merge(['mail.php', 'thank-you.php', 'tariff.php'], array_keys($legacyRedirects));
$public = array_values(array_filter(
    glob($root . '/*.php') ?: [],
    static function ($file) use ($nonPages) {
        return !in_array(basename($file), $nonPages, true);
    }
));

$addUnique = static function (&$list, $message) {
    if (!in_array($message, $list, true)) {
        $list[] = $message;
    }
};

$experienceRendererSource = $readFile($root . '/include/experience-page.php');
$rendererUsesSharedHead = strpos($experienceRendererSource, 'page-head.php') !== false;
$editorialGuideRendererSource = $readFile($root . '/include/editorial-guide-page.php');
$editorialGuideRendererUsesSharedHead = strpos($editorialGuideRendererSource, 'page-head.php') !== false;
$editorialArchiveRendererUsesSharedHead = strpos($readFile($root . '/include/editorial-archive-page.php'), 'page-head.php') !== false;

// 1. Basic SEO tags. Pages using the shared renderer are validated through
// their configuration contract and rendered-browser regression tests.
foreach ($public as $file) {
    $name = basename($file);
    $source = $readFile($file);
    $usesExperienceRenderer = strpos($source, 'experience-page.php') !== false && $rendererUsesSharedHead;
    $usesEditorialGuideRenderer = (strpos($source, 'editorial-guide-page.php') !== false && $editorialGuideRendererUsesSharedHead)
        || (strpos($source, 'editorial-archive-page.php') !== false && $editorialArchiveRendererUsesSharedHead);
    $usesSharedHead = strpos($source, 'include/page-head.php') !== false || $usesExperienceRenderer || $usesEditorialGuideRenderer;
    $missing = [];

    if (!$usesSharedHead) {
        foreach ([
            '/<title\b/i' => 'title',
            '/<meta\s+name=["\']description["\']/i' => 'meta description',
            '/<link\s+rel=["\']canonical["\']/i' => 'canonical',
        ] as $pattern => $label) {
            if (!preg_match($pattern, $source)) {
                $missing[] = $label;
            }
        }

        if ($missing) {
            $message = $name . ': ' . implode(', ', $missing) . ' not found literally; verify rendered head output';
            $addUnique($warnings, $message);
        }
    }

    if (!$usesExperienceRenderer && !$usesEditorialGuideRenderer) {
        $h1Count = preg_match_all('/<h1\b/i', $source);
        if ($h1Count !== false && $h1Count > 1) {
            $addUnique($warnings, $name . ': multiple literal H1 elements found');
        } elseif ($h1Count === 0) {
            $addUnique($warnings, $name . ': no literal H1 found; verify rendered page');
        }
    }
}

// All public pages must use the shared page-head renderer directly or inherit
// it from one of the approved data-driven page renderers. Rendered output is tested in CI.
$requireSharedPageHead = true;
foreach ($public as $file) {
    $name = basename($file);
    $source = $readFile($file);
    $usesSharedHead = strpos($source, 'include/page-head.php') !== false;
    if (!$usesSharedHead && strpos($source, 'experience-page.php') !== false && $rendererUsesSharedHead) {
        $usesSharedHead = true;
    }
    if (!$usesSharedHead && ((strpos($source, 'editorial-guide-page.php') !== false && $editorialGuideRendererUsesSharedHead)
        || (strpos($source, 'editorial-archive-page.php') !== false && $editorialArchiveRendererUsesSharedHead))) {
        $usesSharedHead = true;
    }

    if (!$usesSharedHead) {
        $message = $name . ': public page does not use the shared page-head renderer';
        if ($requireSharedPageHead) {
            $errors[] = $message;
        } else {
            $addUnique($warnings, $message);
        }
    }
}

// 2. Sitemap references must point to local files when a URL is a site path.
$sitemapPath = $root . '/sitemap.xml';
$sitemap = is_file($sitemapPath) ? $readFile($sitemapPath) : '';
if ($sitemap === '') {
    $errors[] = 'sitemap.xml is missing or empty';
} else {
    preg_match_all('#<loc>https?://[^/]+/([^<]*)</loc>#i', $sitemap, $matches);
    $sitemapPaths = $matches[1] ?? [];

    foreach ($legacyRedirects as $name => $target) {
        if (in_array($name, $sitemapPaths, true) || !in_array($target, $sitemapPaths, true)) {
            $errors[] = $name . ': sitemap must list the redirect destination only';
        }
    }

    foreach ($sitemapPaths as $path) {
        $path = trim($path);
        if ($path === '') {
            continue;
        }
        $decoded = rawurldecode($path);
        if (strpos($decoded, '..') !== false || strpos($decoded, '\\') !== false) {
            $errors[] = 'sitemap.xml contains an unsafe local path: ' . $path;
            continue;
        }
        if (!is_file($root . '/' . ltrim($decoded, '/'))) {
            $errors[] = 'sitemap.xml lists missing file: ' . $path;
        }
    }

    foreach ($public as $file) {
        $name = basename($file);
        if (!in_array($name, ['index.php', 'site-search.php'], true) && !in_array($name, $sitemapPaths, true)) {
            $addUnique($warnings, $name . ': public page not listed in sitemap.xml');
        }
    }

    if (strpos($sitemap, '<lastmod>') === false) {
        $addUnique($warnings, 'sitemap.xml has no <lastmod>; add only dates supported by repository history');
    }
}

// 2A. Experience publication boundary: only live registry entries may appear in
// the sitemap and shared navigation. Draft/hidden pages keep their PHP URLs for
// review, but are not public discovery routes until the owner approves them.
$experienceDataPath = $root . '/include/experience-data.php';
$navigationDataPath = $root . '/include/nav-data.php';
if (!is_file($experienceDataPath)) {
    $errors[] = 'include/experience-data.php is missing';
} elseif (!is_file($navigationDataPath)) {
    $errors[] = 'include/nav-data.php is missing';
} else {
    $experienceRegistry = require $experienceDataPath;
    $navigationRegistry = require $navigationDataPath;

    if (!is_array($experienceRegistry)) {
        $errors[] = 'include/experience-data.php must return an array';
    } elseif (!is_array($navigationRegistry)) {
        $errors[] = 'include/nav-data.php must return an array';
    } else {
        $navigationPaths = [];
        $collectNavigationPaths = null;
        $collectNavigationPaths = static function ($node) use (&$collectNavigationPaths, &$navigationPaths) {
            if (!is_array($node)) {
                return;
            }
            if (isset($node['url']) && is_string($node['url'])) {
                $navigationPaths[] = $node['url'];
            }
            foreach ($node as $value) {
                if (is_array($value)) {
                    $collectNavigationPaths($value);
                }
            }
        };
        $collectNavigationPaths($navigationRegistry);
        $navigationPaths = array_values(array_unique($navigationPaths));
        $currentSitemapPaths = $sitemapPaths ?? [];

        foreach ($experienceRegistry as $slug => $experience) {
            if (!is_string($slug) || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
                $errors[] = 'experience registry contains an invalid page slug';
                continue;
            }
            if (!is_array($experience)) {
                $errors[] = 'experience registry entry is not an array: ' . $slug;
                continue;
            }

            $status = $experience['status'] ?? 'live';
            if (!in_array($status, ['live', 'draft', 'hidden'], true)) {
                $errors[] = 'experience registry contains an invalid publication status: ' . $slug;
                continue;
            }

            $route = $slug . '.php';
            if (!is_file($root . '/' . $route)) {
                $errors[] = 'experience registry route is missing; keep published and owner-review URLs available: ' . $route;
            }

            if ($status === 'live') {
                if (!in_array($route, $currentSitemapPaths, true)) {
                    $errors[] = 'live experience is missing from sitemap.xml: ' . $route;
                }
            } else {
                if (in_array($route, $currentSitemapPaths, true)) {
                    $errors[] = $status . ' experience must not appear in sitemap.xml: ' . $route;
                }
                if (in_array($route, $navigationPaths, true)) {
                    $errors[] = $status . ' experience must not appear in shared navigation/footer data: ' . $route;
                }
            }
        }
    }
}

// 3. Literal local href/src references. External URLs, fragments, query values,
// and PHP-generated dynamic URLs need browser smoke tests rather than guessing.
$scanFiles = array_merge(
    glob($root . '/*.php') ?: [],
    glob($root . '/include/*.php') ?: []
);
$referencePattern = '/(?:href|src)\s*=\s*["\']([^"\']+)["\']/i';
$localExtensions = '/\.(?:php|css|js|png|jpe?g|webp|svg|ico|gif|woff2?|ttf|xml)(?:[?#].*)?$/i';

foreach ($scanFiles as $file) {
    $source = $readFile($file);
    if (!preg_match_all($referencePattern, $source, $refs)) {
        continue;
    }

    foreach (array_unique($refs[1]) as $reference) {
        $reference = trim($reference);
        if ($reference === '' || $reference[0] === '#' || $reference[0] === '?' ||
            preg_match('#^(?:[a-z][a-z0-9+.-]*:|//)#i', $reference) ||
            strpos($reference, '<?') !== false ||
            !preg_match($localExtensions, $reference)) {
            continue;
        }

        $path = preg_replace('/[?#].*$/', '', $reference);
        if (!is_string($path) || $path === '') {
            continue;
        }
        $decoded = rawurldecode($path);
        if (strpos($decoded, '..') !== false || strpos($decoded, '\\') !== false) {
            $errors[] = basename($file) . ': unsafe local reference ' . $reference;
            continue;
        }

        $target = $root . '/' . ltrim($decoded, '/');
        if (!is_file($target)) {
            $message = basename($file) . ': broken local ref ' . $reference;
            if ($strictImages || !preg_match('/\.(?:png|jpe?g|webp|gif|svg|ico)$/i', $decoded)) {
                $addUnique($errors, $message);
            } else {
                $addUnique($warnings, $message);
            }
        }
    }
}

// 4. Confirm the pages expected to use the shared renderer actually do so.
// The other two experience-related landing pages are intentionally standalone.
$sharedExperiencePages = [
    'sunset-camel-safari.php' => 'sunset-camel-safari',
    'sleep-under-the-stars.php' => 'sleep-under-the-stars',
    'cultural-safari.php' => 'cultural-safari',
    'swiss-tent-safari.php' => 'swiss-tent-safari',
    'explore-the-desert.php' => 'explore-the-desert',
];
foreach ($sharedExperiencePages as $relative => $expectedSlug) {
    $path = $root . '/' . $relative;
    if (!is_file($path)) {
        $errors[] = 'required experience page missing: ' . $relative;
        continue;
    }
    $source = $readFile($path);
    if (strpos($source, 'experience-page.php') === false) {
        $errors[] = $relative . ': expected shared experience renderer';
    }
    if (!preg_match('/\$experienceSlug\s*=\s*[\'"]' . preg_quote($expectedSlug, '/') . '[\'"]/', $source)) {
        $errors[] = $relative . ': expected experience slug ' . $expectedSlug;
    }
}
$standaloneExperiencePages = ['camping.php', 'city-tour.php'];
foreach ($standaloneExperiencePages as $relative) {
    $path = $root . '/' . $relative;
    if (!is_file($path)) {
        $errors[] = 'required experience landing page missing: ' . $relative;
        continue;
    }
    $source = $readFile($path);
    if (strpos($source, 'include/page-head.php') === false) {
        $errors[] = $relative . ': standalone landing page must use the shared page-head renderer';
    }
}
$rendererPath = $root . '/include/experience-page.php';
if (!is_file($rendererPath)) {
    $errors[] = 'include/experience-page.php is missing';
} else {
    $renderer = $readFile($rendererPath);
    foreach ([
        'page-head.php',
        "'title' => \$experience['title']",
        "'description' => \$experience['description']",
        "'path' => \$experiencePath",
        "\$canonical = \$siteUrl . \$experiencePath",
        "\$experiencePath = '/' . (\$experience['slug'] === 'not-found' ? 'pack' : \$experience['slug']) . '.php'",
        "'robots' => \$isIndexableExperience ? 'index,follow' : 'noindex,follow'",
    ] as $marker) {
        if (strpos($renderer, $marker) === false) {
            $errors[] = 'experience renderer is missing shared-head contract marker: ' . $marker;
        }
    }
}

// 5. Configuration and junk checks. site-config.example.php may contain
// clearly labelled placeholders; the local secrets file must never be tracked.
$forbiddenFiles = [
    'include/site-config.local.php',
    'error_log',
];
foreach ($forbiddenFiles as $relative) {
    if (is_file($root . '/' . $relative) && getenv('CI')) {
        $errors[] = $relative . ' exists in CI workspace; ensure local configuration is not committed';
    }
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
);
foreach ($iterator as $entry) {
    if (!$entry->isFile()) {
        continue;
    }
    $path = $entry->getPathname();
    $relative = ltrim(substr($path, strlen($root)), DIRECTORY_SEPARATOR);
    if (strpos($relative, '.git' . DIRECTORY_SEPARATOR) === 0) {
        continue;
    }

    if (preg_match('/(?:^|\/)(?:\.DS_Store|Thumbs\.db|error_log)$/i', $relative) ||
        preg_match('/\.(?:backup|bak)$/i', $relative) ||
        preg_match('/(?:^|\/)loader\.html$/i', $relative)) {
        $addUnique($warnings, 'repository hygiene candidate: ' . $relative);
    }

    if (preg_match('/\.(?:php|js|txt|md|yml|yaml|json)$/i', $relative)) {
        $contents = $readFile($path);
        $looksLikeSecret = preg_match(
            '/(?:secret|password|passwd|api[_-]?key|access[_-]?token)\s*[\'"]?\s*[:=>]+\s*[\'"][^\'"\s]{12,}/i',
            $contents
        );
        if ($looksLikeSecret && basename($path) !== 'check-site.php' &&
            strpos($relative, 'example') === false && strpos($relative, 'template') === false) {
            $addUnique($errors, 'possible hard-coded secret pattern in ' . $relative . '; inspect manually');
        }
    }
}

// 6. Source diagnostics. Remove inline PHP blocks first so attributes that
// follow a dynamic width/srcset helper are still inspected as one HTML tag.
// Rendered browser tests separately enforce the full alt/decorative contract.
$markupFiles = array_merge(
    glob($root . '/*.php') ?: [],
    glob($root . '/include/*.php') ?: []
);
foreach ($markupFiles as $file) {
    $source = $readFile($file);
    $name = basename($file);
    $markup = preg_replace('/<\?(?:php|=).*?\?>/si', ' ', $source);
    if (!is_string($markup)) {
        $markup = $source;
    }

    if (preg_match_all('/<img\b([^>]*)>/i', $markup, $images, PREG_SET_ORDER)) {
        foreach ($images as $image) {
            if (!preg_match('/\balt\s*=/i', $image[1])) {
                $addUnique($warnings, $name . ': image without a literal alt attribute; verify rendered markup');
                break;
            }
        }
    }
    if (preg_match_all('/<a\b([^>]*)>/i', $markup, $anchors, PREG_SET_ORDER)) {
        foreach ($anchors as $anchor) {
            if (
                preg_match('/\btarget\s*=\s*(?:"_blank"|\x27_blank\x27)/i', $anchor[1])
                && !preg_match('/\brel\s*=/i', $anchor[1])
            ) {
                $addUnique($warnings, $name . ': target="_blank" link without literal rel attribute; verify rendered markup');
                break;
            }
        }
    }
}

// 7. Legacy icon-font asset retirement guard. The hosted Google Fonts used by
// the shared page head are intentionally not part of this local asset inventory.
$legacyFontAssets = [
    'fonts/fontawesome-webfont3e6e.eot',
    'fonts/fontawesome-webfont3e6e.svg',
    'fonts/fontawesome-webfont3e6e.ttf',
    'fonts/fontawesome-webfont3e6e.woff',
    'fonts/fontawesome-webfont3e6e.woff2',
    'fonts/fontawesome-webfontd41d.eot',
    'fonts/glyphicons-halflings-regular.eot',
    'fonts/glyphicons-halflings-regular.svg',
    'fonts/glyphicons-halflings-regular.ttf',
    'fonts/glyphicons-halflings-regular.woff',
    'fonts/glyphicons-halflings-regular.woff2',
    'fonts/glyphicons-halflings-regulard41d.eot',
    'fonts/icofont7858.eot',
    'fonts/icofont7858.svg',
    'fonts/icofont7858.ttf',
    'fonts/icofont7858.woff',
];
foreach ($legacyFontAssets as $legacyFontAsset) {
    if (is_file($root . '/' . $legacyFontAsset)) {
        $errors[] = 'retired icon-font asset still exists: ' . $legacyFontAsset;
    }
}

$fontReferenceIterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
);
foreach ($fontReferenceIterator as $entry) {
    if (!$entry->isFile()) {
        continue;
    }
    $path = $entry->getPathname();
    $relative = ltrim(substr($path, strlen($root)), DIRECTORY_SEPARATOR);
    if (
        strpos($relative, '.git' . DIRECTORY_SEPARATOR) === 0
        || strpos($relative, 'docs' . DIRECTORY_SEPARATOR) === 0
        || strpos($relative, 'fonts' . DIRECTORY_SEPARATOR) === 0
        || strpos($relative, 'artifacts' . DIRECTORY_SEPARATOR) === 0
        || $relative === 'scripts/check-site.php'
        || !preg_match('/\.(?:php|css|js|html|xml)$/i', $relative)
    ) {
        continue;
    }

    $contents = $readFile($path);
    $hasLegacyFontPath = preg_match(
        "~(?:^|[/\x22'(=\s])(?:\.\.?/)?fonts/(?:fontawesome-webfont|glyphicons-halflings|icofont)[^\x22'()\s?#]*~i",
        $contents
    );
    $hasLegacyFontFace = preg_match(
        '/font-family\s*:\s*[^;{}]*(?:font[\s-]*awesome|fontawesome|icofont|glyphicons)/i',
        $contents
    );
    if ($hasLegacyFontPath || $hasLegacyFontFace) {
        $errors[] = $relative . ': references a retired local icon-font asset or font family';
    }
}

foreach ($warnings as $warning) {
    echo 'WARN  ' . $warning . PHP_EOL;
}
foreach ($errors as $error) {
    echo 'ERROR ' . $error . PHP_EOL;
}
printf("\n%d error(s), %d warning(s)\n", count($errors), count($warnings));
exit($errors ? 1 : 0);
