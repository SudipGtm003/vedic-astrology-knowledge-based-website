<?php

declare(strict_types=1);

require_once __DIR__ . '/config/includes/auth.php';
require_once __DIR__ . '/config/includes/lang.php';

require_login();

$base   = base_path();
$userId = (int) current_user_id();

// Delete note (POST) - ownership checked
if (is_post() && post('action') === 'delete') {
    require_csrf();
    $noteId = post_int('note_id');

    $note = fetch_one('SELECT id FROM notes WHERE id = :id AND user_id = :uid', [':id' => $noteId, ':uid' => $userId]);
    if ($note === null) {
        flash('error', bilingual_value('नोट भेटिएन।', 'Note not found.'));
        redirect($base . 'notes.php');
    }

    execute('DELETE FROM notes WHERE id = :id AND user_id = :uid', [':id' => $noteId, ':uid' => $userId]);
    flash('success', bilingual_value('नोट हटाइयो।', 'Note deleted.'));
    redirect($base . 'notes.php');
}

// View single note (separate UI state)
$viewId = (int) (get('id') !== '' ? get('id') : 0);
$viewNote = null;
if ($viewId > 0) {
    $viewNote = fetch_one(
        'SELECT id, title, content FROM notes WHERE id = :id AND user_id = :uid',
        [':id' => $viewId, ':uid' => $userId]
    );
    if ($viewNote === null) {
        flash('error', bilingual_value('नोट भेटिएन।', 'Note not found.'));
        redirect($base . 'notes.php');
    }
}

// List notes (only for list state)
$notes = [];
if ($viewNote === null) {
    $notes = fetch_all(
        'SELECT id, title, content FROM notes WHERE user_id = :uid ORDER BY updated_at DESC, id DESC',
        [':uid' => $userId]
    );
}

$pageTitle = bilingual_value('मेरो नोटहरू', 'My Notes');
require __DIR__ . '/config/includes/header.php';
?>

<?php if ($viewNote !== null): ?>
  <!-- View state -->
  <div class="page-head">
    <div class="breadcrumb">
      <a href="<?= e($base) ?>views/learn.php"><?= e(bilingual_value('गृह', 'Home')) ?></a> /
      <a href="<?= e($base) ?>notes.php"><?= e(bilingual_value('मेरो नोटहरू', 'My Notes')) ?></a> /
      <?= e($viewNote['title']) ?>
    </div>
    <h1><?= e($viewNote['title']) ?></h1>
  </div>

  <div class="card">
    <div class="note-content"><?= nl2br(e((string) $viewNote['content'])) ?></div>

    <div class="mt-1 note-actions">
      <a class="btn btn-primary btn-sm" href="<?= e($base) ?>note-form.php?id=<?= e((string) $viewNote['id']) ?>"><?= e(bilingual_value('सम्पादन', 'Edit')) ?></a>
      <form method="post" action="<?= e($base) ?>notes.php" class="note-delete-form" data-confirm="<?= e(bilingual_value('के तपाईं यो नोट हटाउन चाहनुहुन्छ?', 'Are you sure you want to delete this note?')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="note_id" value="<?= e((string) $viewNote['id']) ?>">
        <button type="submit" class="btn btn-ghost btn-sm"><?= e(bilingual_value('हटाउनुहोस्', 'Delete')) ?></button>
      </form>
      <a class="btn btn-ghost btn-sm" href="<?= e($base) ?>notes.php"><?= e(bilingual_value('सूचीमा फर्किनुहोस्', 'Back to List')) ?></a>
    </div>
  </div>

<?php else: ?>
  <!-- List state -->
  <div class="notes-top">
    <div>
      <h1 class="notes-title"><?= e(bilingual_value('मेरो नोटहरू', 'My Notes')) ?></h1>
      <p class="muted notes-subtitle"><?= e(bilingual_value('आफ्नो अध्ययन नोट सुरक्षित राख्नुहोस्।', 'Save your study notes.')) ?></p>
    </div>
    <a class="btn btn-primary" href="<?= e($base) ?>note-form.php"><?= e(bilingual_value('नयाँ नोट', 'New Note')) ?></a>
  </div>

  <?php if ($notes === []): ?>
    <div class="card">
      <p class="muted"><?= e(bilingual_value('तपाईंले अहिलेसम्म कुनै नोट बनाउनुभएको छैन।', 'You have not created any notes yet.')) ?></p>
    </div>
  <?php else: ?>
    <div class="grid grid-3 notes-grid">
      <?php foreach ($notes as $note): ?>
        <?php
          $preview = trim((string) $note['content']);
        ?>
        <div class="card note-card">
          <h3 class="card-title"><?= e($note['title']) ?></h3>
          <p class="muted note-preview"><?= e($preview) ?></p>
          <div class="note-actions">
            <a class="btn btn-primary btn-sm" href="<?= e($base) ?>notes.php?id=<?= e((string) $note['id']) ?>"><?= e(bilingual_value('हेर्नुहोस्', 'View')) ?></a>
            <a class="btn btn-ghost btn-sm" href="<?= e($base) ?>note-form.php?id=<?= e((string) $note['id']) ?>"><?= e(bilingual_value('सम्पादन', 'Edit')) ?></a>
            <form method="post" action="<?= e($base) ?>notes.php" class="note-delete-form" data-confirm="<?= e(bilingual_value('के तपाईं यो नोट हटाउन चाहनुहुन्छ?', 'Are you sure you want to delete this note?')) ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="note_id" value="<?= e((string) $note['id']) ?>">
              <button type="submit" class="btn btn-ghost btn-sm"><?= e(bilingual_value('हटाउनुहोस्', 'Delete')) ?></button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

<?php endif; ?>

<?php require __DIR__ . '/config/includes/footer.php'; ?>
