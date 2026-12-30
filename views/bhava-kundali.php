<?php
// Reusable Bhava Kundali chart. Expects: $listing (bhava topic rows), $base.
$byOrder = [];
$i = 0;
foreach (($listing ?? []) as $t) {
    $i++;
    $order = isset($t['sort_order']) ? (int) $t['sort_order'] : $i;
    if ($order < 1 || $order > 12) $order = $i;
    $byOrder[$order] = $t;
}

$bhavaHref = static function (int $order) use ($byOrder): string {
    $slug = isset($byOrder[$order]) ? (string) $byOrder[$order]['slug'] : '';
    return '?slug=' . rawurlencode($slug);
};

$bhavaName = static function (int $order) use ($byOrder): string {
    $labels = [
        1 => ['np' => 'लग्न भाव',  'en' => 'Lagna'],
        2 => ['np' => 'धन भाव',   'en' => 'Dhana'],
        3 => ['np' => 'सहज भाव',  'en' => 'Sahaja'],
        4 => ['np' => 'सुख भाव',  'en' => 'Sukha'],
        5 => ['np' => 'पुत्र भाव', 'en' => 'Putra'],
        6 => ['np' => 'रिपु भाव',  'en' => 'Ripu'],
        7 => ['np' => 'जाया भाव',  'en' => 'Jaya'],
        8 => ['np' => 'रन्ध्र भाव','en' => 'Randhra'],
        9 => ['np' => 'धर्म भाव',  'en' => 'Dharma'],
        10 => ['np' => 'कर्म भाव', 'en' => 'Karma'],
        11 => ['np' => 'लाभ भाव', 'en' => 'Labha'],
        12 => ['np' => 'व्यय भाव', 'en' => 'Vyaya'],
    ];
    $label = $labels[$order] ?? ['np' => '', 'en' => ''];
    return bilingual_value($label['np'], $label['en']);
};

$nums = [1=>'१',2=>'२',3=>'३',4=>'४',5=>'५',6=>'६',7=>'७',8=>'८',9=>'९',10=>'१०',11=>'११',12=>'१२'];
?>
<style>
    .kundali {
        width: 100%;
        max-width: 600px;
        margin: 20px auto;
    }
    .kundali svg {
        width: 100%;
        height: auto;
        display: block;
        background: #fffdf5;
    }
    .bhava {
        fill: #fffdf5;
        stroke: #b47b24;
        stroke-width: 1.5;
        cursor: pointer;
        transition: fill 0.2s;
    }
    .bhava-link:hover .bhava,
    .bhava-link:focus .bhava,
    .bhava-link:focus-visible .bhava {
        fill: #ffe4ac;
    }
    .bhava-link:focus { outline: none; }
    .bhava-link:focus-visible polygon {
        stroke: #7a4a10;
        stroke-width: 2.5;
    }
    .bhava-number {
        font-size: 22px;
        font-weight: bold;
        fill: #a52a2a;
        text-anchor: middle;
        pointer-events: none;
        font-family: inherit;
    }
    .bhava-name {
        font-size: 20px;
        font-weight: 500;
        fill: #342516;
        text-anchor: middle;
        pointer-events: none;
        font-family: inherit;
    }
    .om-symbol {
        fill: #d99b15;
        font-size: 40px;
        text-anchor: middle;
        pointer-events: none;
        font-family: inherit;
    }
</style>

