<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/includes/auth.php';
require_once __DIR__ . '/../config/includes/lang.php';
require_once __DIR__ . '/../config/includes/course.php';

function lesson_links(string $escaped): string
{
    // Markdown-style [text](url) → <a>. The content is already HTML-escaped
    // by e() at the call sites; only the URL scheme needs a safety check so
    // javascript:/data:/vbscript: links can never be emitted.
    return preg_replace_callback(
        '/\[([^\]]+)\]\(([^()\s]+)\)/',
        static function (array $m): string {
            $scheme = strtolower((string) parse_url($m[2], PHP_URL_SCHEME));

            if ($scheme !== '' && !in_array($scheme, ['http', 'https', 'mailto'], true)) {
                return $m[0];
            }

            return '<a href="' . $m[2] . '">' . $m[1] . '</a>';
        },
        $escaped
    ) ?? $escaped;
}

function lesson_table(array $rows): string
{
    $head = '';
    $body = '';

    foreach (array_values($rows) as $i => $row) {
        $cells = array_map('trim', explode('|', $row));

        if ($i === 0) {
            foreach ($cells as $cell) {
                $head .= '<th>' . lesson_links(e($cell)) . '</th>';
            }
            continue;
        }

        $body .= '<tr>';
        foreach ($cells as $cell) {
            $body .= '<td>' . lesson_links(e($cell)) . '</td>';
        }
        $body .= '</tr>';
    }

    return '<div class="table-wrap"><table><thead><tr>' . $head . '</tr></thead><tbody>'
        . $body . '</tbody></table></div>';
}

function lesson_body(string $text): string
{
    $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n+/', $text) ?: []));

    if ($lines === []) {
        return '<p class="muted">उपलब्ध छैन।</p>';
    }

    $groups = [];
    foreach ($lines as $line) {
        $type = str_contains($line, ' | ')
            ? 'table'
            : (str_starts_with($line, '• ') ? 'bullet' : 'text');

        if ($groups === [] || $groups[count($groups) - 1]['type'] !== $type) {
            $groups[] = ['type' => $type, 'lines' => []];
        }
        $groups[count($groups) - 1]['lines'][] = $type === 'bullet' ? substr($line, strlen('• ')) : $line;
    }

    $html = '';
    foreach ($groups as $group) {
        if ($group['type'] === 'table') {
            $html .= lesson_table($group['lines']);
            continue;
        }

        if ($group['type'] === 'bullet') {
            $html .= '<ul class="plain"><li>';
            $html .= implode('</li><li>', array_map(
                fn (string $li): string => lesson_links(e($li)),
                $group['lines']
            ));
            $html .= '</li></ul>';
            continue;
        }

        foreach ($group['lines'] as $line) {
            $numbered = preg_match('/^[0-9०-९]+\.\s/u', $line) === 1;
            $isHeading = mb_strlen($line) <= 60
                && !str_contains($line, '।')
                && !str_starts_with($line, '→')
                && ($numbered || (!str_contains($line, ':') && !str_contains($line, ' — ')));

            $html .= $isHeading
                ? '<h4>' . lesson_links(e($line)) . '</h4>'
                : '<p>' . lesson_links(e($line)) . '</p>';
        }
    }

    return $html;
}

$base = base_path();

$courseSlug = get('course');
$lessonSlug = get('lesson');
$mode       = $lessonSlug !== '' ? 'lesson' : ($courseSlug !== '' ? 'course' : 'catalog');

if (is_post()) {
    require_csrf();

    $action = post('action');

    if ($action === 'complete') {
        require_login();

        $course = course_by_slug(post('course'));
        $lesson = post_int('lesson_id');

        if ($course === null || $lesson <= 0) {
            redirect($base . 'views/learn.php');
        }

        // Ownership check: the lesson must belong to the posted course (and
        // be published) — otherwise any lesson_id could be marked complete
        // from an unrelated course page.
        $lessonRow = fetch_one(
            'SELECT slug FROM lessons WHERE id = :id AND course_id = :c AND is_published = 1',
            [':id' => $lesson, ':c' => (int) $course['id']]
        );

        if ($lessonRow === null) {
            redirect($base . 'views/learn.php?course=' . $course['slug']);
        }

        execute(
            'INSERT INTO lesson_progress (user_id, lesson_id, is_completed, completed_at)
             VALUES (:u, :l, 1, NOW())
             ON DUPLICATE KEY UPDATE is_completed = 1, completed_at = NOW()',
            [':u' => (int) current_user_id(), ':l' => $lesson]
        );

        log_activity((int) current_user_id(), 'lesson_complete', 'lessons', $lesson);

        flash('success', 'पाठ पूरा भयो।');

        redirect($base . 'views/learn.php?course=' . $course['slug'] . '&lesson=' . $lessonRow['slug']);
    }
}

