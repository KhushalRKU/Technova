<?php
echo "PHP_VERSION: " . PHP_VERSION . PHP_EOL;
echo "function_exists('password_verify'): " . (function_exists('password_verify') ? 'yes' : 'no') . PHP_EOL;
echo "defined('PASSWORD_BCRYPT'): " . (defined('PASSWORD_BCRYPT') ? 'yes' : 'no') . PHP_EOL;
echo "defined('CRYPT_BLOWFISH'): " . (defined('CRYPT_BLOWFISH') ? CRYPT_BLOWFISH : 'undefined') . PHP_EOL;

$hash = '$2y$10$mREeJFMXKvQGBQeFfqOGkeLfXYP3qVaYcb./WqDmKGvRrZhXL8aAm';

echo "\npassword_get_info(hash):\n";
print_r(password_get_info($hash));

echo "\npassword_needs_rehash(hash, PASSWORD_BCRYPT): ";
var_export(password_needs_rehash($hash, PASSWORD_BCRYPT));
echo PHP_EOL;

echo "\npassword_verify('admin123', hash): ";
var_export(password_verify('admin123', $hash));
echo PHP_EOL;

?>