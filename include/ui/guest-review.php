<?php
$guestReviews = [
    'home' => 'David found the staff accommodating and said the haveli felt like home.',
    'rooms' => 'Sarah liked her room’s historic textiles and the window seat overlooking the Fort.',
];
$guestReview = $guestReviews[$guestReviewPlacement];
?>
<aside class="guest-review" aria-label="Guest review">
  <p><?= htmlspecialchars($guestReview, ENT_QUOTES, 'UTF-8') ?></p>
  <p class="guest-review-sources">
    <a href="https://www.booking.com/hotel/in/garh-jaisal-haveli.html#tab-reviews" target="_blank" rel="noopener">Verified guest review on Booking.com</a>
    <a href="<?= htmlspecialchars($siteConfig['hotel_tripadvisor_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Read guest reviews on Tripadvisor</a>
  </p>
</aside>
