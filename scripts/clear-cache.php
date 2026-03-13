<?php
/**
 * Clear Cache Script
 * Usage: php scripts/clear-cache.php
 */

echo "==============================================\n";
echo " Digital Frame Store - Clear Cache\n";
echo "==============================================\n\n";

$cacheDirs = [
    __DIR__ . '/../cache/',
    __DIR__ . '/../public/cache/',
    __DIR__ . '/../templates/cache/',
    __DIR__ . '/../templates/compiled/',
];

$cleared = 0;
$errors = 0;

foreach ($cacheDirs as $dir) {
    if (!is_dir($dir)) {
        echo "Creating: $dir\n";
        mkdir($dir, 0755, true);
        continue;
    }
    
    echo "Clearing: $dir\n";
    
    $files = glob($dir . '*');
    foreach ($files as $file) {
        if (is_file($file)) {
            if (unlink($file)) {
                $cleared++;
            } else {
                $errors++;
            }
        } elseif (is_dir($file)) {
            // Recursively clear subdirectories
            $subFiles = glob($file . '/*');
            foreach ($subFiles as $subFile) {
                if (is_file($subFile) && unlink($subFile)) {
                    $cleared++;
                }
            }
        }
    }
}

echo "\n==============================================\n";
echo " Cache Cleared!\n";
echo "==============================================\n";
echo " Files cleared: $cleared\n";
echo " Errors: $errors\n";
echo "==============================================\n\n";