$course     = course_by_slug($courseSlug);
$userId     = current_user_id();
$enrolled   = false;
$stats      = ['total' => 0, 'done' => 0, 'percent' => 0];
$lessons    = [];
$lesson     = null;

if ($course !== null) {
    // लगइन भएकालाई कोर्स खोल्दै नै स्वतः भर्ना — प्रगति ट्र्याक गर्न
    if ($userId !== null && !is_enrolled($userId, (int) $course['id'])) {
        enroll_user($userId, (int) $course['id']);
        log_activity($userId, 'enroll', 'courses', (int) $course['id']);
    }

    $enrolled = $userId !== null && is_enrolled($userId, (int) $course['id']);
    $lessons  = course_lessons((int) $course['id'], $userId);

    if ($enrolled) {
        $stats = course_stats((int) $course['id'], $userId);
    }

    if ($mode === 'lesson') {
        $lesson = lesson_by_slug((int) $course['id'], $lessonSlug);
    }
}

if ($mode !== 'catalog' && $course === null) {
    render_404(
        'पाठ्यक्रम फेला परेन',
        'तपाईंले खोजेको पाठ्यक्रम हाम्रो डाटाबेसमा छैन।',
        $base . 'views/learn.php',
        'सबै पाठ्यक्रम हेर्नुहोस्'
    );
}

if ($mode === 'lesson' && $lesson === null) {
    render_404(
        'पाठ फेला परेन',
        'तपाईंले खोजेको पाठ उपलब्ध छैन।',
        $base . 'views/learn.php?course=' . $courseSlug,
        'पाठ्यक्रममा फर्कनुहोस्'
    );
}

if ($mode === 'lesson') {
    $pageTitle = bilingual_value($lesson['title_np'], $lesson['title_en']);
} elseif ($mode === 'course') {
    $pageTitle = bilingual_value($course['title_np'], $course['title_en']);
} else {
    $pageTitle = bilingual_value('ज्योतिष सिक्नुहोस्', 'Learn Astrology');
}

if ($mode === 'catalog') {
    $bodyClass = 'home-page';
}

$allCourses = fetch_all(
    'SELECT id, slug, title_np, title_en, description
     FROM courses WHERE is_published = 1 AND slug <> \'jyotish-siknuhos\' ORDER BY id'
);

$learnCards = [
    ['कुण्डली कसरी पढ्ने', 'How to Read a Chart', 'सुरुदेखि — आधारभूत प्रक्रिया र क्रम।', 'From the beginning — basic process and order.', 'kundali-kasari-padhne'],
    ['१२ राशि', '12 Rashis', 'प्रत्येकको स्वभाव, स्वामी, र विशेषताहरू।', 'Nature, ruler, and traits of each sign.', 'rashi-parichay'],
    ['२७ नक्षत्र', '27 Nakshatras', 'चन्द्रको आकाशीय गृह — नाम, स्वामी, विषयवस्तु।', "The Moon's lunar mansions — names, lords, themes.", 'nakshatra-parichay'],
    ['९ ग्रह', '9 Grahas', 'सूर्यदेखि केतुसम्म — मनोविज्ञान र महत्त्व।', 'From Sun to Ketu — psychology and significance.', 'graha-parichay'],
    ['१२ भाव', '12 Bhavas', 'जीवनका १२ क्षेत्र — कसरी पढ्ने।', 'The 12 areas of life — how to read them.', 'bhava-parichay'],
    ['पञ्चाङ्ग', 'Panchanga', 'तिथि, नक्षत्र, योग, करण, वार।', 'Tithi, nakshatra, yoga, karana, vara.', 'panchanga-parichay'],
    ['विंशोत्तरी दशा', 'Vimshottari Dasha', '९ ग्रहीय अवधिको १२० वर्षे चक्र।', 'The 120-year cycle of 9 planetary periods.', 'vimshottari-dasha'],
    ['मुख्य योगहरू', 'Major Yogas', 'गजकेसरी, राज, धन, र अरू महत्त्वपूर्ण योग।', 'Gajakesari, Raja, Dhana, and other key yogas.', 'mukhya-yogaharu'],
    ['दृष्टि', 'Drishti (Aspects)', 'ग्रहहरू अरू भावलाई कसरी हेर्छन्।', 'How planets aspect other houses.', 'drishti'],
    ['विशेष अवधारणा', 'Special Concepts', 'उच्च, नीच, अस्त, वक्री, स्व-राशि — सबै।', 'Exaltation, debilitation, combustion, retrograde, own sign.', 'vishesh-avdharana'],
];

