<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ]);
    } catch (PDOException $e) {
        // Full reason goes to the server log (Logs tab on EthioDeploy); the
        // visitor gets a safe, actionable hint that never includes the
        // password or username.
        error_log('DB connection failed: ' . $e->getMessage());
        http_response_code(500);

        $url = getenv('DATABASE_URL');
        $url = is_string($url) ? $url : '';
        $part = $url !== '' ? parse_url($url) : false;

        if ($url === '') {
            exit('Database connection failed: DATABASE_URL is not set. '
                . 'Add a MySQL addon on the Addons tab, then redeploy. '
                . '(Details: Logs tab.)');
        }
        if (! is_array($part) || ! isset($part['host'], $part['path'])) {
            exit('Database connection failed: DATABASE_URL is set but has no host or database name. '
                . '(Details: Logs tab.)');
        }
        exit(sprintf(
            'Database connection failed: could not reach the database at %s:%s. '
            . 'Check that the MySQL addon is running and that the app was redeployed after adding it. '
            . '(Details: Logs tab.)',
            DB_HOST,
            DB_PORT
        ));
    }

    return $pdo;
}

function fetch_one(string $sql, array $params = []): ?array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();

    return $row === false ? null : $row;
}

function fetch_all(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

function fetch_column(string $sql, array $params = [], int $column = 0)
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $value = $stmt->fetchColumn($column);

    return $value === false ? null : $value;
}

function execute(string $sql, array $params = []): int
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    return $stmt->rowCount();
}

function insert_id(): int
{
    return (int) db()->lastInsertId();
}
