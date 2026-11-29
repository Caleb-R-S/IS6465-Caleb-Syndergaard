<?php
require_once __DIR__.'/includes/auth.php'; requireRole('Customer'); require_once __DIR__.'/includes/db.php'; require_once __DIR__.'/includes/validation.php';
$pdo=getDatabaseConnection(); $id=validateCardId($_GET['card_id'] ?? null); $card=null;
if ($id) { $stmt=$pdo->prepare('SELECT * FROM GIFTCARD WHERE cardId=?'); $stmt->execute([$id]); $card=$stmt->fetch(); }
$cards=$pdo->query('SELECT * FROM GIFTCARD ORDER BY cardName')->fetchAll();
$pageTitle='Redeem Gift Card'; require __DIR__.'/includes/header.php'; ?>
<main class="page-shell"><h1>Redeem Gift Card</h1>
<?php if (isset($_GET['error'])): ?><p class="error-message" role="alert"><?= $_GET['error']==='points' ? 'You do not have enough points for this gift card.' : 'Redemption could not be completed. Please try again.'; ?></p><?php endif; ?>
<?php if (isset($_GET['card_id']) && !$card): ?><p>Gift card not found.</p><?php endif; ?>
<?php if ($card): ?><section class="editor-form"><h2><?= e($card['cardName']); ?></h2><p>Value: $<?= number_format((float)$card['cardValue'],2); ?></p><p>Required: <?= number_format((int)$card['points']); ?> points</p><form method="post" action="process-redemption.php"><?= csrfField(); ?><input type="hidden" name="card_id" value="<?= (int)$card['cardId']; ?>"><button class="button button-primary">Confirm Redemption</button></form></section><?php endif; ?>
<h2>Available Gift Cards</h2><ul><?php foreach($cards as $item): ?><li><a href="redeem.php?card_id=<?= (int)$item['cardId']; ?>"><?= e($item['cardName']); ?></a> — $<?= number_format((float)$item['cardValue'],2); ?> — <?= number_format((int)$item['points']); ?> points</li><?php endforeach; ?></ul></main><?php require __DIR__.'/includes/footer.php'; ?>
