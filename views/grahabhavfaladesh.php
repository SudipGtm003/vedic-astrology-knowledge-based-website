<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/includes/auth.php';

$base = base_path();

$grahas = fetch_all('SELECT id, name_np, name_en FROM grahas ORDER BY sort_order');
$bhavas = fetch_all('SELECT id, house_number, name_np FROM bhavas ORDER BY house_number');

$pageTitle = 'ग्रह भावफल';
$section = 'grahabhav';
require __DIR__ . '/../config/includes/header.php';
?>

<div class="page-head">
  <h1>ग्रह भावफल</h1>
  <p class="muted">ग्रह र भाव छान्नुहोस् र फल हेर्नुहोस्।</p>
</div>

<div class="card">
  <form id="combo-form" class="combo-controls" data-endpoint="<?= e($base) ?>public/api/combo.php">
    <div class="field">
      <label for="graha_id">ग्रह</label>
      <select id="graha_id" name="graha_id">
        <?php foreach ($grahas as $g): ?>
          <option value="<?= e((string) $g['id']) ?>"><?= e($g['name_np']) ?> (<?= e($g['name_en']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="field">
      <label for="bhava_id">भाव</label>
      <select id="bhava_id" name="bhava_id">
        <?php foreach ($bhavas as $b): ?>
          <option value="<?= e((string) $b['id']) ?>"<?= (int) $b['id'] === 1 ? ' selected' : '' ?>>
            <?= e((string) $b['house_number']) ?>. <?= e($b['name_np']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="field">
      <button type="submit" class="btn btn-primary btn-block">हेर्नुहोस्</button>
    </div>
  </form>
</div>

<div id="combo-result" class="combo-result" aria-live="polite">
  <p class="combo-empty">ग्रह र भाव छान्नुहोस्।</p>
</div>

<?php require __DIR__ . '/../config/includes/footer.php'; ?>
