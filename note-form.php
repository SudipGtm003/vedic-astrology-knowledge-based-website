<?php

declare(strict_types=1);

require_once __DIR__ . '/config/includes/auth.php';
require_once __DIR__ . '/config/includes/lang.php';

require_login();

$base   = base_path();
$userId = (int) current_user_id();
$errors = [];

$noteId = (int) (get('id') !== '' ? get('id') : 0);
$note   = null;

if ($noteId > 0) {
    $note = fetch_one(
        'SELECT id, title, content FROM notes WHERE id = :id AND user_id = :uid',
        [':id' => $noteId, ':uid' => $userId]
    );
    if ($note === null) {
        flash('error', bilingual_value('नोट भेटिएन।', 'Note not found.'));
        redirect($base . 'notes.php');
    }
}

$title   = $note ? (string) $note['title'] : '';
$content = $note ? (string) $note['content'] : '';

if (is_post()) {
    require_csrf();

    $title   = post('title');
    $content = post('content');

    if ($title === '') {
        $errors[] = bilingual_value('शीर्षक आवश्यक छ।', 'Title is required.');
    } elseif (mb_strlen($title) > 200) {
        $errors[] = bilingual_value('शीर्षक धेरै लामो भयो (अधिकतम 200)।', 'Title is too long (max 200).');
    }

    if ($content === '') {
        $errors[] = bilingual_value('नोटको सामग्री आवश्यक छ।', 'Note content is required.');
    }

    if ($errors === []) {
        if ($note !== null) {
            // Update existing note (ownership checked above)
            execute(
                'UPDATE notes SET title = :t, content = :c WHERE id = :id AND user_id = :uid',
                [':t' => $title, ':c' => $content, ':id' => (int) $note['id'], ':uid' => $userId]
            );
            flash('success', bilingual_value('नोट अपडेट भयो।', 'Note updated.'));
            redirect($base . 'notes.php');
        } else {
            execute(
                'INSERT INTO notes (user_id, title, content) VALUES (:uid, :t, :c)',
                [':uid' => $userId, ':t' => $title, ':c' => $content]
            );
            flash('success', bilingual_value('नोट सुरक्षित भयो।', 'Note saved.'));
            redirect($base . 'notes.php');
        }
    }
}

$isEdit = ($note !== null);
$pageTitle = $isEdit ? bilingual_value('नोट सम्पादन', 'Edit Note') : bilingual_value('नयाँ नोट', 'New Note');
require __DIR__ . '/config/includes/header.php';
?>

<div class="page-head">
  <div class="breadcrumb">
    <a href="<?= e($base) ?>views/learn.php"><?= e(bilingual_value('गृह', 'Home')) ?></a> /
    <a href="<?= e($base) ?>notes.php"><?= e(bilingual_value('मेरो नोटहरू', 'My Notes')) ?></a> /
    <?= e($pageTitle) ?>
  </div>
  <h1><?= e($pageTitle) ?></h1>
</div>

<div class="card">
  <?php if ($errors !== []): ?>
    <div class="alert alert-error">
      <ul>
        <?php foreach ($errors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="<?= e($base) ?>note-form.php<?= $isEdit ? '?id=' . e((string) $note['id']) : '' ?>" novalidate>
    <?= csrf_field() ?>

    <label for="title"><?= e(bilingual_value('शीर्षक', 'Title')) ?></label>
    <input type="text" id="title" name="title" value="<?= e($title) ?>" required maxlength="200">

    <label for="content"><?= e(bilingual_value('नोट', 'Note content')) ?></label>
    <textarea id="content" name="content" rows="10" required style="width:100%;"><?= e($content) ?></textarea>

    <p class="mt-1">
      <button type="submit" class="btn btn-primary"><?= e($isEdit ? bilingual_value('अपडेट गर्नुहोस्', 'Update') : bilingual_value('सुरक्षित गर्नुहोस्', 'Save')) ?></button>
      <a class="btn btn-ghost" href="<?= e($base) ?>notes.php"><?= e(bilingual_value('रद्द गर्नुहोस्', 'Cancel')) ?></a>
    </p>
  </form>
</div>

<?php require __DIR__ . '/config/includes/footer.php'; ?>
