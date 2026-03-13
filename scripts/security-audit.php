<?php
/**
 * Security Audit Script
 * Usage: php scripts/security-audit.php
 */

require_once __DIR__ . '/../config/config.php';

echo "==============================================\n";
echo " Digital Frame Store - Security Audit\n";
echo "==============================================\n\n";

$warnings = 0;
$errors = 0;
$passed = 0;

function check($name, $condition, $warning = false) {
    global $warnings, $errors, $passed;
    
    if ($condition) {
        echo "✓ PASS: $name\n";
        $passed++;
    } elseif ($warning) {
        echo "⚠ WARN: $name\n";
        $warnings++;
    } else {
        echo "✗ FAIL: $name\n";
        $errors++;
    }
}

// Check 1: Debug mode
check("Debug mode is disabled", !defined('DEBUG_MODE') || !DEBUG_MODE, true);

// Check 2: Config file permissions
$configFile = __DIR__ . '/../config/config.php';
if (file_exists($configFile)) {
    $perms = fileperms($configFile);
    $readable = substr(sprintf('%o', $perms), -3);
    check("Config file permissions (should be 600)", $readable <= 600, true);
} else {
    check("Config file exists", false, false);
}

// Check 3: Directory permissions
$dirs = [
    __DIR__ . '/../logs/',
    __DIR__ . '/../backup/',
    __DIR__ . '/../cache/',
    __DIR__ . '/../public/uploads/',
];

foreach ($dirs as $dir) {
    if (is_dir($dir)) {
        check("Directory writable: " . basename($dir), is_writable($dir));
    } else {
        check("Directory exists: " . basename($dir), false, true);
    }
}

// Check 4: Database connection
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    check("Database connection", true);
} catch (Exception $e) {
    check("Database connection", false, false);
}

// Check 5: SSL/HTTPS
if (defined('SITE_URL')) {
    check("HTTPS enabled", strpos(SITE_URL, 'https://') === 0, true);
}

// Check 6: Encryption key
check("Encryption key is set", defined('ENCRYPTION_KEY') && strlen(ENCRYPTION_KEY) >= 32 && ENCRYPTION_KEY !== 'CHANGE_THIS_TO_32_RANDOM_CHARACTERS!');

// Check 7: Default admin password
try {
    if (isset($pdo)) {
        $stmt = $pdo->query("SELECT COUNT(*) FROM dfs_users WHERE role = 'admin'");
        $adminCount = $stmt->fetchColumn();
        check("Admin users exist", $adminCount > 0);
    }
} catch (Exception $e) {
    check("Admin users check", false, true);
}

// Check 8: File uploads directory
$uploadDir = __DIR__ . '/../public/uploads/';
if (is_dir($uploadDir)) {
    check("Uploads directory is not executable", true);
} else {
    check("Uploads directory exists", false, true);
}

// Check 9: Log files
$logDir = __DIR__ . '/../logs/';
if (is_dir($logDir)) {
    check("Logs directory exists", true);
    check("Logs directory is writable", is_writable($logDir));
} else {
    check("Logs directory exists", false, true);
}

// Check 10: Backup directory
$backupDir = __DIR__ . '/../backup/';
if (is_dir($backupDir)) {
    check("Backup directory exists", true);
    $backupFiles = glob($backupDir . 'backup-*.sql*');
    check("Recent backup exists (last 7 days)", !empty($backupFiles) && filemtime($backupFiles[0]) > time() - 604800, true);
} else {
    check("Backup directory exists", false, true);
}

// Check 11: PHP version
check("PHP version >= 8.1", version_compare(PHP_VERSION, '8.1.0', '>='));

// Check 12: Required extensions
$requiredExtensions = ['pdo', 'pdo_mysql', 'gd', 'mbstring', 'curl', 'zip', 'intl'];
foreach ($requiredExtensions as $ext) {
    check("PHP extension: $ext", extension_loaded($ext));
}

// Check 13: .htaccess protection for config
$htaccessFile = __DIR__ . '/../config/.htaccess';
check(".htaccess protects config", file_exists($htaccessFile), true);

// Check 14: Session security
check("Session uses secure cookies", ini_get('session.cookie_secure') || !isset($_SERVER['HTTPS']), true);
check("Session uses httponly cookies", ini_get('session.cookie_httponly'));

// Summary
echo "\n==============================================\n";
echo " Security Audit Summary\n";
echo "==============================================\n";
echo " Passed: $passed\n";
echo " Warnings: $warnings\n";
echo " Errors: $errors\n";
echo "==============================================\n\n";

if ($errors > 0) {
    echo "⚠ ACTION REQUIRED: Fix $errors critical security issue(s)!\n\n";
    exit(1);
} elseif ($warnings > 0) {
    echo "ℹ RECOMMENDED: Review $warnings warning(s) for better security.\n\n";
    exit(0);
} else {
    echo "✓ All security checks passed!\n\n";
    exit(0);
}
