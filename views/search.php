<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/includes/auth.php';
require_once __DIR__ . '/../config/includes/lang.php';
require_once __DIR__ . '/../config/includes/search.php';

$base   = base_path();
$query  = get('q');
$results = [];

if ($query !== '') {
    $results = run_search($query);
}

$pageTitle = $query !== '' ? bilingual_value('खोज: ', 'Search: ') . $query : bilingual_value('खोज', 'Search');
require __DIR__ . '/../config/includes/header.php';
?>

<div class="page-head">
  <h1><?= e(bilingual_value('खोज', 'Search')) ?></h1>
  <p class="muted"><?= e(bilingual_value('विषय, पाठ र कुण्डली संयोजन खोज्नुहोस्।', 'Search topics, lessons, and chart combinations.')) ?></p>
</div>

<form class="search-form search-form-lg" method="get" action="<?= e($base) ?>views/search.php">
  <input type="search" name="q" value="<?= e($query) ?>" placeholder="<?= e(bilingual_value('यहाँ खोज्नुहोस्...', 'Search here...')) ?>" aria-label="<?= e(bilingual_value('खोज', 'Search')) ?>" autofocus>
  <button type="submit"><?= e(bilingual_value('खोज्नुहोस्', 'Search')) ?></button>
</form>

<?php if ($query === ''): ?>
  <div class="card">
    <p class="muted">खोज्न एउटा शब्द लेख्नुहोस्। उदाहरण: <code>शनि</code>, <code>सप्तम भाव</code>, <code>Saturn</code>, <code>नक्षत्र</code></p>
  </div>

<?php elseif ($results === []): ?>
  <div class="card">
    <p class="muted">"<?php echo e($query); ?>" <?= e(bilingual_value(' का लागि कुनै नतिजा भेटिएन।', ' — no results found.')) ?></p>
    <ul class="plain">
      <li>अर्को सानो शब्द प्रयोग गर्नुहोस्</li>
      <li><?= e(bilingual_value('नेपाली वा अंग्रेजी शब्दमा खोज्न सकिन्छ।', 'You can search in Nepali or English.')) ?></li>
      <li>संस्कृत नामले पनि खोज्न सक्छ (जस्तै: <em>Guru</em>, <em>Karma</em>)</li>
    </ul>
  </div>

<?php else: ?>
  <p class="muted"><?= count($results) ?> <?= e(bilingual_value('नतिजा भेटियो', 'results found')) ?></p>

  <div class="grid grid-2">
    <?php foreach ($results as $r): ?>
      <?php $href = $base . ltrim($r['url'], '/'); ?>
      <a class="card card-link" href="<?= e($href) ?>">
        <span class="tag"><?= e(search_label($r['entity_type'])) ?></span>
        <div class="card-title"><?= e($r['title']) ?></div>
        <div class="muted"><?= e(mb_substr((string) $r['snippet'], 0, 140)) ?>…</div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../config/includes/footer.php'; ?>
