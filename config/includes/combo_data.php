<?php

declare(strict_types=1);

function combo_relationship(int $grahaId, int $rashiId): array
{
    $row = fetch_one(
        'SELECT rel, strength FROM combo_relations WHERE graha_id = :g AND rashi_id = :r',
        [':g' => $grahaId, ':r' => $rashiId]
    );

    if ($row !== null) {
        return ['rel' => $row['rel'], 'strength' => $row['strength']];
    }

    return ['rel' => 'सम (Neutral Sign)', 'strength' => 'सामान्य (Neutral - 55%)'];
}

/**
 * भाव + राशि + ग्रह संयोजनको आधारभूत विवरण।
 */
function combo_analysis(int $bhavaId, int $rashiId, int $grahaId, bool $retrograde): array
{
    $h = fetch_one('SELECT * FROM combo_grahas WHERE id = :id', [':id' => $grahaId])
        ?? fetch_one('SELECT * FROM combo_grahas ORDER BY id LIMIT 1');
    $m = combo_relationship($grahaId, $rashiId);

    return [
        'shloka' => $h['shloka'] ?? '',
        'shloka_translation' => $h['translation'] ?? '',
        'relationship' => $m['rel'],
        'strength' => $m['strength'],
    ];
}
