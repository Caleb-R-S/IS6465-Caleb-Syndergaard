<?php
require_once __DIR__ . '/includes/auth.php'; require_once __DIR__ . '/includes/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: login.php'); exit; }
verifyCsrf();
$username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
$stmt = getDatabaseConnection()->prepare('SELECT userId, userName, password, role FROM USER WHERE userName = :username');
$stmt->execute(['username' => $username]); $user = $stmt->fetch();
if (!$user || !password_verify($password, $user['password'])) { header('Location: login.php?error=1'); exit; }
session_regenerate_id(true); $_SESSION = ['userId' => (int)$user['userId'], 'userName' => $user['userName'], 'role' => $user['role']];
header('Location: card-list.php'); exit;
