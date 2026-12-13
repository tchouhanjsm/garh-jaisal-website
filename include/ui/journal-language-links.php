<?php if (count($languagePaths) > 1): ?>
  <nav class="journal-language-links" aria-label="<?= htmlspecialchars($localeCopy['languages'], ENT_QUOTES, 'UTF-8') ?>">
    <?php foreach ($journalLocales as $language => $copy): ?>
      <?php if (isset($languagePaths[$language])): ?>
        <a lang="<?= $language ?>" hreflang="<?= $language ?>" href="<?= htmlspecialchars($languagePaths[$language], ENT_QUOTES, 'UTF-8') ?>"<?= $guideLanguage === $language ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($copy['name'], ENT_QUOTES, 'UTF-8') ?></a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
<?php endif; ?>
