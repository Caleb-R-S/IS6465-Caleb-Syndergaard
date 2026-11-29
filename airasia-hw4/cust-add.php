<?php
require_once __DIR__ . '/includes/auth.php'; requireRole('Admin');
require_once __DIR__ . '/includes/db.php'; require_once __DIR__ . '/includes/validation.php';
$errors = []; $values = ['userName'=>'', 'firstName'=>'', 'lastName'=>'']; $created = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 verifyCsrf();
 foreach ($values as $key => $v) { $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; if ($values[$key] === '' || strlen($values[$key]) > 100) $errors[] = "$key is required and must be at most 100 characters."; }
 $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
 if (strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) $errors[] = 'Password must be 8 to 72 characters.';
 $pdo = getDatabaseConnection(); $check = $pdo->prepare('SELECT 1 FROM USER WHERE userName = ?'); $check->execute([$values['userName']]);
 if ($check->fetch()) $errors[] = 'That username is already in use.';
 if (!$errors) {
  try { $pdo->beginTransaction(); $stmt = $pdo->prepare("INSERT INTO USER (userName,password,firstName,lastName,role) VALUES (?,?,?,?,'Customer')");
   $stmt->execute([$values['userName'],password_hash($password,PASSWORD_DEFAULT),$values['firstName'],$values['lastName']]);
   $stmt = $pdo->prepare("INSERT INTO ACCOUNT (userId,accountType,points) VALUES (?,'Rewards',0)"); $stmt->execute([$pdo->lastInsertId()]); $pdo->commit(); $created = true;
  } catch (PDOException $e) { if ($pdo->inTransaction()) $pdo->rollBack(); $errors[] = 'Could not create the customer. Check that the username is unique and try again.'; }
 }
 unset($password);
}
$pageTitle='Add Customer'; require __DIR__.'/includes/header.php';
?>
<main class="page-shell form-shell"><h1>Add Customer</h1>
<?php if ($created): ?><section class="editor-form"><h2>Customer created</h2><p><?= e($values['firstName'].' '.$values['lastName']); ?></p><p>Username: <?= e($values['userName']); ?></p><p>Starting points: 0</p><a href="cust-add.php">Add another customer</a></section>
<?php else: ?>
<?php if ($errors): ?><div class="error-message" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="editor-form" method="post"><?= csrfField(); ?>
<?php foreach (['firstName'=>'First Name','lastName'=>'Last Name','userName'=>'Username'] as $key=>$label): ?><div class="form-field"><label for="<?= e($key); ?>"><?= e($label); ?></label><input id="<?= e($key); ?>" name="<?= e($key); ?>" maxlength="100" value="<?= e($values[$key]); ?>" required></div><?php endforeach; ?>
<div class="form-field"><label for="password">Password</label><input id="password" name="password" type="password" minlength="8" maxlength="72" required autocomplete="new-password"></div><button class="button button-primary">Create Customer</button></form><?php endif; ?></main><?php require __DIR__.'/includes/footer.php'; ?>
