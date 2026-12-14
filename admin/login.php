<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_common.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_check_csrf()) {
        $error = 'Your form session expired. Please refresh and try again.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$user['id'];
            $_SESSION['admin_username'] = $user['username'];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'The username or password you entered is incorrect.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Portfolio</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body class="login-page">
    <div class="login-starfield" aria-hidden="true">
        <span class="login-star"></span>
        <span class="login-star"></span>
        <span class="login-star"></span>
        <span class="login-star"></span>
    </div>
    <main class="login-card">
        <div class="login-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 3.25 19 6v5.1c0 4.55-2.95 7.9-7 9.65-4.05-1.75-7-5.1-7-9.65V6l7-2.75Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                <rect x="9" y="10.5" width="6" height="5.25" rx="1.2" stroke="currentColor" stroke-width="1.5"/>
                <path d="M10.5 10.5V9a1.5 1.5 0 0 1 3 0v1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </div>
        <h1>Admin Portal</h1>
        <p class="login-intro">Sign in to manage Reece Henri A. Martinez's Portfolio</p>
        <?php if ($error !== ''): ?><div class="flash flash-error" role="alert"><?= admin_h($error) ?></div><?php endif; ?>
        <form class="login-form" method="post" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= admin_h(admin_csrf_token()) ?>">
            <label class="form-field"><span>Username</span><span class="login-input-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.25" stroke="currentColor" stroke-width="1.5"/><path d="M5.5 20v-1.25a6.5 6.5 0 0 1 13 0V20h-13Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                <input type="text" name="username" autocomplete="username" required autofocus value="<?= admin_h($_POST['username'] ?? '') ?>">
            </span></label>
            <label class="form-field"><span>Password</span><span class="login-input-wrap password-wrap">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M8 10V7.5a4 4 0 0 1 8 0V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="12" cy="15" r="1" fill="currentColor"/></svg>
                <input id="loginPassword" type="password" name="password" autocomplete="current-password" required>
                <button class="password-toggle" type="button" id="togglePassword" aria-label="Show password" aria-pressed="false">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.5"/><path class="eye-slash" d="m4 4 16 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </button>
            </span></label>
            <button class="button button-dark login-submit" type="submit">Sign In <span aria-hidden="true">↗</span></button>
        </form>
        <a class="back-link" href="../index.php">← Back to Portfolio</a>
    </main>
    <script>
        const passwordInput = document.getElementById('loginPassword');
        const toggleButton = document.getElementById('togglePassword');
        toggleButton.addEventListener('click', () => {
            const show = passwordInput.type === 'password';
            passwordInput.type = show ? 'text' : 'password';
            toggleButton.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            toggleButton.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
    </script>
</body>
</html>
