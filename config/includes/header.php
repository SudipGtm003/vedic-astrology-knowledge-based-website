<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/lang.php';

$pageTitle = $pageTitle ?? SITE_NAME;
$base      = base_path();

$flash = take_flash();

$currentFile = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$isHome      = $currentFile === 'learn.php';
$currentCat  = (string) ($_GET['category'] ?? '');
$currentSlug = (string) ($_GET['slug'] ?? '');

if ($currentCat === '' && $currentSlug !== '') {
    $resolved = fetch_column(
        'SELECT c.code FROM topics t JOIN categories c ON c.id = t.category_id WHERE t.slug = :s LIMIT 1',
        [':s' => $currentSlug]
    );
    $currentCat = $resolved !== null ? (string) $resolved : '';
}

$section = $isHome ? 'home' : ($currentFile === 'mantras.php' ? 'mantras' : '');
$bodyClass = $bodyClass ?? ($section === 'mantras' ? 'mantra-page' : '');
?>
<!DOCTYPE html>
<html lang="<?= current_lang() === 'en' ? 'en' : 'ne' ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> — <?= e(SITE_NAME) ?></title>
<meta name="description" content="<?= e(SITE_TAGLINE) ?>">
<link rel="icon" type="image/png" href="<?= e($base) ?>public/img/om.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;500;600;700&family=Noto+Serif+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="preload" href="<?= e($base) ?>public/fonts/Kalimati-Regular.ttf?v=2" as="font" type="font/ttf" crossorigin>
<link rel="stylesheet" href="<?= e($base) ?>public/css/main.css?v=<?= e(css_version()) ?>">
</head>
<body data-lang="<?= e(current_lang()) ?>"<?= $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '' ?>>

<header class="site-header">
  <div class="container header-inner">

    <a class="brand" href="<?= e($base) ?>views/learn.php">
      <img class="brand-logo" src="<?= e($base) ?>public/img/ganesh.png" width="34" height="34" alt="">
      <span class="brand-text">
        <strong>Learn Vedic Astrology</strong>
        <small>सिकाइ • खोज • बुझाइ</small>
      </span>
    </a>

    <form class="header-search" action="<?= e($base) ?>views/search.php" method="get" role="search">
      <label class="sr-only" for="nav-q"><?= e(bilingual_value('खोज', 'Search')) ?></label>
      <input id="nav-q" type="search" name="q" placeholder="<?= e(bilingual_value('विषय खोज्नुहोस्…', 'Search topics…')) ?>">
      <button type="submit" aria-label="<?= e(bilingual_value('खोज', 'Search')) ?>">
        <svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true" focusable="false">
          <circle cx="8.5" cy="8.5" r="5.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
          <line x1="12.6" y1="12.6" x2="17" y2="17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
      </button>
    </form>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav"
            aria-label="<?= e(bilingual_value('मेनु खोल्नुहोस्', 'Open menu')) ?>">
      <span></span><span></span><span></span>
    </button>

    <nav class="main-nav" id="main-nav" aria-label="<?= e(bilingual_value('मुख्य मेनु', 'Main navigation')) ?>">

      <div class="nav-item">
        <a class="nav-link<?= $section === 'home' ? ' active' : '' ?>"
           href="<?= e($base) ?>views/learn.php"<?= $section === 'home' ? ' aria-current="page"' : '' ?>>
          <?= e(bilingual_value('गृह', 'Home')) ?>
        </a>
      </div>

      <div class="nav-item">
        <a class="nav-link<?= $currentCat === 'graha' ? ' active' : '' ?>"
           href="<?= e($base) ?>views/topic.php?category=graha"<?= $currentCat === 'graha' ? ' aria-current="page"' : '' ?>>
          <?= e(bilingual_value('ग्रह', 'Graha')) ?>
        </a>
      </div>

      <div class="nav-item">
        <a class="nav-link<?= $currentCat === 'nakshatra' ? ' active' : '' ?>"
           href="<?= e($base) ?>views/topic.php?category=nakshatra"<?= $currentCat === 'nakshatra' ? ' aria-current="page"' : '' ?>>
          <?= e(bilingual_value('नक्षत्र', 'Nakshatra')) ?>
        </a>
      </div>

      <div class="nav-item">
        <a class="nav-link<?= $currentCat === 'rashi' ? ' active' : '' ?>"
           href="<?= e($base) ?>views/topic.php?category=rashi"<?= $currentCat === 'rashi' ? ' aria-current="page"' : '' ?>>
          <?= e(bilingual_value('राशि', 'Rashi')) ?>
        </a>
      </div>

      <div class="nav-item">
        <a class="nav-link<?= $section === 'mantras' ? ' active' : '' ?>"
           href="<?= e($base) ?>views/mantras.php"<?= $section === 'mantras' ? ' aria-current="page"' : '' ?>>
          <?= e(bilingual_value('मन्त्र', 'Mantras')) ?>
        </a>
      </div>

    </nav>

    <div class="header-actions">
      <?php
        $nextLang   = current_lang() === 'en' ? 'np' : 'en';
        $langParams = $_GET;
        $langParams['lang'] = $nextLang;
        $langQs   = http_build_query($langParams);
        $langHref = strtok((string) ($_SERVER['REQUEST_URI'] ?? ''), '?') . ($langQs !== '' ? '?' . $langQs : '');
        $langLabel = $nextLang === 'en' ? 'EN' : 'नेपाली';
      ?>
      <a class="btn btn-ghost lang-toggle" href="<?= e($langHref) ?>" aria-label="<?= e($nextLang === 'en' ? 'Switch to English' : 'नेपालीमा बदल्नुहोस्') ?>" title="<?= e($nextLang === 'en' ? 'English' : 'नेपाली') ?>"><?= e($langLabel) ?></a>
      <?php if (is_logged_in()): ?>
        <a class="btn btn-ghost" href="<?= e($base . home_link_for_role()) ?>"><?= e(bilingual_value('मेरो सिकाइ', 'My Learning')) ?></a>
        <a class="btn btn-ghost" href="<?= e($base) ?>profile.php"><?= e(bilingual_value('प्रोफाइल', 'Profile')) ?></a>
        <a class="btn btn-primary" href="<?= e($base) ?>logout.php"><?= e(bilingual_value('लगआउट', 'Logout')) ?></a>
      <?php else: ?>
        <a class="btn btn-primary" href="<?= e($base) ?>login.php"><?= e(bilingual_value('लगइन', 'Login')) ?></a>
      <?php endif; ?>
    </div>

  </div>
</header>

<?php if ($flash !== null): ?>
  <div class="container">
    <div class="alert alert-<?= e($flash['type']) ?>">
      <?= e($flash['message']) ?>
    </div>
  </div>
<?php endif; ?>

<main class="container page-body">
