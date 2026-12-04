<?php
/**
 * Contextual conversion checkpoint after the itinerary and inclusion details.
 * Uses the same enquiry destination as the experience hero.
 */
if (
    !isset($experience, $experienceContactUrl, $experienceContactLabel)
    || !is_array($experience)
    || ($experience['status'] ?? 'live') !== 'live'
) {
    return;
}
?>
<section class="section experience-conversion-checkpoint" data-experience-conversion-checkpoint data-story-reveal aria-labelledby="experience-conversion-checkpoint-title">
  <div class="site-shell">
    <div class="experience-conversion-checkpoint-panel">
      <div class="experience-conversion-checkpoint-copy">
        <p class="eyebrow">Your next step</p>
        <h2 id="experience-conversion-checkpoint-title">Ready to plan this experience?</h2>
        <p>Ask us to confirm current availability, route, timings and exact inclusions for your travel date. An enquiry is not a confirmed booking.</p>
      </div>
      <div class="actions experience-conversion-checkpoint-actions">
        <a class="button button-primary experience-conversion-contact" href="<?= htmlspecialchars($experienceContactUrl, ENT_QUOTES, 'UTF-8') ?>" <?= !empty($isWhatsAppCityTour) ? 'target="_blank" rel="noopener"' : '' ?>><?= htmlspecialchars($experienceContactLabel, ENT_QUOTES, 'UTF-8') ?></a>
      </div>
    </div>
  </div>
</section>
