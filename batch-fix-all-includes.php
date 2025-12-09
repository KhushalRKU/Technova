<?php
// Batch fix header and footer includes in admin pages
$adminDir = __DIR__ . '/admin';
$files = glob($adminDir . '/*.php');

$replacements = [
    "include __DIR__ . '/../../includes/header.php';" => "include dirname(\$configPath) . DIRECTORY_SEPARATOR . 'header.php';",
    "<?php include __DIR__ . '/../../includes/footer.php'; ?>" => "<?php include dirname(\$configPath) . DIRECTORY_SEPARATOR . 'footer.php'; ?>",
];

$count = 0;
foreach ($files as $file) {
    $content = file_get_contents($file);
    $hasChanges = false;
    
    foreach ($replacements as $oldPattern => $newPattern) {
        if (strpos($content, $oldPattern) !== false) {
            $content = str_replace($oldPattern, $newPattern, $content);
            $hasChanges = true;
        }
    }
    
    if ($hasChanges) {
        file_put_contents($file, $content);
        $count++;
        echo "Fixed: " . basename($file) . "\n";
    }
}

echo "Total fixed: $count files\n";
?>
