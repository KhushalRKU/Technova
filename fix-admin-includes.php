<?php
// Script to fix include paths in all admin pages
$adminDir = __DIR__ . '/admin';
$filesToFix = ['products.php', 'categories.php', 'brands.php', 'banners.php', 'orders.php'];

$robustPathResolution = <<<'PHPS'
<?php
// Resolve includes path robustly to avoid include failures on different setups
$projectRoot = realpath(__DIR__ . '/..'); // Technova1 folder
$configPath = $projectRoot ? $projectRoot . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'config.php' : __DIR__ . '/../../includes/config.php';
if (!file_exists($configPath)) {
    // fallback: try relative path and normalized realpath
    $alt = realpath(__DIR__ . '/../../includes/config.php');
    if ($alt && file_exists($alt)) {
        $configPath = $alt;
    } else {
        http_response_code(500);
        echo "<h3>Configuration file not found.</h3>\n";
        echo "<p>Looked for: " . htmlspecialchars($configPath) . "</p>\n";
        echo "<p>Please ensure <code>includes/config.php</code> exists under the project root.</p>\n";
        exit;
    }
}

require_once $configPath;

require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'database.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'functions.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'auth.php';
require_once dirname($configPath) . DIRECTORY_SEPARATOR . 'admin_auth.php';
PHPS;

foreach ($filesToFix as $file) {
    $filePath = $adminDir . '/' . $file;
    if (!file_exists($filePath)) {
        echo "File not found: $filePath\n";
        continue;
    }
    
    $content = file_get_contents($filePath);
    
    // Pattern: lines starting with <?php followed by require_once statements
    $pattern = '/<\?php\s*\n\s*(\/\/[^\n]*)?\s*\nrequire_once\s+__DIR__\s*\.\s*[\'"]\/\.\.\/\.\.\//';
    
    if (preg_match($pattern, $content)) {
        // Replace the old pattern with robust path resolution
        $newContent = preg_replace(
            '/^<\?php\s*\n\s*(\/\/[^\n]*)?\s*\nrequire_once\s+__DIR__\s*\.\s*[\'"]\/\.\.\/\.\.\//m',
            $robustPathResolution . "\n\nrequire_once dirname(\$configPath) . DIRECTORY_SEPARATOR . '",
            $content
        );
        
        // Also fix any remaining relative includes
        $newContent = str_replace(
            "include __DIR__ . '/../../includes/",
            "include dirname(\$configPath) . DIRECTORY_SEPARATOR . '",
            $newContent
        );
        
        file_put_contents($filePath, $newContent);
        echo "Fixed: $file\n";
    } else {
        echo "Already fixed or pattern not found: $file\n";
    }
}

echo "Done!\n";
?>
