<?php
$tripadvisorEmbed = <<<'HTML'
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="referrer" content="no-referrer"><title>Tripadvisor guest ratings</title></head><body>
<div id="TA_cdsratingsonlynarrow920" class="TA_cdsratingsonlynarrow">
<ul id="3ZMG67s" class="TA_links VnY6KE"><li id="ry825cx" class="1TI7OHx4">
<a target="_blank" rel="noopener noreferrer" href="https://www.tripadvisor.in/Hotel_Review-g297667-d633869-Reviews-Hotel_Garh_Jaisal_Haveli_Jaisalmer-Jaisalmer_Jaisalmer_District_Rajasthan.html">
<img src="https://www.tripadvisor.in/img/cdsi/img2/branding/v2/Tripadvisor_lockup_horizontal_secondary_registered-18034-2.svg" alt="Tripadvisor">
</a>
</li></ul></div>
<script async src="https://www.jscache.com/wejs?wtype=cdsratingsonlynarrow&amp;uniq=920&amp;locationId=633869&amp;lang=en_IN&amp;border=true&amp;shadow=false&amp;backgroundColor=white&amp;display_version=2" data-loadtrk onload="this.loadtrk=true"></script>
</body></html>
HTML;
?>
<section class="site-shell footer-review-award" id="guest-reviews" aria-labelledby="footer-review-heading">
  <h3 id="footer-review-heading" class="footer-title">Guest reviews &amp; recognition</h3>
  <div class="footer-review-items">
    <figure>
      <a href="img/awards/booking-traveller-review-award-2026.png">
        <img src="img/awards/booking-traveller-review-award-2026.png" alt="Booking.com Traveller Review Awards 2026 certificate awarded to Hotel Garh Jaisal Haveli" width="1280" height="900" loading="lazy" decoding="async">
      </a>
      <figcaption>Booking.com Traveller Review Awards 2026 · 9.6/10</figcaption>
    </figure>
    <div>
      <details class="footer-tripadvisor">
        <summary>See the Tripadvisor rating</summary>
        <iframe title="Tripadvisor guest ratings" loading="lazy" referrerpolicy="no-referrer" sandbox="allow-scripts allow-popups allow-popups-to-escape-sandbox" srcdoc="<?= $htmlEscape($tripadvisorEmbed) ?>"></iframe>
      </details>
      <a class="text-link" href="<?= $htmlEscape($siteConfig['hotel_tripadvisor_url']) ?>" target="_blank" rel="noopener">Read reviews on Tripadvisor <span aria-hidden="true">↗</span></a>
    </div>
  </div>
</section>
