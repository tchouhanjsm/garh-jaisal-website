<?php
/** Comparison card for a live tour. The caller supplies its record and slug. */
$tourFacts = $tourCard['at_a_glance'] ?? [];
$tourIncluded = [];
if (($tourFacts['Transport'] ?? '') === 'Jeep transport') {
    $tourIncluded[] = 'jeep transport';
}
if (($tourFacts['Camel ride'] ?? '') === 'Yes') {
    $tourIncluded[] = 'camel ride';
}
foreach (['Meals', 'Evening'] as $tourIncludedLabel) {
    $tourIncludedValue = $tourFacts[$tourIncludedLabel] ?? '';
    if (is_string($tourIncludedValue) && trim($tourIncludedValue) !== '') {
        $tourIncluded[] = lcfirst(trim($tourIncludedValue));
    }
}
if ($tourIncluded) {
    $tourFacts['Includes'] = ucfirst(implode(', ', $tourIncluded));
}

// The published itineraries describe these two returns.
$tourFacts['Return'] = $tourFacts['Return'] ?? ([
    'cultural-safari' => 'Jaisalmer the same evening',
    'swiss-tent-safari' => 'Following day',
][$tourCardSlug] ?? '');
$experienceCardItem = ['at_a_glance' => $tourFacts];
$experienceCardFactPriority = ['Starts', 'Duration', 'Guide language', 'Return', 'Includes', 'Focus', 'Format', 'Options', 'Pickup', 'Price', 'Transport'];
$experienceCardFactLimit = 3;
$tourEscape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<article class="experience-card tour-comparison-card">
  <a href="<?= $tourEscape($tourCardSlug) ?>.php">
    <img src="<?= $tourEscape($tourCard['hero_image']) ?>"
         <?= gj_image_dimension_attributes($tourCard['hero_image'], '(max-width: 760px) 100vw, (max-width: 900px) 50vw, 33vw') ?>
         alt="<?= $tourEscape($tourCard['hero_alt']) ?>" loading="lazy" decoding="async">
    <div>
      <h3><?= $tourEscape($tourCard['menu_label'] ?? $tourCard['h1']) ?></h3>
      <?php require __DIR__ . '/experience-card-facts.php'; ?>
      <span class="experience-card-detail-cta"><?= $tourEscape(!empty($tourCard['enquiry_only']) ? 'Explore enquiry options →' : ($tourCardDetailLabel ?? 'View details →')) ?></span>
    </div>
  </a>
</article>
<?php unset($experienceCardItem, $experienceCardFactPriority, $experienceCardFactLimit); ?>
