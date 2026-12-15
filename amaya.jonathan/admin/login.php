<?php

require_once __DIR__ . '/../../php/auth.php';

sopheaStartSession();

if (sopheaAdminAuthenticated()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = (string) ($_POST['password'] ?? '');
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!sopheaVerifyCsrf($token)) {
        $error = 'Your session expired. Please try again.';
    } elseif (sopheaLogin($password)) {
        header('Location: index.php');
        exit;
    } else {
        $error = 'Incorrect password. Please try again.';
    }
}

$csrfToken = sopheaCsrfToken();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="robots" content="noindex, nofollow">

    <title>SOPHEA | Administration</title>

    <link rel="stylesheet" href="/IXD608OL1FA26/amaya.jonathan/css/admin.css?v=4">
</head>

<body 

    class="sophea-login-page">

        <h1 class="brand">SOPHEA</h1>

        <p class="subtitle">Administration</p>

        <?php if ($error !== ''): ?>

            <div class="error" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="login.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="password">
                Administrator Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                required
                autofocus
                autocomplete="current-password"
            >

            <button type="submit">Sign In</button>

        </form>

        <p class="footer">Private Access · SOPHEA</p>

    </main>

</body>
</html>