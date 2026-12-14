<?php

require_once dirname(__DIR__) . '/journal-locales.php';

$buildEdition = static function (string $sourceSlug, array $source, string $locale, array $copy, array $translation): array {
    $slug = $locale === 'en' ? $sourceSlug : $sourceSlug . '-' . $locale;
    $topic = $source['topic'] ?? 'trip-planning';
    $sections = $translation['sections'];
    $toc = [];
    foreach ($sections as &$section) {
        $section['heading'] = $section['heading'] ?? $section['title'];
        $toc[] = ['id' => $section['id'], 'label' => $section['heading']];
    }
    unset($section);

    $sources = $source['sources'];
    foreach ($sources as $index => &$citation) {
        $citation['label'] = $translation['source_labels'][$index] ?? $citation['label'];
        if ($locale !== 'en') $citation['note'] = $copy['source_note'];
    }
    unset($citation);

    $services = [
        'stay' => 'room.php',
        'transport' => 'car-rental.php',
        'dining' => 'restaurant.php',
        'tours' => 'pack.php',
        'arrival' => 'direction.php',
    ];
    $relevantService = [
        'food-and-crafts' => 'dining',
        'desert-planning' => 'tours',
        'itineraries' => 'transport',
        'fort-and-heritage' => 'tours',
    ][$topic] ?? 'arrival';
    $related = [];
    foreach (array_unique(['stay', $relevantService, 'transport', 'arrival']) as $service) {
        $related[] = ['href' => $services[$service], 'label' => $copy['related'], 'title' => $copy[$service]];
        if (count($related) === 3) break;
    }

    $edition = [
        'hero_credit' => $source['hero_credit'] ?? null,
        'slug' => $slug,
        'language' => $locale,
        'status' => 'live',
        'topic' => $topic,
        'title' => $translation['title'] . ' | Garh Jaisal Haveli',
        'description' => $translation['description'],
        'h1' => $translation['h1'] ?? $translation['title'],
        'lede' => $translation['lede'],
        'quick_answer' => $translation['quick_answer'],
        'eyebrow' => $copy['topic_labels'][$topic] ?? $copy['journal'],
        'hero_image' => $source['hero_image'],
        'hero_alt' => $translation['hero_alt'],
        'hero_caption' => $translation['hero_caption'],
        'date_published' => '2026-12-13',
        'date_modified' => '2026-12-13',
        'date_display' => [
            'en' => '13 December 2026',
            'ja' => '2026年12月13日',
            'ko' => '2026년 12월 13일',
            'th' => '13 ธันวาคม 2026',
        ][$locale],
        'meta_note' => $copy['meta_note'],
        'search_aliases' => $translation['search_aliases'] ?? '',
        'toc' => $toc,
        'sections' => $sections,
        'sources' => $sources,
        'related' => $related,
        'related_eyebrow' => $copy['journal'],
        'related_title' => $copy['related'],
        'related_intro' => '',
        'cta_eyebrow' => $copy['journal'],
        'cta_title' => $copy['plan'],
        'cta_text' => '',
        'cta_primary_label' => $copy['contact'],
        'cta_primary_href' => 'contact.php',
        'cta_secondary_label' => $copy[$relevantService],
        'cta_secondary_href' => $services[$relevantService],
    ];
    if ($locale !== 'en') $edition['translation_of'] = $sourceSlug;
    return $edition;
};

$journalLocales = gj_journal_locales();
$localizedGuides = [];
foreach ($journalLocales as $locale => $copy) {
    if ($locale === 'en') continue;
    $editionPath = __DIR__ . '/' . $locale . '.php';
    if (!is_file($editionPath)) continue;
    foreach (require $editionPath as $sourceSlug => $translation) {
        $source = $editorialGuides[$sourceSlug] ?? null;
        if (!is_array($source) || ($source['status'] ?? 'live') !== 'live') continue;
        $edition = $buildEdition($sourceSlug, $source, $locale, $copy, $translation);
        $localizedGuides[$edition['slug']] = $edition;
    }
}

$expansionDirectory = dirname(__DIR__) . '/editorial-expansion';
$credits = require $expansionDirectory . '/photo-credits.php';
foreach (['region', 'cities', 'heritage'] as $group) {
    $groupPath = $expansionDirectory . '/' . $group . '.php';
    if (!is_file($groupPath)) continue;
    foreach (require $groupPath as $sourceSlug => $source) {
        $source['hero_credit'] = $credits[$source['hero_image']] ?? null;
        foreach ($journalLocales as $locale => $copy) {
            $edition = $buildEdition($sourceSlug, $source, $locale, $copy, $source['editions'][$locale]);
            if (isset($localizedGuides[$edition['slug']])) {
                throw new RuntimeException('Duplicate expanded Journal edition: ' . $edition['slug']);
            }
            $localizedGuides[$edition['slug']] = $edition;
        }
    }
}
return $localizedGuides;
