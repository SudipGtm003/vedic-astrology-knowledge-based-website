<?php

declare(strict_types=1);

require_once __DIR__ . '/security.php';
require_once __DIR__ . '/lang.php';
require_once __DIR__ . '/../db.php';

function attempt_login(string $email, string $password): array
{
    $user = fetch_one(
        'SELECT id, name, email, password_hash, role, is_active FROM users WHERE email = :email LIMIT 1',
        [':email' => $email]
    );

    if ($user === null || !password_verify($password, $user['password_hash'])) {
        return ['ok' => false, 'error' => bilingual_value('इमेल वा पासवर्ड मिलेन।', 'Email or password is incorrect.')];
    }

    if ((int) $user['is_active'] !== 1) {
        return ['ok' => false, 'error' => bilingual_value('यो खाता निष्क्रिय गरिएको छ।', 'This account has been deactivated.')];
    }

    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        execute('UPDATE users SET password_hash = :hash WHERE id = :id', [
            ':hash' => password_hash($password, PASSWORD_DEFAULT),
            ':id'   => $user['id'],
        ]);
    }

    session_regenerate_id(true);

    $_SESSION['user_id']    = (int) $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role']  = $user['role'];
    $_SESSION['created_at'] = time();

    log_activity((int) $user['id'], 'login');

    return ['ok' => true, 'user' => $user];
}

function attempt_register(string $name, string $email, string $phone, string $password, string $confirm): array
{
    $errors = [];

    if (mb_strlen($name) < 3) {
        $errors[] = bilingual_value('नाम कम्तीमा ३ अक्षरको हुनुपर्छ।', 'Name must be at least 3 characters.');
    }

    if (!is_valid_email($email)) {
        $errors[] = bilingual_value('मान्य इमेल ठेगाना हाल्नुहोस्।', 'Enter a valid email address.');
    } elseif (fetch_column('SELECT id FROM users WHERE email = :email', [':email' => $email]) !== null) {
        $errors[] = bilingual_value('यो इमेल पहिले नै दर्ता भइसकेको छ।', 'That email is already registered.');
    }

    if ($phone !== '' && !is_valid_phone_np($phone)) {
        $errors[] = bilingual_value('नेपाली मोबाइल नम्बर 98 बाट सुरु हुने १० अंकको हुनुपर्छ।', 'Nepali mobile number must be 10 digits starting with 98.');
    }

    if (mb_strlen($password) < PASSWORD_MIN_LEN) {
        $errors[] = bilingual_value('पासवर्ड कम्तीमा ' . PASSWORD_MIN_LEN . ' अक्षरको हुनुपर्छ।', 'Password must be at least ' . PASSWORD_MIN_LEN . ' characters.');
    } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        $errors[] = bilingual_value('पासवर्डमा अक्षर र नम्बर दुवै हुनुपर्छ।', 'Password must contain both letters and numbers.');
    }

    if ($password !== $confirm) {
        $errors[] = bilingual_value('पासवर्ड मिलेन।', 'Passwords do not match.');
    }

    if ($errors !== []) {
        return ['ok' => false, 'errors' => $errors];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    execute(
        'INSERT INTO users (name, email, phone_np, password_hash, role) VALUES (:n, :e, :p, :h, :r)',
        [':n' => $name, ':e' => $email, ':p' => $phone !== '' ? $phone : null, ':h' => $hash, ':r' => 'student']
    );

    $userId = insert_id();
    log_activity($userId, 'register', 'users', $userId);

    return ['ok' => true, 'user_id' => $userId];
}

function attempt_logout(): void
{
    $userId = current_user_id();

    if ($userId !== null) {
        log_activity($userId, 'logout');
    }

    // Wipe every authenticated trace, then rotate the session id — the old
    // id's data file is deleted, so a stolen pre-logout cookie is useless.
    // The (now empty) session is deliberately kept alive with a fresh id: it
    // only carries the goodbye flash to the login page.  A full
    // session_destroy() + cookie expiry would delete that message before it
    // is ever displayed, and there is no auth data left in it to protect.
    $_SESSION = [];
    session_regenerate_id(true);
}

function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function is_logged_in(): bool
{
    return current_user_id() !== null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('warning', 'Please sign in to continue.');
        redirect(base_path() . 'login.php');
    }
}

/**
 * Gate a route behind one or more roles (e.g. require_role('admin')).
 * Currently no role-restricted pages exist — the helper is here so future
 * admin-only routes do not have to hand-roll the session check.
 */
function require_role(string ...$roles): void
{
    require_login();

    $role = (string) ($_SESSION['user_role'] ?? '');

    if (!in_array($role, $roles, true)) {
        http_response_code(403);
        exit('Access denied.');
    }
}

function home_link_for_role(): string
{
    return 'views/learn.php';
}
