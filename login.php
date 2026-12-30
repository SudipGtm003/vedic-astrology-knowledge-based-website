<?php

declare(strict_types=1);

require_once __DIR__ . '/config/includes/auth.php';
require_once __DIR__ . '/config/includes/lang.php';

if (is_logged_in()) {
    redirect(home_link_for_role());
}

$error = '';
$email = '';

if (is_post()) {
    require_csrf();

    $email    = post('email');
    $password = post('password');

    if ($email === '' || $password === '') {
        $error = bilingual_value('इमेल र पासवर्ड दुवै भर्नुहोस्।', 'Email and password are both required.');
    } else {
        $result = attempt_login($email, $password);

        if ($result['ok']) {
            flash('success', bilingual_value('स्वागत छ, ' . $result['user']['name'] . '!', 'Welcome, ' . $result['user']['name'] . '!'));
            redirect(home_link_for_role());
        }

        $error = $result['error'];
    }
}

$pageTitle = bilingual_value('लगइन', 'Login');
require __DIR__ . '/config/includes/header.php';
?>

<div class="auth-wrap">
  <div class="card auth-card">
    <div class="auth-head">
      <img class="auth-om" src="<?= e($base) ?>public/img/om.png" width="56" height="56" alt="">
      <h1><?= e(bilingual_value('लगइन', 'Login')) ?></h1>
      <p class="muted"><?= e(bilingual_value('आफ्नो खातामा साइन इन गर्नुहोस्।', 'Sign in to your account.')) ?></p>
    </div>

    <?php if ($error !== ''): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>
      <?= csrf_field() ?>

      <label for="email"><?= e(bilingual_value('इमेल ठेगाना', 'Email address')) ?></label>
      <input type="email" id="email" name="email" value="<?= e($email) ?>" required autocomplete="email">

      <label for="password"><?= e(bilingual_value('पासवर्ड', 'Password')) ?></label>
      <input type="password" id="password" name="password" required autocomplete="current-password">

      <button type="submit" class="btn btn-primary btn-block"><?= e(bilingual_value('साइन इन', 'Sign In')) ?></button>
    </form>

    <p class="auth-alt"><?= e(bilingual_value('पासवर्ड बिर्सनुभयो?', 'Forgot password?')) ?> <a href="forgot.php"><?= e(bilingual_value('पासवर्ड रिसेट', 'Reset password')) ?></a></p>
    <p class="auth-alt"><?= e(bilingual_value('खाता छैन?', "Don't have an account?")) ?> <a href="register.php"><?= e(bilingual_value('दर्ता गर्नुहोस्', 'Register')) ?></a></p>
  </div>
</div>

<?php require __DIR__ . '/config/includes/footer.php'; ?>
