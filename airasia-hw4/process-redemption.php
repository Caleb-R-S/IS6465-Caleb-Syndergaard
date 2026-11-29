<?php
require_once __DIR__.'/includes/auth.php'; requireRole('Customer'); require_once __DIR__.'/includes/db.php'; require_once __DIR__.'/includes/validation.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: redeem.php'); exit; } verifyCsrf();
$id=validateCardId($_POST['card_id'] ?? null); if (!$id) { header('Location: redeem.php?error=invalid'); exit; }
$pdo=getDatabaseConnection();
try {
 $pdo->beginTransaction();
 $stmt=$pdo->prepare('SELECT cardId,cardName,points FROM GIFTCARD WHERE cardId=?'); $stmt->execute([$id]); $card=$stmt->fetch();
 $stmt=$pdo->prepare('SELECT accountId,points FROM ACCOUNT WHERE userId=?'); $stmt->execute([$_SESSION['userId']]); $account=$stmt->fetch();
 if (!$card || !$account) { $pdo->rollBack(); header('Location: redeem.php?error=invalid'); exit; }
 if ((int)$account['points'] < (int)$card['points']) { $pdo->rollBack(); header('Location: redeem.php?card_id='.$id.'&error=points'); exit; }
 $stmt=$pdo->prepare('UPDATE ACCOUNT SET points=points-? WHERE accountId=? AND points>=?'); $stmt->execute([$card['points'],$account['accountId'],$card['points']]);
 if ($stmt->rowCount() !== 1) { throw new RuntimeException('Balance changed'); }
 $stmt=$pdo->prepare('INSERT INTO REDEMPTION (date,accountId,cardId,pointsRedeemed) VALUES (?,?,?,?)'); $stmt->execute([date('Y-m-d H:i:s'),$account['accountId'],$id,$card['points']]);
 $pdo->commit(); $_SESSION['redemption_confirmation']=['name'=>$card['cardName'],'balance'=>(int)$account['points']-(int)$card['points']];
 header('Location: redemption-confirmation.php'); exit;
} catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); header('Location: redeem.php?error=failed'); exit; }
