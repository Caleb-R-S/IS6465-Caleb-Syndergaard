<?php
require_once __DIR__ . '/includes/auth.php';
requireRole('Admin');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$cardId = validateCardId($_GET['card_id'] ?? null);
if ($cardId === null) {
    header('Location: card-list.php');
    exit;
}

$pdo = getDatabaseConnection();
$stmt = $pdo->prepare('SELECT cardId AS card_id, cardName AS card_name, cardType AS card_type, cardValue AS card_value, points AS points_required FROM GIFTCARD WHERE cardId = :card_id');
$stmt->execute(['card_id' => $cardId]);
$card = $stmt->fetch();

if (!$card) {
    header('Location: card-list.php');
    exit;
}

$pageTitle = 'Update Gift Card';
$currentPage = 'update';

$formData = [
    'card_name' => $card['card_name'],
    'card_type' => strtolower($card['card_type']),
    'card_value' => number_format((float) $card['card_value'], 2, '.', ''),
    'points_required' => (string) (int) $card['points_required'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $formData = [
        'card_name' => is_string($_POST['card_name'] ?? null) ? trim($_POST['card_name']) : '',
        'card_type' => is_string($_POST['card_type'] ?? null) ? trim($_POST['card_type']) : '',
        'card_value' => is_string($_POST['card_value'] ?? null) ? $_POST['card_value'] : '',
        'points_required' => is_string($_POST['points_required'] ?? null) ? $_POST['points_required'] : '',
    ];

    $result = validateGiftCardData($formData);
    $errors = $result['errors'];

    if ($errors === []) {
        $update = $pdo->prepare('UPDATE GIFTCARD SET cardName = :card_name, cardType = :card_type, cardValue = :card_value, points = :points_required WHERE cardId = :card_id');
        $update->execute([
            'card_name' => $result['data']['card_name'],
            'card_type' => $result['data']['card_type'],
            'card_value' => number_format((float) $result['data']['card_value'], 2, '.', ''),
            'points_required' => $result['data']['points_required'],
            'card_id' => $cardId,
        ]);

        header('Location: card-list.php');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<main class="page-shell form-shell">
    <p class="eyebrow">Catalog management</p>
    <h1>Update Gift Card</h1>
    <p class="intro">Edit the existing <?= e($card['card_name']); ?> details.</p>

    <?php if ($errors): ?>
        <div class="error-message" role="alert">
            <strong>Please correct the following:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="editor-form" action="card-update.php?card_id=<?= (int) $cardId; ?>" method="post">
        <?= csrfField(); ?>
        <div class="form-field">
            <label for="card-name">Card Name</label>
            <input id="card-name" name="card_name" type="text" value="<?= e($formData['card_name']); ?>" required>
        </div>
        <div class="form-field">
            <label for="card-type">Card Type</label>
            <select id="card-type" name="card_type" required>
                <option value="" <?= $formData['card_type'] === '' ? 'selected' : ''; ?>>Select a card type</option>
                <option value="retail" <?= strtolower((string) $formData['card_type']) === 'retail' ? 'selected' : ''; ?>>Retail</option>
                <option value="dining" <?= strtolower((string) $formData['card_type']) === 'dining' ? 'selected' : ''; ?>>Dining</option>
                <option value="travel" <?= strtolower((string) $formData['card_type']) === 'travel' ? 'selected' : ''; ?>>Travel</option>
                <option value="entertainment" <?= strtolower((string) $formData['card_type']) === 'entertainment' ? 'selected' : ''; ?>>Entertainment</option>
            </select>
        </div>
        <div class="form-field">
            <label for="card-value">Card Value (USD)</label>
            <input id="card-value" name="card_value" type="number" min="0.01" step="0.01" value="<?= e((string) $formData['card_value']); ?>" required>
        </div>
        <div class="form-field">
            <label for="points-required">Points Required</label>
            <input id="points-required" name="points_required" type="number" min="1" step="1" value="<?= e((string) $formData['points_required']); ?>" required>
        </div>
        <div class="button-row form-actions">
            <button class="button button-primary" type="submit">Update Gift Card</button>
            <a class="button button-secondary" href="card-details.php?card_id=<?= (int) $cardId; ?>">Cancel</a>
        </div>
    </form>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