<div class="kundali">
<svg viewBox="0 0 600 600"
     xmlns="http://www.w3.org/2000/svg"
     role="group"
     aria-label="<?= e(bilingual_value('द्वादश भाव कुण्डली', 'Twelve Bhava Kundali')) ?>">

    <!-- १ - लग्न भाव -->
    <a href="<?= e($bhavaHref(1)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(1)) ?>">
        <polygon class="bhava" points="300,0 450,150 300,300 150,150"/>
        <text x="300" y="140" class="bhava-number"><?= e($nums[1]) ?></text>
        <text x="300" y="170" class="bhava-name"><?= e($bhavaName(1)) ?></text>
    </a>

    <!-- २ - धन भाव -->
    <a href="<?= e($bhavaHref(2)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(2)) ?>">
        <polygon class="bhava" points="0,0 300,0 150,150"/>
        <text x="150" y="42" class="bhava-number"><?= e($nums[2]) ?></text>
        <text x="150" y="72" class="bhava-name"><?= e($bhavaName(2)) ?></text>
    </a>

    <!-- ३ - सहज भाव -->
    <a href="<?= e($bhavaHref(3)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(3)) ?>">
        <polygon class="bhava" points="0,0 150,150 0,300"/>
        <text x="60" y="140" class="bhava-number"><?= e($nums[3]) ?></text>
        <text x="60" y="170" class="bhava-name"><?= e($bhavaName(3)) ?></text>
    </a>

    <!-- ४ - सुख भाव -->
    <a href="<?= e($bhavaHref(4)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(4)) ?>">
        <polygon class="bhava" points="0,300 150,150 300,300 150,450"/>
        <text x="150" y="290" class="bhava-number"><?= e($nums[4]) ?></text>
        <text x="150" y="320" class="bhava-name"><?= e($bhavaName(4)) ?></text>
    </a>

    <!-- ५ - पुत्र भाव -->
    <a href="<?= e($bhavaHref(5)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(5)) ?>">
        <polygon class="bhava" points="0,300 150,450 0,600"/>
        <text x="60" y="440" class="bhava-number"><?= e($nums[5]) ?></text>
        <text x="60" y="470" class="bhava-name"><?= e($bhavaName(5)) ?></text>
    </a>

    <!-- ६ - रिपु भाव -->
    <a href="<?= e($bhavaHref(6)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(6)) ?>">
        <polygon class="bhava" points="0,600 150,450 300,600"/>
        <text x="150" y="542" class="bhava-number"><?= e($nums[6]) ?></text>
        <text x="150" y="572" class="bhava-name"><?= e($bhavaName(6)) ?></text>
    </a>

    <!-- ७ - जाया भाव -->
    <a href="<?= e($bhavaHref(7)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(7)) ?>">
        <polygon class="bhava" points="150,450 300,300 450,450 300,600"/>
        <text x="300" y="440" class="bhava-number"><?= e($nums[7]) ?></text>
        <text x="300" y="470" class="bhava-name"><?= e($bhavaName(7)) ?></text>
    </a>

    <!-- ८ - रन्ध्र भाव -->
    <a href="<?= e($bhavaHref(8)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(8)) ?>">
        <polygon class="bhava" points="300,600 450,450 600,600"/>
        <text x="450" y="542" class="bhava-number"><?= e($nums[8]) ?></text>
        <text x="450" y="572" class="bhava-name"><?= e($bhavaName(8)) ?></text>
    </a>

    <!-- ९ - धर्म भाव -->
    <a href="<?= e($bhavaHref(9)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(9)) ?>">
        <polygon class="bhava" points="600,300 450,450 600,600"/>
        <text x="540" y="440" class="bhava-number"><?= e($nums[9]) ?></text>
        <text x="540" y="470" class="bhava-name"><?= e($bhavaName(9)) ?></text>
    </a>

    <!-- १० - कर्म भाव -->
    <a href="<?= e($bhavaHref(10)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(10)) ?>">
        <polygon class="bhava" points="300,300 450,150 600,300 450,450"/>
        <text x="450" y="290" class="bhava-number"><?= e($nums[10]) ?></text>
        <text x="450" y="320" class="bhava-name"><?= e($bhavaName(10)) ?></text>
    </a>

    <!-- ११ - लाभ भाव -->
    <a href="<?= e($bhavaHref(11)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(11)) ?>">
        <polygon class="bhava" points="600,0 450,150 600,300"/>
        <text x="540" y="140" class="bhava-number"><?= e($nums[11]) ?></text>
        <text x="540" y="170" class="bhava-name"><?= e($bhavaName(11)) ?></text>
    </a>

    <!-- १२ - व्यय भाव -->
    <a href="<?= e($bhavaHref(12)) ?>" class="bhava-link" aria-label="<?= e($bhavaName(12)) ?>">
        <polygon class="bhava" points="300,0 600,0 450,150"/>
        <text x="450" y="42" class="bhava-number"><?= e($nums[12]) ?></text>
        <text x="450" y="72" class="bhava-name"><?= e($bhavaName(12)) ?></text>
    </a>

    <!-- बाहिरी Border -->
    <rect x="2" y="2" width="596" height="596"
          fill="none" stroke="#b47b24" stroke-width="4" pointer-events="none"/>

    <!-- भित्री Diamond -->
    <polygon points="300,2 598,300 300,598 2,300"
             fill="none" stroke="#b47b24" stroke-width="3" pointer-events="none"/>

    <!-- बीचको ॐ -->
    <circle cx="300" cy="300" r="34"
            fill="#fffdf5" stroke="#e5b12c" stroke-width="3" pointer-events="none"/>
    <text x="300" y="314" class="om-symbol">ॐ</text>

</svg>
</div>

