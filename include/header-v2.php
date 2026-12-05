<?php
require_once __DIR__ . '/image-metadata.php';

$siteConfig = require __DIR__ . '/site-config.php';
$bookingUrl = $bookingUrl ?? $siteConfig['booking_url'];
$hotelPhone = $hotelPhone ?? $siteConfig['hotel_phone'];
$hotelPhoneDisplay = $hotelPhoneDisplay ?? $siteConfig['hotel_phone_display'];
$whatsappUrl = $whatsappUrl ?? $siteConfig['whatsapp_url'];
$activePage = $activePage ?? '';
$navData = require __DIR__ . '/nav-data.php';
$currentFile = basename((string) parse_url((string) ($_SERVER['SCRIPT_NAME'] ?? ''), PHP_URL_PATH));
$e = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>

<a class="skip-link" href="#main-content">Skip to main content</a>

<header class="site-header"<?= !empty($isJapanese) ? ' lang="en"' : '' ?>>
  <div class="nav-wrap">
    <div class="site-shell nav-inner">

      <a class="brand" href="/" aria-label="Garh Jaisal Haveli home">
        <img
          src="img/jaisalmerlogo.png"
          alt="Garh Jaisal Haveli"
          width="42"
          height="42"
         decoding="async">
        <span class="brand-copy">
          <strong>Garh Jaisal Haveli</strong>
          <small>Jaisalmer Fort</small>
        </span>
      </a>

      <button
        class="nav-toggle"
        type="button"
        aria-expanded="false"
        aria-controls="main-nav"
        aria-label="Open navigation"
      >
        <span></span>
        <span></span>
        <span></span>
      </button>

      <nav id="main-nav" class="main-nav" aria-label="Primary navigation">
        <a class="nav-link nav-home-mobile<?= $activePage === 'home' ? ' is-active' : '' ?>" href="/"<?= $currentFile === 'index.php' ? ' aria-current="page"' : '' ?>>Home</a>
<?php foreach (['main', 'utilities'] as $navGroup): ?>
        <div class="nav-link-group nav-link-group--<?= $e($navGroup) ?>">
<?php foreach ($navData[$navGroup] as $navItem):
    $isActive = in_array($activePage, $navItem['active'], true);
?>
          <a class="nav-link<?= $isActive ? ' is-active' : '' ?>" href="<?= $e($navItem['url']) ?>"<?= $currentFile === $navItem['url'] ? ' aria-current="page"' : '' ?>><?= $e($navItem['label']) ?></a>
<?php endforeach; ?>
        </div>
<?php endforeach; ?>
      </nav>
      <a
        class="nav-book"
        href="<?= $e($bookingUrl) ?>"
        target="_blank"
        rel="noopener"
        data-cta-id="booking-header"
        data-cta-location="header-desktop"
      >
        Check dates &amp; rates
      </a>
    </div>
  </div>
</header>

<?php if ($activePage !== 'contact'): ?>
<nav class="contact-dock" aria-label="Contact Garh Jaisal">
  <a
    class="contact-dock-item"
    href="tel:<?= htmlspecialchars($hotelPhone, ENT_QUOTES, 'UTF-8') ?>"
    aria-label="Call Garh Jaisal at <?= htmlspecialchars($hotelPhoneDisplay, ENT_QUOTES, 'UTF-8') ?>"
    data-cta-id="call-floating-dock"
    data-cta-location="floating-contact-dock"
  >
    <span class="contact-icon" aria-hidden="true">☎</span>
    <span>Call</span>
  </a>

  <a
    class="contact-dock-item whatsapp"
    href="<?= htmlspecialchars($whatsappUrl, ENT_QUOTES, 'UTF-8') ?>"
    target="_blank"
    rel="noopener"
    aria-label="WhatsApp Garh Jaisal"
  >
    <img src="img/whatsapp.png" alt="" width="22" height="22" decoding="async">
    <span>WhatsApp</span>
  </a>

  <a class="contact-dock-item quick-enquiry-trigger" href="contact.php#contact-form" data-quick-enquiry-trigger>
    <span>Enquire</span>
  </a>
</nav>

<nav class="mobile-cta" aria-label="Quick contact actions">
  <a href="tel:<?= htmlspecialchars($hotelPhone, ENT_QUOTES, 'UTF-8') ?>" class="mobile-cta-contact" data-cta-id="call-mobile-sticky" data-cta-location="mobile-sticky-bar">Call</a>
  <a href="<?= htmlspecialchars($whatsappUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="mobile-cta-whatsapp" data-cta-id="whatsapp-mobile-sticky" data-cta-location="mobile-sticky-bar">WhatsApp</a>
  <a class="quick-enquiry-trigger" href="contact.php#contact-form" data-quick-enquiry-trigger>Enquire</a>
  <a href="<?= htmlspecialchars($bookingUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="mobile-cta-book" data-cta-id="booking-mobile-sticky" data-cta-location="mobile-sticky-bar">Book a room</a>
</nav>
<?php endif; ?>
