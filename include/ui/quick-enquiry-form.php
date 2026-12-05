<?php
header('X-Robots-Tag: noindex, nofollow');
$quickTopics = require dirname(__DIR__) . '/quick-enquiry-topics.php';
$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title>Quick enquiry | Garh Jaisal Haveli</title>
  <link rel="stylesheet" href="css/quick-enquiry.css?v=<?= substr(hash_file('sha256', dirname(__DIR__, 2) . '/css/quick-enquiry.css'), 0, 12) ?>">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body class="quick-enquiry-frame">
  <script src="js/quick-enquiry.js?v=<?= substr(hash_file('sha256', dirname(__DIR__, 2) . '/js/quick-enquiry.js'), 0, 12) ?>"></script>
  <main>
    <form class="quick-enquiry-form" action="mail.php" method="post" aria-label="Quick enquiry">
      <?php if ($errorMessage !== ''): ?>
        <p class="quick-enquiry-error" role="alert"><?= $escape($errorMessage) ?></p>
      <?php endif; ?>
      <input type="hidden" name="form_variant" value="quick">
      <input type="hidden" name="csrf_token" value="<?= $escape($contactCsrf) ?>">
      <div class="quick-enquiry-trap" aria-hidden="true" inert>
        <label for="quick-website">Website</label>
        <input id="quick-website" name="website" type="text" tabindex="-1" autocomplete="off">
      </div>
      <div class="quick-enquiry-field">
        <label for="quick-name">Name</label>
        <input id="quick-name" name="name" autocomplete="name" required maxlength="80" value="<?= $escape($quickDraft['name'] ?? '') ?>">
      </div>
      <div class="quick-enquiry-field">
        <label for="quick-email">Email</label>
        <input id="quick-email" name="email" type="email" autocomplete="email" required maxlength="120" value="<?= $escape($quickDraft['email'] ?? '') ?>">
      </div>
      <div class="quick-enquiry-field">
        <label for="quick-topic">What can we help with?</label>
        <select id="quick-topic" name="quick_topic" required>
          <option value="">Choose a topic</option>
          <?php foreach ($quickTopics as $key => $label): ?>
            <option value="<?= $escape($key) ?>"<?= ($quickDraft['topic'] ?? '') === $key ? ' selected' : '' ?>><?= $escape($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="quick-enquiry-field">
        <label for="quick-message">Message</label>
        <textarea id="quick-message" name="message" rows="3" required maxlength="2000"><?= $escape($quickDraft['message'] ?? '') ?></textarea>
      </div>
      <label class="quick-enquiry-consent" for="quick-consent">
        <input id="quick-consent" type="checkbox" name="consent" value="1" required>
        <span>I agree that the hotel may use my details to reply. <a href="privacy.php" target="_blank" rel="noopener">Privacy policy</a></span>
      </label>
      <div class="g-recaptcha" data-size="compact" data-sitekey="<?= $escape($siteConfig['recaptcha_site_key']) ?>"></div>
      <button class="quick-enquiry-send" type="submit">Send enquiry</button>
      <a class="quick-enquiry-full-link" href="contact.php#contact-form" target="_top">Full contact form</a>
    </form>
  </main>
</body>
</html>