require __DIR__ . '/../config/includes/header.php';
?>

<?php if ($mode === 'catalog'): ?>

  <div class="home-intro">
    <h1><?= e(bilingual_value('ज्योतिष सिक्नुहोस्', 'Learn Astrology')) ?></h1>
    <p><?= e(bilingual_value('कुण्डली पढ्ने आधारभूत कुरा — राशि, ग्रह, भाव, नक्षत्रदेखि दशासम्म — सरल र क्रमबद्ध रूपमा सिक्नुहोस्।', 'Learn the basics of reading a chart — from rashi, graha, bhava and nakshatra to dasha — in a simple, structured way.')) ?></p>
  </div>

  <div class="home-block">
    <h2 class="home-heading"><?= e(bilingual_value('सिकाइका विषयहरू', 'Learning Topics')) ?></h2>
    <p class="home-subtext"><?= e(bilingual_value('एक-एक गरेर पढ्नुहोस्। हरेक विषयले कुण्डलीको एउटा महत्त्वपूर्ण भाग बुझाउँछ।', 'Read one topic at a time. Each one explains an important part of a chart.')) ?></p>

    <div class="home-grid home-grid-topics">
      <?php foreach ($learnCards as $card): ?>
        <a class="home-card" href="?course=jyotish-siknuhos&lesson=<?= e($card[4]) ?>">
          <h3 class="home-card-title"><?= e(bilingual_value($card[0], $card[1])) ?></h3>
          <p class="home-card-text"><?= e(bilingual_value($card[2], $card[3])) ?></p>
        </a>
      <?php endforeach; ?>
      <a class="home-card" href="<?= e($base) ?>views/naam-juraune.php">
        <h3 class="home-card-title"><?= e(bilingual_value('नाम जोड्ने तरिका', 'How to Match Names')) ?></h3>
        <p class="home-card-text"><?= e(bilingual_value('स्वरसिद्धान्त अनुसार नाम जोड्ने विधि — जन्म नक्षत्र, राशि र नामाक्षर तालिका सहित।', 'Name matching by sound principle — with birth nakshatra, rashi and syllable table.')) ?></p>
      </a>
    </div>
  </div>

  <div class="home-block">
    <h2 class="home-heading"><?= e(bilingual_value('पाठ्यक्रमहरू', 'Courses')) ?></h2>
    <p class="home-subtext"><?= e(bilingual_value('क्रमबद्ध पाठसहितको पाठ्यक्रम।', 'Structured courses with step-by-step lessons.')) ?></p>

    <?php if ($allCourses === []): ?>
      <p class="home-empty"><?= e(bilingual_value('अहिले कुनै पाठ्यक्रम उपलब्ध छैन।', 'No courses available right now.')) ?></p>
    <?php endif; ?>

    <div class="home-grid home-grid-courses">
      <?php foreach ($allCourses as $c): ?>
        <?php
          $cEnrolled = $userId !== null && is_enrolled($userId, (int) $c['id']);
          $cStats    = $cEnrolled ? course_stats((int) $c['id'], (int) $userId) : null;
          $isJyotishBase = ($c['slug'] === 'jyotish-mul-adhar');
          $cardHref = $isJyotishBase
              ? '?course=jyotish-mul-adhar&lesson=what-is-jyotish'
              : '?course=' . $c['slug'];
          $cardTitleNp = $isJyotishBase ? 'ज्योतिष के हो?' : $c['title_np'];
          $cardTitleEn = $isJyotishBase ? 'What is Jyotish?' : $c['title_en'];
          $cardDesc = $isJyotishBase
              ? bilingual_value('वैदिक ज्योतिषको परिचय, उद्देश्य र आधारभूत विचार।', 'Introduction, purpose, and basic ideas of Vedic astrology.')
              : (string) $c['description'];
        ?>
        <a class="home-card" href="<?= e($cardHref) ?>">
          <h3 class="home-card-title"><?= e(bilingual_value($cardTitleNp, $cardTitleEn)) ?></h3>
          <p class="home-card-text"><?= e(bilingual_value($cardDesc, null)) ?></p>
          <?php if ($cStats !== null && !$isJyotishBase): ?>
            <p class="home-card-meta"><?= (int) $cStats['done'] ?>/<?= (int) $cStats['total'] ?> <?= e(bilingual_value('पाठ पूरा', 'lessons done')) ?> — <?= (int) $cStats['percent'] ?>%</p>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

<?php else: ?>

