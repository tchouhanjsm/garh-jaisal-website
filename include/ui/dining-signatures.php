<?php
$signatureDishes = [];
foreach ($menu as $dishes) {
    foreach ($dishes as $dish) {
        if (isset($dish['signature'])) {
            $signatureDishes[$dish['signature']] = $dish;
        }
    }
}
ksort($signatureDishes);
?>
<section id="signature-dishes" class="restaurant-signatures" aria-labelledby="signature-dishes-title">
  <div class="restaurant-signatures-intro">
    <h3 id="signature-dishes-title">Signature Rajasthani dishes</h3>
    <p>From desert berries and beans to Jaisalmer’s traditional sweets.</p>
    <a class="text-link" href="#full-menu">Browse the full menu <span aria-hidden="true">↓</span></a>
    <p class="restaurant-food-caption">Food images are for illustrative purposes. Actual presentation may vary.</p>
  </div>
  <ul class="restaurant-signature-list" role="list">
    <?php foreach ($signatureDishes as $dish): ?>
      <li>
        <?php if (!empty($dish['photo'])): ?>
          <img class="restaurant-signature-photo" src="<?= e($dish['photo']) ?>" <?= gj_image_dimension_attributes($dish['photo'], '(max-width: 680px) 100vw, 33vw') ?> alt="<?= e($dish['photo_alt']) ?>" loading="lazy" decoding="async">
        <?php endif; ?>
        <div>
          <h4><?= e($dish['n']) ?></h4>
          <p><?= e($dish['d']) ?></p>
          <?php $diet = $dish['diet'] ?? ''; ?>
          <?php if (isset($dietLabels[$diet])): ?>
            <?php $renderDietBadge($diet, $dish['food_label'] ?? $dietLabels[$diet]); ?>
          <?php endif; ?>
        </div>
        <span class="restaurant-price">₹<?= number_format($dish['p']) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
