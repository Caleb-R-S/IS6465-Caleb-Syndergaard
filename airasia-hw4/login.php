<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/validation.php';
if (!empty($_SESSION['userId'])) { header('Location: card-list.php'); exit; }
$pageTitle = 'Login'; require __DIR__ . '/includes/header.php';
?>
<main class="page-shell form-shell"><h1>Login</h1>
<?php if (isset($_GET['error'])): ?><p class="error-message" role="alert">Invalid username or password.</p><?php endif; ?>
<form class="editor-form" method="post" action="authenticate.php"><?= csrfField(); ?>
<div class="form-field"><label for="username">Username</label><input id="username" name="username" required autocomplete="username"></div>
<div class="form-field"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
<button class="button button-primary" type="submit">Login</button></form></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
