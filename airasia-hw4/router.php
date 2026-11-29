<?php
// The built-in server must never serve the database or internal project files.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (strpos($path, "\0") !== false || preg_match('~(?:^|/)(?:database|includes|tests)(?:/|$)~i', $path) || preg_match('~(?:^|/)\.\.?(/|$)~', $path)) {
    http_response_code(403); exit('Access denied.');
}
if ($path === '/') { header('Location: login.php'); exit; }
return false;
