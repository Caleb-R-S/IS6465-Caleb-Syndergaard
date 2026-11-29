<?php
// Run from the command line only. Copy the resulting hashes into seed.sql.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
echo 'bsmith: ' . password_hash('mysecret', PASSWORD_DEFAULT) . PHP_EOL;
echo 'pjones: ' . password_hash('acrobat', PASSWORD_DEFAULT) . PHP_EOL;
