<?php

declare(strict_types=1);

// ============================================================================
//  TEMPLATE ONLY — this file is never loaded by the app.
//  On shared hosting (cPanel / InfinityFree) there is no DATABASE_URL, so:
//    1. Copy this file on the HOST to  config/includes/db.local.php
//    2. Fill in the four values from the host's "MySQL Databases" table
//       (MYSQL DB NAME / MYSQL USER NAME / MYSQL PASSWORD / MYSQL HOST NAME).
//       Use the FULL database name including the prefix the panel adds,
//       e.g.  if0_43695004_vedic   — not just the suffix you typed.
//    3. Never commit db.local.php (it is gitignored) and never share its
//       password with anyone, including in chat or screenshots.
//  EthioDeploy needs none of this: its MySQL addon injects DATABASE_URL.
// ============================================================================

return [
    'host' => 'sql000.example-host.com', // MYSQL HOST NAME from the panel
    'port' => '3306',
    'name' => 'prefix_your_database',    // FULL name, prefix included
    'user' => 'prefix_accountuser',      // MYSQL USER NAME from the panel
    'pass' => 'CHANGE_ME',               // MYSQL PASSWORD from the panel
];
