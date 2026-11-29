<?php
require_once __DIR__.'/includes/auth.php'; requireLogin(); require_once __DIR__.'/includes/validation.php';
$confirmation=$_SESSION['redemption_confirmation'] ?? null; unset($_SESSION['redemption_confirmation']);
$pageTitle='Redemption Confirmation'; require __DIR__.'/includes/header.php'; ?>
<main class="page-shell"><h1>Redemption Confirmation</h1><?php if ($confirmation): ?><p>Redeemed: <?= e($confirmation['name']); ?></p><p>Updated balance: <?= number_format($confirmation['balance']); ?> points</p><?php else: ?><p>No recent redemption to display.</p><?php endif; ?><a class="button button-primary" href="redeem.php">Return to Gift Cards</a></main><?php require __DIR__.'/includes/footer.php'; ?>
