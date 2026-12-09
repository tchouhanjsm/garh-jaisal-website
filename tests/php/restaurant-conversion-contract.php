<?php
/** Regression contract for dining hero CTA hierarchy and enquiry truthfulness. */
$root = dirname(__DIR__, 2);
$errors = [];
$read = static function ($relative) use ($root, &$errors) {
    $path = $root . '/' . $relative;
    $source = is_file($path) ? file_get_contents($path) : false;
    if (!is_string($source)) {
        $errors[] = $relative . ': file is missing or unreadable';
        return '';
    }
    return $source;
};
$restaurant = $read('restaurant.php');
$roof = $read('roof.php');
$reservation = $read('include/ui/dining-reservation.php');
$restaurantCss = $read('css/restaurant.css');
$roofCss = $read('css/restaurant.css') . $read('css/roof-dining.css');

$restaurantHeroStart = strpos($restaurant, '<section class="restaurant-hero"');
$restaurantIntroStart = strpos($restaurant, '<section class="section restaurant-intro"');
$restaurantHero = $restaurantHeroStart !== false && $restaurantIntroStart > $restaurantHeroStart
    ? substr($restaurant, $restaurantHeroStart, $restaurantIntroStart - $restaurantHeroStart)
    : '';
$roofHeroStart = strpos($roof, '<section class="restaurant-hero roof-reading-hero">');
$roofNextSection = $roofHeroStart === false ? false : strpos($roof, '<section class="section"', $roofHeroStart + 1);
$roofHero = $roofHeroStart !== false && $roofNextSection !== false
    ? substr($roof, $roofHeroStart, $roofNextSection - $roofHeroStart)
    : '';

$checks = [
    ['restaurant hero has stable table-enquiry attribution', strpos($restaurantHero, 'data-cta-id="enquiry-restaurant-table"') !== false && strpos($restaurantHero, 'data-cta-location="restaurant-hero"') !== false],
    ['restaurant avoids an extra shortlist step', strpos($restaurant, 'trip-add-button.php') === false],
    ['reservation form destination uses truthful request wording', strpos($reservation, '<p class="eyebrow eyebrow-light">Table enquiry</p>') !== false && strpos($reservation, '<h2>Request a table.</h2>') !== false],
    ['roof hero retains enquiry and menu discovery', strpos($roofHero, 'data-cta-id="enquiry-rooftop-table"') !== false && strpos($roofHero, 'href="#menu"') !== false],
    ['rooftop avoids an extra shortlist step', strpos($roof, 'trip-add-button.php') === false],
    ['restaurant actions has responsive styles and focus treatment', strpos($restaurantCss, '@media (max-width: 760px)') !== false && strpos($restaurantCss, ':focus-visible') !== false],
    ['roof actions has responsive styles and focus treatment', strpos($roofCss, '@media (max-width: 760px)') !== false && strpos($roofCss, ':focus-visible') !== false],
];
foreach ($checks as [$label, $passed]) {
    if (!$passed) $errors[] = $label;
}
if ($errors) {
    fwrite(STDERR, "FAIL dining conversion hierarchy contract:\n - " . implode("\n - ", $errors) . "\n");
    exit(1);
}
echo "PASS dining conversion hierarchy and truthful enquiry contract.\n";