<div class="layout">
  <aside class="sidebar">
    <h2><?= e(bilingual_value($course['title_np'], $course['title_en'])) ?></h2>

    <?php if ($enrolled): ?>
      <p class="muted mb-half"><?= (int) $stats['done'] ?>/<?= (int) $stats['total'] ?> पाठ पूरा</p>
      <div class="progress-bar"><span style="width:<?= (int) $stats['percent'] ?>%"></span></div>
    <?php endif; ?>

    <ul>
      <?php foreach ($lessons as $l): ?>
        <li data-filter-item>
          <a href="?course=<?= e($course['slug']) ?>&lesson=<?= e($l['slug']) ?>"
             class="<?= $lesson !== null && (int) $lesson['id'] === (int) $l['id'] ? 'active' : '' ?>">
            <?php if (!empty($l['is_completed'])): ?><span class="badge badge-on">✓</span> <?php endif; ?>
            <?= e(bilingual_value($l['title_np'], $l['title_en'])) ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>

    <p class="mt-1"><a href="<?= e($base) ?>views/learn.php" class="btn btn-ghost btn-sm">← <?= e(bilingual_value('सबै पाठ्यक्रम', 'All courses')) ?></a></p>
  </aside>

  <div class="content">

    <?php if ($mode === 'course'): ?>

      <div class="page-head">
        <div class="breadcrumb">
          <a href="<?= e($base) ?>views/learn.php"><?= e(bilingual_value('पाठ्यक्रम', 'Courses')) ?></a> /
          <?= e(bilingual_value($course['title_np'], $course['title_en'])) ?>
        </div>
        <h1><?= e(bilingual_value($course['title_np'], $course['title_en'])) ?></h1>
        <p class="muted"><?= count($lessons) ?> <?= e(bilingual_value('पाठ', 'lessons')) ?></p>
      </div>

      <?php if (trim((string) $course['description'])): ?>
        <div class="card mb-1">
          <?= bi_paragraphs($course['description'], false) ?>
        </div>
      <?php endif; ?>

      <div class="card">
        <h2>पाठहरू</h2>
        <div class="grid grid-2">
          <?php foreach ($lessons as $i => $l): ?>
            <a class="card card-link" href="?course=<?= e($course['slug']) ?>&lesson=<?= e($l['slug']) ?>">
              <div class="card-index"><?= $i + 1 ?></div>
              <div class="card-title card-title-sm"><?= e(bilingual_value($l['title_np'], $l['title_en'])) ?></div>
              <?php if (!empty($l['is_completed'])): ?><span class="badge badge-on">पूरा भयो</span><?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

    <?php else: ?>

      <div class="page-head">
        <div class="breadcrumb">
          <a href="<?= e($base) ?>views/learn.php"><?= e(bilingual_value('पाठ्यक्रम', 'Courses')) ?></a> /
          <a href="?course=<?= e($course['slug']) ?>"><?= e(bilingual_value($course['title_np'], $course['title_en'])) ?></a> /
          <?= e(bilingual_value($lesson['title_np'], $lesson['title_en'])) ?>
        </div>
        <h1><?= e(bilingual_value($lesson['title_np'], $lesson['title_en'])) ?></h1>
      </div>

      <div class="card mb-1">
        <?= lesson_body(bilingual_value($lesson['content_np'], $lesson['content_en'])) ?>
      </div>

      <?php
        $progress = fetch_one(
            'SELECT is_completed FROM lesson_progress WHERE user_id = :u AND lesson_id = :l',
            [':u' => (int) $userId, ':l' => (int) $lesson['id']]
        );
        $isDone   = $progress !== null && (int) $progress['is_completed'] === 1;
        $next     = next_lesson($lessons, (int) $lesson['id']);
      ?>

      <div class="card mb-1">
        <div class="actions-row">
          <?php if ($userId !== null && !$isDone): ?>
            <form method="post" action="">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="complete">
              <input type="hidden" name="course" value="<?= e($course['slug']) ?>">
              <input type="hidden" name="lesson_id" value="<?= (int) $lesson['id'] ?>">
              <button type="submit" class="btn btn-primary"><?= e(bilingual_value('पाठ पूरा भयो भन्नुहोस्', 'Mark lesson complete')) ?></button>
            </form>
          <?php elseif ($isDone): ?>
            <span class="badge badge-on"><?= e(bilingual_value('यो पाठ पूरा भयो', 'Lesson completed')) ?></span>
          <?php endif; ?>

          <?php if ($next !== null): ?>
            <a class="btn btn-ghost" href="?course=<?= e($course['slug']) ?>&lesson=<?= e($next['slug']) ?>"><?= e(bilingual_value('अर्को पाठ →', 'Next lesson →')) ?></a>
          <?php endif; ?>
        </div>
      </div>

    <?php endif; ?>

  </div>
</div>

<?php endif; ?>

<?php require __DIR__ . '/../config/includes/footer.php'; ?>
