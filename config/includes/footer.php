<?php

$standalone = !function_exists('base_path');

if ($standalone) {
    require_once __DIR__ . '/auth.php';
    require_once __DIR__ . '/lang.php';
}

$base = $base ?? base_path();

// फुटर सिर्फ home page (views/learn.php) मा मात्र देखाउने
$hideFooter = !empty($hideFooter) || (!$standalone && basename($_SERVER['PHP_SELF'] ?? '') !== 'learn.php');

$footerTopics = [
    ['bhava', 'भाव', 'Bhava'],
    ['rashi', 'राशि', 'Rashi'],
    ['graha', 'ग्रह', 'Graha'],
    ['nakshatra', 'नक्षत्र', 'Nakshatra'],
];

$footerLearn = [
    ['views/guide.php', 'सिकाइ मार्ग', 'Learning Guide'],
    ['views/learn.php', 'पाठ्यक्रम', 'Courses'],
    ['views/mantras.php', 'मन्त्र संग्रह', 'Mantra Collection'],
    ['views/combo.php', 'संयोजन विश्लेषण', 'Combination Analysis'],
    ['views/references.php', 'सन्दर्भ', 'References'],
    ['views/topic.php?category=panchanga', 'पञ्चाङ्ग परिचय', 'Panchanga Overview'],
];
?>

<?php if ($standalone): ?>
<!DOCTYPE html>
<html lang="<?= current_lang() === 'en' ? 'en' : 'ne' ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e(bilingual_value('फुटर पूर्वावलोकन', 'Footer preview')) ?> — <?= e(SITE_NAME) ?></title>
<link rel="stylesheet" href="<?= e($base) ?>public/css/main.css?v=<?= e(css_version()) ?>">
</head>
<body data-lang="<?= e(current_lang()) ?>">
<main class="container page-body">
  <p class="muted">
    <?= e(bilingual_value(
        'यो फुटरको मात्र पूर्वावलोकन हो — मुख्य साइट views/learn.php बाट खोल्नुहोस्।',
        'This is a footer-only preview — open the main site from views/learn.php.'
    )) ?>
  </p>
</main>
<?php else: ?>
</main>
<?php endif; ?>

<?php if (!$hideFooter): ?>
<footer class="site-footer">
  <div class="container footer-main">
    <a class="footer-identity" href="<?= e($base) ?>views/learn.php">
      <img class="footer-logo" src="<?= e($base) ?>public/img/ganesh.png" width="34" height="34" alt="">
      <span class="footer-identity-text">
        <strong>Learn Vedic Astrology</strong>
        <small><?= e(bilingual_value('सिकाइ • खोज • बुझाइ', 'Learn • Search • Understand')) ?></small>
      </span>
    </a>

    <nav class="footer-links" aria-label="<?= e(bilingual_value('फुटर लिंक', 'Footer links')) ?>">
      <?php foreach ($footerLearn as [$href, $np, $en]): ?>
        <a href="<?= e($base) ?><?= e($href) ?>"><?= e(bilingual_value($np, $en)) ?></a>
      <?php endforeach; ?>
    </nav>
  </div>

  <div class="container footer-bottom">
    <span>© <?= date('Y') ?> Learn Vedic Astrology | <?= e(bilingual_value('विकासकर्ता', 'Developed by')) ?> <a href="https://sudipgautam.info.np" target="_blank" rel="noopener">Sudip Gautam</a></span>
  </div>
</footer>
<?php endif; ?>

<button class="back-to-top" type="button"
        aria-label="<?= e(bilingual_value('पृष्ठको माथि जानुहोस्', 'Back to top')) ?>"
        title="<?= e(bilingual_value('माथि जानुहोस्', 'Back to top')) ?>">
  <svg viewBox="0 0 20 20" width="18" height="18" aria-hidden="true" focusable="false">
    <path d="M5 12.5 10 7.5 15 12.5" fill="none" stroke="currentColor"
          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>
</button>

<script src="<?= e($base) ?>public/js/main.js?v=<?= e((string) @filemtime(__DIR__ . '/../../public/js/main.js')) ?>"></script>
</body>
</html>
