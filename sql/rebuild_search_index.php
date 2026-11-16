<?php

declare(strict_types=1);

// Rebuild the derived search_index table from the live content.
//
// CLI only - there is deliberately no web entry point: this script
// TRUNCATEs search_index first, so it must never run over HTTP.
// Called automatically by sql/install.bat; run manually with:
//
//     php sql/rebuild_search_index.php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/includes/auth.php';
require_once __DIR__ . '/../config/includes/search.php';

$count = rebuild_search_index();

echo "search_index rebuilt: {$count} rows\n";
