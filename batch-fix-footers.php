<?php
// Batch fix footer includes in admin pages
$adminDir = __DIR__ . '/admin';
$files = glob($adminDir . '/*.php');

$oldPattern = "include __DIR__ . '/../../includes/footer.php'";
$newPattern = "include dirname(\$configPath) . DIRECTORY_SEPARATOR . 'footer.php'";

$count = 0;
foreach ($files as $file) {
    $content = file_get_contents($file);
    if (strpos($content, $oldPattern) !== false) {
        $newContent = str_replace(
            "<?php include __DIR__ . '/../../includes/footer.php'; ?>",
            "<?php include dirname(\$configPath) . DIRECTORY_SEPARATOR . 'footer.php'; ?>",
            $content
        );
        file_put_contents($file, $newContent);
        $count++;
        echo "Fixed: " . basename($file) . "\n";
    }
}

echo "Total fixed: $count files\n";
?>
