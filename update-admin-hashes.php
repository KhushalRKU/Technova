<?php
require_once 'includes/config.php';
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($db->connect_error) die('DB connect error: ' . $db->connect_error);

$admin_pass = 'admin123';
$editor_pass = 'editor123';

$admin_hash = password_hash($admin_pass, PASSWORD_BCRYPT);
$editor_hash = password_hash($editor_pass, PASSWORD_BCRYPT);

echo "New admin hash: $admin_hash\n";
echo "New editor hash: $editor_hash\n";

$stmt = $db->prepare("UPDATE admins SET password = ? WHERE username = ?");
if (!$stmt) { echo "Prepare failed: " . $db->error; exit; }

$admin_user = 'admin';
$stmt->bind_param('ss', $admin_hash, $admin_user);
$stmt->execute();

$editor_user = 'editor';
$stmt->bind_param('ss', $editor_hash, $editor_user);
$stmt->execute();

$stmt->close();

// Verify
$rows = [];
$res = $db->query("SELECT id, username, password FROM admins WHERE username IN ('admin','editor')");
while ($r = $res->fetch_assoc()) {
    $r['pass_len'] = strlen($r['password']);
    $r['verify_admin123'] = password_verify('admin123', $r['password']) ? 'OK' : 'NO';
    $r['verify_editor123'] = password_verify('editor123', $r['password']) ? 'OK' : 'NO';
    $rows[] = $r;
}
print_r($rows);
$db->close();
?>