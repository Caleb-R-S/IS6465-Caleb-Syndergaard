<?php
require_once __DIR__ . '/includes/auth.php';
requireRole('Admin');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$cardId = validateCardId($_GET['card_id'] ?? null);
$pageTitle = 'Delete Gift Card';
$currentPage = 'delete';

if ($cardId === null) {
    require_once __DIR__ . '/includes/header.php';
    echo '<main class="page-shell"><section class="editor-form"><p class="eyebrow">Gift card deletion</p><h1>Invalid Gift Card</h1><p class="intro">The selected Gift Card identifier is invalid or missing.</p><a class="button button-primary" href="card-list.php">Return to Gift Card List</a></section></main>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pdo = getDatabaseConnection();
$stmt = $pdo->prepare('SELECT cardId AS card_id, cardName AS card_name, cardType AS card_type, cardValue AS card_value, points AS points_required FROM GIFTCARD WHERE cardId = :card_id');
$stmt->execute(['card_id' => $cardId]);
$card = $stmt->fetch();

if (!$card) {
    require_once __DIR__ . '/includes/header.php';
    echo '<main class="page-shell"><section class="editor-form"><p class="eyebrow">Gift card deletion</p><h1>Gift Card Not Found</h1><p class="intro">The requested Gift Card could not be found.</p><a class="button button-primary" href="card-list.php">Return to Gift Card List</a></section></main>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $deleteId = validateCardId($_POST['card_id'] ?? null);
    if ($deleteId === null) {
        require_once __DIR__ . '/includes/header.php';
    echo '<main class="page-shell"><section class="editor-form"><p class="eyebrow">Gift card deletion</p><h1>Deletion failed</h1><p class="intro">The Gift Card identifier could not be validated.</p><a class="button button-primary" href="card-list.php">Return to Gift Card List</a></section></main>';
        require_once __DIR__ . '/includes/footer.php';
        exit;
    }

    $deleteStmt = $pdo->prepare('DELETE FROM GIFTCARD WHERE cardId = :card_id');
    if ($deleteId !== $cardId) { http_response_code(400); exit('Invalid card.'); }
    try { $deleteStmt->execute(['card_id' => $deleteId]); } catch (PDOException $e) { http_response_code(409); exit('This card has redemption history and cannot be deleted.'); }

    header('Location: card-list.php');
    exit;
}
require_once __DIR__ . '/includes/header.php';
?>
<main class="page-shell form-shell">
    <p class="eyebrow">Gift card deletion</p>
    <h1>Delete Gift Card</h1>
    <p class="intro">Are you sure you want to remove the following Gift Card?</p>

    <section class="editor-form">
        <dl class="detail-list">
            <div><dt>Card Name</dt><dd><?= e($card['card_name']); ?></dd></div>
            <div><dt>Card Type</dt><dd><?= e(normalizeCardType($card['card_type'])); ?></dd></div>
            <div><dt>Card Value</dt><dd>$<?= number_format((float) $card['card_value'], 2); ?></dd></div>
            <div><dt>Points Required</dt><dd><?= number_format((int) $card['points_required']); ?> points</dd></div>
        </dl>

        <form action="card-delete.php?card_id=<?= (int) $cardId; ?>" method="post">
        <?= csrfField(); ?>
            <input type="hidden" name="card_id" value="<?= (int) $cardId; ?>">
            <div class="button-row form-actions">
                <button class="button button-primary" type="submit">Confirm Delete</button>
                <a class="button button-secondary" href="card-details.php?card_id=<?= (int) $cardId; ?>">Cancel</a>
            </div>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
